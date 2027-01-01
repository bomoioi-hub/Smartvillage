<?php

namespace Modules\Administrasi\Http;

use App\Http\Controllers\Controller;
use App\Modules\ModuleManager;
use App\Services\AuditService;
use App\Services\ResourceQuery;
use App\Support\Dokumen;
use App\Support\Format;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Modules\Administrasi\Models\JenisSurat;
use Modules\Administrasi\Models\PejabatDesa;
use Modules\Administrasi\Models\SuratDesa;
use Modules\Administrasi\Models\UsulanPenduduk;
use Modules\Administrasi\Services\BukuService;
use Modules\Administrasi\Services\CetakSurat;
use Modules\Administrasi\Services\SuratService;
use Modules\Administrasi\Services\TemplatBawaan;
use Modules\Administrasi\Services\UsulanService;
use Modules\Kependudukan\Models\Penduduk;

class AdministrasiController extends Controller
{
    public function __construct(private SuratService $s, private ResourceQuery $rq, private ModuleManager $mm, private Tenancy $t, private AuditService $audit) {}

    private function satu(int $id): SuratDesa { return $this->rq->for($this->mm->resource('administrasi.surat_desa'))->with('jenisSurat')->findOrFail($id); }

    public function surat(Request $r)
    {
        $this->izin('administrasi.surat_desa.lihat');
        $q = fn () => $this->rq->for($this->mm->resource('administrasi.surat_desa'));

        return view('administrasi::surat', ['jumlah' => $q()->selectRaw('status, count(*) n')->groupBy('status')->pluck('n', 'status'), 'antre' => $q()->with('jenisSurat')->whereIn('status', ['diajukan', 'diverifikasi'])->orderBy('id')->limit(50)->get(), 'terbit' => $q()->with('jenisSurat')->where('status', 'terbit')->orderByDesc('terbit_pada')->limit(10)->get(), 'jenis' => JenisSurat::where('aktif', true)->orderBy('nama')->get(), 'ttd' => PejabatDesa::where(['aktif' => true, 'boleh_tanda_tangan' => true])->exists(), 'aktif' => $this->t->activeId()]);
    }

    public function templat()
    {
        $this->izin('administrasi.jenis_surat.tambah');
        if (! $this->t->activeId()) {
            return back()->with('peringatan', 'Pilih satu desa lebih dahulu.');
        }
        $n = TemplatBawaan::pasang();

        return back()->with('sukses', $n ? "$n templat surat ditambahkan. Periksa isinya dan lengkapi dasar hukumnya sebelum dipakai." : 'Semua templat bawaan sudah ada.');
    }

    public function baru(Request $r, int $jenis)
    {
        $this->izin('administrasi.surat_desa.tambah');
        $this->izin('kependudukan.penduduk.lihat');
        $cari = trim((string) $r->input('cari'));

        return view('administrasi::baru', ['j' => $j = JenisSurat::where('aktif', true)->findOrFail($jenis), 'isian' => SuratService::isian($j), 'cari' => $cari, 'hasil' => mb_strlen($cari) < 3 ? collect() : $this->cari($cari), 'pilih' => $r->filled('penduduk') ? Penduduk::findOrFail((int) $r->penduduk) : null]);
    }

    /** NIK dicari lewat sidiknya karena nilainya terenkripsi. */
    private function cari(string $c)
    {
        return Penduduk::whereNotIn('status_penduduk', ['pindah', 'meninggal'])->when(preg_match('/^\d{16}$/', $c), fn ($q) => $q->where('nik_hash', \Modules\Kualitas\Services\ValidasiService::sidik($c)), fn ($q) => $q->where('nama', 'like', '%'.addcslashes($c, '%_\\').'%'))->orderBy('nama')->limit(20)->get();
    }

    public function simpan(Request $r, int $jenis)
    {
        $this->izin('administrasi.surat_desa.tambah');
        $j = JenisSurat::where('aktif', true)->findOrFail($jenis);
        $d = $r->validate(['penduduk_id' => 'required|integer', 'keperluan' => 'required|string|max:190', 'kontak' => 'nullable|string|max:120'] + SuratService::aturan($j), [], collect(SuratService::isian($j))->mapWithKeys(fn ($f, $k) => ["isian.$k" => $f['label']])->all());
        [$s] = $this->s->ajukan($j, $d, 'loket');

        return redirect()->route('resource.show', ['administrasi', 'surat_desa', $s->id])->with('sukses', "Permohonan {$s->nomor_permohonan} tercatat dan menunggu pemeriksaan.");
    }

    public function verifikasi(Request $r, int $id)
    {
        $this->izin('administrasi.surat_desa.verifikasi');
        $d = $r->validate(['hasil' => 'required|in:sesuai,ditolak', 'catatan' => 'nullable|string|max:190', 'penduduk_id' => 'nullable|integer']);
        $s = $this->satu($id);
        $this->t->runAs($s->village_id, fn () => $this->s->verifikasi($s, $d['hasil'] === 'sesuai', $d['catatan'] ?? null, $d['penduduk_id'] ?? null));

        return back()->with('sukses', $d['hasil'] === 'sesuai' ? 'Permohonan dinyatakan sesuai dan diteruskan untuk disetujui.' : 'Permohonan ditolak.');
    }

