<?php

namespace Modules\Opensid\Http;

use App\Http\Controllers\Controller;
use App\Models\OpensidKoneksi;
use App\Models\OpensidKonflik;
use App\Models\OpensidSinkron;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Opensid\Services\SinkronService;

class OpensidController extends Controller
{
    public function __construct(private Tenancy $t, private SinkronService $s, private AuditService $audit) {}

    private function koneksi(): OpensidKoneksi
    {
        $id = $this->t->activeId() ?? abort(422, 'Pilih desa lebih dahulu.');

        return OpensidKoneksi::firstOrNew(['village_id' => $id], ['metode' => 'database', 'db_host' => '127.0.0.1', 'db_port' => 3306, 'interval_menit' => 1440, 'aktif' => true, 'kebijakan_konflik' => 'opensid', 'status' => 'belum_diuji']);
    }

    public function index()
    {
        $this->izin('sistem.opensid.lihat');
        if (! $this->t->activeId()) {
            return view('opensid::ringkasan', ['daftar' => \App\Models\Village::with('koneksi')->whereIn('id', $this->t->ids())->orderBy('name')->get()]);
        }

        return view('opensid::index', ['k' => $this->koneksi(), 'riwayat' => OpensidSinkron::with('user')->where('village_id', $this->t->activeId())->latest('id')->limit(15)->get(), 'konflik' => OpensidKonflik::where(['village_id' => $this->t->activeId(), 'status' => 'terbuka'])->get()]);
    }

    public function simpan(Request $r)
    {
        $this->izin('sistem.opensid.edit');
        $d = $r->validate([
            'metode' => 'required|in:http,database', 'base_url' => 'nullable|required_if:metode,http|url:http,https|max:190', 'db_host' => 'nullable|required_if:metode,database|string|max:190|regex:/^[A-Za-z0-9.\-:]+$/', 'db_port' => 'nullable|integer|between:1,65535',
            'db_name' => 'nullable|required_if:metode,database|string|max:64', 'db_username' => 'nullable|required_if:metode,database|string|max:80', 'db_password' => 'nullable|string|max:190', 'config_id' => 'nullable|integer|min:1', 'interval_menit' => 'required|integer|between:15,10080', 'kebijakan_konflik' => 'required|in:opensid,tinjau',
            'dasar_individu' => 'nullable|required_if_accepted:izin_individu|string|min:10|max:190',
        ], ['dasar_individu.required_if_accepted' => 'Isi dasar otorisasi, misalnya nomor keputusan kepala desa.']);
        // Alamat metadata layanan awan dan link-local tidak pernah menjadi tempat OpenSID.
        foreach (array_filter([$d['db_host'] ?? null, isset($d['base_url']) ? parse_url($d['base_url'], PHP_URL_HOST) : null]) as $h) {
            $h = trim($h, '[]');
            foreach (filter_var($h, FILTER_VALIDATE_IP) ? [$h] : (gethostbynamel($h) ?: []) as $ip) {
                if (str_starts_with($ip, '169.254.') || preg_match('/^fe[89ab]/i', $ip) || stripos($ip, '::ffff:169.254.') === 0) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['base_url' => 'Alamat link-local tidak diterima.']);
                }
            }
        }
        if ($r->boolean('izin_individu') && $d['metode'] !== 'database') {
            throw \Illuminate\Validation\ValidationException::withMessages(['izin_individu' => 'Rekonsiliasi penduduk hanya tersedia lewat akun basis data baca saja.']);
        }
        if (empty($d['db_password'])) {
            unset($d['db_password']);
        }
        $k = $this->koneksi();
        // Kata sandi tersimpan tidak boleh ikut terkirim ke server lain ketika alamatnya diganti.
        if ($k->exists && $k->db_password && $d['metode'] === 'database' && ! isset($d['db_password']) && [$k->db_host, (int) $k->db_port] != [$d['db_host'], (int) ($d['db_port'] ?? 3306)]) {
            throw \Illuminate\Validation\ValidationException::withMessages(['db_password' => 'Alamat server berubah. Isi ulang kata sandinya.']);
        }
        $k->fill($d + ['aktif' => $r->boolean('aktif')])->fill(['aktif' => $r->boolean('aktif'), 'izin_individu' => $r->boolean('izin_individu')])->save();
        $ok = $this->s->uji($k);
        $this->audit->catat('edit', 'opensid', $k->id, ['metode' => $k->metode, 'uji' => $ok, 'izin_individu' => $k->izin_individu, 'dasar_individu' => $k->dasar_individu], $k->village_id);

        return back()->with($ok ? 'sukses' : 'peringatan', $ok ? $k->pesan : 'Tersimpan, tetapi koneksi gagal: '.$k->pesan);
    }

    public function sinkron()
    {
        $this->izin('sistem.opensid.edit');
        $k = $this->koneksi();
        abort_unless($k->exists, 422, 'Simpan konfigurasi koneksi lebih dahulu.');
        set_time_limit(600);
        try {
            $l = $this->s->jalankan($k);
        } catch (\RuntimeException $e) {
            return back()->with('peringatan', $e->getMessage());
        }

        return back()->with($l->status === 'berhasil' ? 'sukses' : 'peringatan', 'Sinkronisasi '.$l->status.'. '.$l->pesan);
    }

    public function pratinjau()
    {
        $this->izin('sistem.opensid.edit');
        $k = $this->koneksi();
        abort_unless($k->exists, 422, 'Simpan konfigurasi koneksi lebih dahulu.');
        set_time_limit(600);

        return back()->with('pratinjau', $this->s->pratinjau($k));
    }

    public function batalkan(Request $r, int $id)
    {
        $this->izin('sistem.opensid.edit');
        $s = OpensidSinkron::where('village_id', $this->t->activeId())->findOrFail($id);
        try {
            $n = $this->s->batalkan($s);
        } catch (\RuntimeException $e) {
            return back()->with('peringatan', $e->getMessage());
        }
        $this->audit->catat('batalkan_impor', 'opensid', $s->id, $n, $s->village_id);

        return back()->with('sukses', "{$n['dipulihkan']} baris dikembalikan".($n['dilewati'] ? " dan {$n['dilewati']} baris dilewati karena sudah diubah petugas" : '').'. Sinkronisasi otomatis dimatikan.');
    }

    public function konflik(Request $r, OpensidKonflik $konflik)
    {
        $this->izin('sistem.opensid.edit');
        abort_unless($konflik->village_id === $this->t->activeId() && $konflik->status === 'terbuka', 404);
        $this->s->selesaikan($konflik, $r->validate(['pilih' => 'required|in:pakai_opensid,pakai_lokal'])['pilih']);

        return back()->with('sukses', 'Konflik diselesaikan.');
    }
}
