<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditService;
use App\Services\MfaService;
use App\Support\Qr;
use App\Support\Totp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/** Verifikasi dua langkah, perangkat yang sedang masuk, token API, dan riwayat masuk milik pengguna sendiri. */
class KeamananAkunController extends Controller
{
    private const MENIT_TUNGGU = 10;

    public function __construct(private MfaService $mfa, private AuditService $audit) {}

    private function menunggu(Request $r): ?User
    {
        $s = $r->session()->get('mfa');

        return $s && $s['saat'] > now()->subMinutes(self::MENIT_TUNGGU)->timestamp ? User::where('active', true)->find($s['id']) : null;
    }

    public function kode(Request $r) { return $this->menunggu($r) ? view('auth.kode') : redirect()->route('login'); }

    public function periksaKode(Request $r)
    {
        $u = $this->menunggu($r) ?? throw ValidationException::withMessages(['username' => 'Waktu verifikasi habis. Masuk kembali.'])->redirectTo(route('login'));
        $d = $r->validate(['kode' => 'required|string|max:20']);
        self::uji($u, $d['kode'], $this->mfa, $this->audit);
        $ingat = (bool) $r->session()->pull('mfa')['ingat'];

        return AuthController::selesai($r, $u, $ingat, $this->audit);
    }

    /** Dibatasi per akun, karena penyerang pada tahap ini sudah mengetahui kata sandinya. */
    public static function uji(User $u, string $kode, MfaService $mfa, AuditService $audit): void
    {
        $k = 'mfa:'.$u->id;
        if (RateLimiter::tooManyAttempts($k, 5)) {
            throw ValidationException::withMessages(['kode' => 'Terlalu banyak percobaan. Coba lagi dalam '.max(1, RateLimiter::availableIn($k)).' detik.'])->status(429);
        }
        if (! $mfa->periksa($u, $kode)) {
            RateLimiter::hit($k, 900);
            $audit->catat('gagal_mfa', 'sesi', $u->id, null, $u->village_id);
            throw ValidationException::withMessages(['kode' => 'Kode verifikasi salah atau sudah terpakai.']);
        }
        RateLimiter::clear($k);
    }

    public function index(Request $r)
    {
        $u = $r->user();
        $sesi = config('session.driver') === 'database' ? DB::table('sessions')->where('user_id', $u->id)->where('last_activity', '>=', now()->subMinutes((int) config('session.lifetime'))->timestamp)->orderByDesc('last_activity')->get(['id', 'ip_address', 'user_agent', 'last_activity']) : null;
        $baru = null;
        if (! $u->mfa_aktif_pada) {
            $rahasia = $r->session()->get('mfa_baru') ?? Totp::rahasia();
            $r->session()->put('mfa_baru', $rahasia);
            $baru = ['rahasia' => $rahasia, 'qr' => Qr::png(Totp::uri($rahasia, $u->username, app('pengaturan')['nama_aplikasi'] ?? config('app.name')), 4)];
        }

        return view('auth.keamanan', ['u' => $u, 'baru' => $baru, 'sesi' => $sesi, 'kini' => $r->session()->getId(), 'wajib' => $this->mfa->wajib($u), 'token' => $u->tokens()->latest('id')->get(),
            'riwayat' => AuditLog::where('objek', 'sesi')->where('objek_id', $u->id)->whereIn('aksi', ['masuk', 'masuk_api', 'gagal_masuk', 'gagal_mfa'])->latest('id')->limit(20)->get()]);
    }

    public function aktifkan(Request $r)
    {
        $u = $r->user();
        abort_if($u->mfa_aktif_pada, 409, 'Verifikasi dua langkah sudah aktif.');
        $d = $r->validate(['kode' => 'required|digits:6', 'current_password' => 'required|current_password']);
        $rahasia = $r->session()->get('mfa_baru');
        $l = $rahasia ? Totp::cocok($rahasia, $d['kode']) : null;
        if (! $l) {
            throw ValidationException::withMessages(['kode' => 'Kode tidak cocok. Pastikan jam ponsel dan server sama.']);
        }
        $r->session()->forget('mfa_baru');
        $kode = $this->mfa->aktifkan($u, $rahasia, $l);
        $this->audit->catat('aktifkan_mfa', 'pengguna', $u->id, null, $u->village_id);

        return redirect()->route('keamanan')->with('kode_cadangan', $kode)->with('sukses', 'Verifikasi dua langkah aktif.');
    }

    public function matikan(Request $r)
    {
        $u = $r->user();
        $d = $r->validate(['current_password' => 'required|current_password', 'kode' => 'required|string|max:20']);
        abort_if($this->mfa->wajib($u), 403, 'Peran Anda wajib memakai verifikasi dua langkah.');
        self::uji($u, $d['kode'], $this->mfa, $this->audit);
        $this->mfa->matikan($u);
        $this->audit->catat('matikan_mfa', 'pengguna', $u->id, null, $u->village_id);

        return back()->with('sukses', 'Verifikasi dua langkah dimatikan.');
    }

    /** Mengeluarkan semua perangkat lain. "Tetap masuk" di perangkat lain ikut hangus karena token pengingat diganti. */
    public function keluarkanLain(Request $r)
    {
        $r->validate(['current_password' => 'required|current_password']);
        $u = $r->user();
        $u->setRememberToken(\Illuminate\Support\Str::random(60));
        $u->saveQuietly();
        if (config('session.driver') === 'database') {
            DB::table('sessions')->where('user_id', $u->id)->where('id', '!=', $r->session()->getId())->delete();
        }
        Auth::logoutOtherDevices($r->current_password);
        $this->audit->catat('keluarkan_perangkat', 'pengguna', $u->id, null, $u->village_id);

        return back()->with('sukses', 'Perangkat lain sudah dikeluarkan.');
    }

    public function cabutToken(Request $r, int $id)
    {
        $r->user()->tokens()->whereKey($id)->firstOrFail()->delete();
        $this->audit->catat('cabut_token', 'pengguna', $r->user()->id, ['token' => $id], $r->user()->village_id);

        return back()->with('sukses', 'Token API dicabut.');
    }
}