    public function putuskan(Request $r, int $id)
    {
        $this->izin('administrasi.surat_desa.setujui');
        $d = $r->validate(['hasil' => 'required|in:terbit,ditolak', 'pejabat_desa_id' => 'nullable|required_if:hasil,terbit|integer', 'catatan' => 'nullable|required_if:hasil,ditolak|string|max:190'], ['pejabat_desa_id.required_if' => 'Pilih penanda tangan.', 'catatan.required_if' => 'Isi alasan penolakan.']);
        $s = $this->satu($id);
        $this->t->runAs($s->village_id, fn () => $d['hasil'] === 'terbit' ? $this->s->terbitkan($s, PejabatDesa::findOrFail($d['pejabat_desa_id'])) : $this->s->tolakPersetujuan($s, $d['catatan']));

        return back()->with('sukses', $d['hasil'] === 'terbit' ? 'Surat terbit dan dapat dicetak.' : 'Permohonan ditolak.');
    }

    public function batalkan(Request $r, int $id)
    {
        $this->izin('administrasi.surat_desa.setujui');
        $d = $r->validate(['catatan' => 'required|string|min:5|max:190'], ['catatan.required' => 'Isi alasan pembatalan.']);
        $s = $this->satu($id);
        $this->t->runAs($s->village_id, fn () => $this->s->batalkan($s, $d['catatan']));

        return back()->with('sukses', 'Surat dibatalkan. Pemeriksaan keaslian kini menampilkan status batal.');
    }

    public function cetak(int $id, string $format, CetakSurat $c)
    {
        $this->izin('administrasi.surat_desa.lihat');
        $s = $this->satu($id);
        abort_if($format !== 'pratinjau' && $s->status !== 'terbit', 422, 'Surat belum terbit.');
        $this->audit->catat('cetak', 'administrasi.surat_desa', $s->id, ['format' => $format], $s->village_id);

        return $this->t->runAs($s->village_id, fn () => match ($format) { 'docx' => $c->docx($s), 'pdf' => $c->pdf($s), default => $c->pratinjau($s) });
    }

    public function usulan(Request $r, int $id, UsulanService $u)
    {
        $this->izin('administrasi.usulan_penduduk.setujui');
        $d = $r->validate(['hasil' => 'required|in:setuju,tolak', 'alasan' => 'nullable|string|max:190']);
        $m = $this->rq->for($this->mm->resource('administrasi.usulan_penduduk'))->findOrFail($id);
        $this->t->runAs($m->village_id, fn () => $u->putuskan($m, $d['hasil'] === 'setuju', $d['alasan'] ?? null));

        return back()->with('sukses', $d['hasil'] === 'setuju' ? 'Usulan disetujui dan data penduduk diperbarui.' : 'Usulan ditolak.');
    }

    public function buku()
    {
        $this->izin('administrasi.agenda_surat.laporan');

        return view('administrasi::buku', ['kelompok' => BukuService::KELOMPOK, 'daftar' => collect(BukuService::DAFTAR)->map(fn ($x, $k) => ['kunci' => $k, 'kelompok' => $x[0], 'nama' => $x[1], 'boleh' => ! isset($x[2]) || auth()->user()->punyaIzin($x[2])])->groupBy('kelompok')]);
    }

    public function bukuIsi(Request $r, BukuService $b, string $buku, ?string $format = null)
    {
        $this->izin('administrasi.agenda_surat.laporan');
        $def = BukuService::DAFTAR[$buku] ?? abort(404);
        isset($def[2]) && $this->izin($def[2]);
        str_starts_with($def[0], 'keuangan') && $this->izin('administrasi.kas_desa.laporan');
        if (! $desa = $this->t->active()) {
            return redirect()->route('administrasi.buku')->with('peringatan', 'Pilih satu desa pada bilah atas.');
        }
        $d = $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date|after_or_equal:dari', 'nik' => 'nullable|boolean']);
        $dari = \Illuminate\Support\Carbon::parse($d['dari'] ?? now()->startOfYear())->toDateString();
        $sampai = \Illuminate\Support\Carbon::parse($d['sampai'] ?? now())->toDateString();
        $nik = ! empty($d['nik']);
        if ($nik) {
            $this->izin('kependudukan.penduduk.edit');
            $this->audit->catat('lihat_identitas', "administrasi.buku.$buku", null, null, $desa->id);
        }
        $isi = $b->isi($buku, $dari, $sampai, $nik);
        $kel = BukuService::KELOMPOK[$def[0]];
        if ($format) {
            return Dokumen::kirim($format, $def[1], ['Masa' => Format::tanggal($dari).' sampai '.Format::tanggal($sampai), 'Dasar penamaan buku' => 'Permendagri 47/2016 '.$kel[1]], $isi, $desa, 'Susunan kolom belum dicocokkan dengan format lampiran Permendagri 47/2016.');
        }

        return view('administrasi::buku-isi', ['nama' => $def[1], 'kunci' => $buku, 'kel' => $kel, 'isi' => $isi, 'dari' => $dari, 'sampai' => $sampai, 'nik' => $nik, 'pakaiNik' => in_array($buku, ['induk_penduduk', 'sementara', 'ktp_kk'], true) && auth()->user()->punyaIzin('kependudukan.penduduk.edit')]);
    }
}
