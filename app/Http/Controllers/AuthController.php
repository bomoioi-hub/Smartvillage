<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function form() { return view('auth.login'); }

    public function login(Request $r, AuditService $audit)
    {
        $d = $r->validate(['username' => 'required|string|max:120', 'password' => 'required|string|max:200']);
        $u = self::periksa($r, $d['username'], $d['password'], $audit);
        if ($u->mfa_aktif_pada) {
            // Belum masuk: sesi hanya menyimpan siapa yang sedang diverifikasi.
            $r->session()->regenerate();
            $r->session()->put('mfa', ['id' => $u->id, 'ingat' => $r->boolean('ingat'), 'saat' => now()->timestamp]);

            return redirect()->route('login.kode');
        }

        return self::selesai($r, $u, $r->boolean('ingat'), $audit);
    }

    public static function selesai(Request $r, User $u, bool $ingat, AuditService $audit)
    {
        Auth::login($u, $ingat);
        $r->session()->regenerate();
        $u->forceFill(['last_login_at' => now()])->saveQuietly();
        $audit->catat('masuk', 'sesi', $u->id, null, $u->village_id);

        return redirect()->intended(route('dashboard'));
    }

    /** Dipakai bersama oleh halaman masuk dan API; membatasi percobaan per akun dan per alamat IP. */
    public static function periksa(Request $r, string $nama, string $sandi, AuditService $audit): User
    {
        $k1 = 'masuk:'.Str::lower($nama).'|'.$r->ip();
        $k2 = 'masuk-ip:'.$r->ip();
        if (RateLimiter::tooManyAttempts($k1, 5) || RateLimiter::tooManyAttempts($k2, 30)) {
            throw ValidationException::withMessages(['username' => 'Terlalu banyak percobaan. Coba lagi dalam '.max(RateLimiter::availableIn($k1), 1).' detik.'])->status(429);
        }
        $u = User::where('username', $nama)->orWhere('email', $nama)->first();
        // Hash palsu dihitung agar waktu respons tidak membocorkan keberadaan akun.
        $cocok = Hash::check($sandi, $u->password ?? '$2y$12$BIUSX/3YF7ukTZ7J7YOyIOIzVgMP98s0qmh0DVW/b8F/7wV6ZuS5K');
        if (! $u || ! $cocok || ! $u->active) {
            RateLimiter::hit($k1, 300);
            RateLimiter::hit($k2, 300);
            $audit->catat('gagal_masuk', 'sesi', $u?->id, ['akun' => mb_substr($nama, 0, 60)]);
            throw ValidationException::withMessages(['username' => 'Nama pengguna atau kata sandi salah.']);
        }
        RateLimiter::clear($k1);

        return $u;
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function profil() { return view('auth.profil', ['u' => auth()->user()]); }

    public function simpanProfil(Request $r)
    {
        $u = $r->user();
        $d = $r->validate(['name' => 'required|string|max:120', 'email' => 'nullable|email|max:190|unique:users,email,'.$u->id, 'phone' => 'nullable|string|max:40']);
        $u->update($d);

        return back()->with('sukses', 'Profil tersimpan.');
    }

    public function sandi(Request $r, AuditService $audit)
    {
        $r->validate(['current_password' => 'required|current_password', 'password' => ['required', 'confirmed', 'different:current_password', Password::min(10)->letters()->numbers()]]);
        $u = $r->user();
        $u->forceFill(['password' => $r->password, 'must_change_password' => false])->save();
        Auth::logoutOtherDevices($r->password);
        $u->tokens()->delete();
        $audit->catat('ganti_sandi', 'pengguna', $u->id);

        return redirect()->route('dashboard')->with('sukses', 'Kata sandi diganti.');
    }

    public function pilihDesa(Request $r)
    {
        $id = (int) $r->input('village_id');
        abort_if($id && ! in_array($id, app(\App\Support\Tenancy::class)->accessible(), true), 403);
        $id ? $r->session()->put('village_id', $id) : $r->session()->forget('village_id');

        return redirect()->route('dashboard');
    }
}
