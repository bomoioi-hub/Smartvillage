<?php

namespace App\Http\Controllers;

use App\Models\Village;
use App\Modules\ModuleManager;
use App\Support\Format;
use Illuminate\Http\Request;
use Modules\FoodStorage\Models\BatchStok;
use Modules\FoodStorage\Services\StokService;
use Illuminate\Support\Facades\Storage;
use Modules\Administrasi\Models\JenisSurat;
use Modules\Administrasi\Services\SuratService;
use Modules\Ai\Services\AsistenService;
use Modules\Bumdes\Models\Bumdes;
use Modules\Bumdes\Models\Produk;
use Modules\Bumdes\Services\PersediaanService;
use Modules\Complaints\Models\KategoriPengaduan;
use Modules\Complaints\Services\PengaduanService;
use Modules\Education\Models\Sekolah;
use Modules\Farming\Models\Lahan;
use Modules\Farming\Models\Panen;
use Modules\Gis\Models\ObjekPeta;
use Modules\Governance\Models\Agenda;
use Modules\Governance\Models\Anggaran;
use Modules\Governance\Models\Aparatur;
use Modules\Governance\Models\Berita;
use Modules\Governance\Models\DokumenPublik;
use Modules\Governance\Models\Galeri;
use Modules\Governance\Models\StatistikPenduduk;
use Modules\Infrastructure\Models\ProgresProyek;
use Modules\Infrastructure\Models\Proyek;
use Modules\Mbg\Models\Produksi;
use Modules\Peringatan\Models\Insiden;
use Modules\Posyandu\Models\Posyandu;
use Modules\Umkm\Models\PenjualanUmkm;
use Modules\Umkm\Models\ProdukUmkm;
use Modules\Umkm\Models\Umkm;

/** Situs publik desa. Hanya memuat data terbitan dan angka agregat. */
class PortalController extends Controller
{
    /** Kelompok dengan jumlah di bawah ini disamarkan agar orang tidak dapat dikenali. */
    private const MIN_KELOMPOK = 5;

    public function __construct(private ModuleManager $mm) {}

    private function v(): Village { return app('portal.desa'); }
    private function aktif(string $m): bool { return $this->mm->enabled($m); }

    public function pilih(Request $r)
    {
        $q = Village::with('region')->where('active', true)->when($r->filled('cari'), fn ($q) => $q->where('name', 'like', '%'.addcslashes((string) $r->cari, '%_\\').'%'))->orderBy('name');
        if (! $r->filled('cari') && Village::where('active', true)->count() === 1) {
            return redirect()->route('portal', $q->first()->slug);
        }

        return view('portal.pilih', ['daftar' => $q->paginate(24)->withQueryString()]);
    }

    public function beranda()
    {
        return view('portal.beranda', ['siaga' => $this->aktif('peringatan') ? Insiden::where(['publik' => true, 'simulasi' => false])->where('status', '!=', 'selesai')->whereIn('tingkat', ['waspada', 'siaga', 'darurat'])->orderByDesc('mulai')->limit(3)->get() : collect(), 'angka' => $this->angka(), 'berita' => $this->berita()->limit(3)->get(), 'agenda' => Agenda::where('publik', true)->where('mulai', '>=', now()->startOfDay())->orderBy('mulai')->limit(4)->get(), 'produk' => $this->aktif('umkm') ? $this->produkUmkm()->orderByDesc('unggulan')->limit(4)->get() : collect()]);
    }

    private function berita(string $jenis = 'berita')
    {
        return Berita::where('status', 'terbit')->whereDate('terbit_pada', '<=', now())->when($jenis !== 'semua', fn ($q) => $jenis === 'berita' ? $q->whereIn('jenis', ['berita', 'pengumuman']) : $q->where('jenis', $jenis))->orderByDesc('terbit_pada');
    }

    private function produkUmkm() { return ProdukUmkm::with('umkm')->where('tampil', true)->whereHas('umkm', fn ($q) => $q->where('status', 'terverifikasi')); }

    public function angka(): array
    {
        $sp = fn ($k) => (int) StatistikPenduduk::where(['kelompok' => 'ringkasan', 'kunci' => $k])->sum('jumlah');
        $o = [];
        if ($n = $sp('penduduk')) {
            $o += ['Penduduk' => Format::angka($n, 0), 'Keluarga' => Format::angka($sp('keluarga'), 0)];
        }
        $this->aktif('farming') && $o += ['Lahan pertanian (ha)' => Format::angka(Lahan::sum('luas_ha')), 'Panen tahun ini (ton)' => Format::angka(Panen::where('tanggal', '>=', now()->startOfYear())->sum('jumlah_kg') / 1000)];
        $this->aktif('umkm') && $o += ['UMKM' => Umkm::where('status', 'terverifikasi')->count()];
        $this->aktif('posyandu') && $o += ['Posyandu' => Posyandu::count()];
        $this->aktif('education') && $o += ['Sekolah' => Sekolah::count()];
        $this->aktif('mbg') && $o += ['Porsi MBG bulan ini' => Format::angka(Produksi::where('tanggal', '>=', now()->startOfMonth())->sum('jumlah_porsi'), 0)];

        return $o;
    }

    public function halaman(string $slug, string $hal)
    {
        return match ($hal) {
            'profil' => view('portal.profil', ['aparatur' => Aparatur::where('aktif', true)->orderBy('urutan')->get(), 'potensi' => $this->berita('potensi')->get()]),
            'berita' => view('portal.berita', ['daftar' => $this->berita()->paginate(9)]),
            'agenda' => view('portal.agenda', ['depan' => Agenda::where('publik', true)->where('mulai', '>=', now()->startOfDay())->orderBy('mulai')->get(), 'lalu' => Agenda::where('publik', true)->where('mulai', '<', now()->startOfDay())->orderByDesc('mulai')->limit(20)->get()]),
            'galeri' => view('portal.galeri', ['daftar' => Galeri::latest('id')->paginate(24)]),
            'layanan' => view('portal.layanan', ['suratDaring' => $this->aktif('administrasi') && JenisSurat::where(['aktif' => true, 'portal' => true])->exists(), 'dokumen' => DokumenPublik::where('akses', 'publik')->orderBy('jenis')->orderBy('judul')->get()]),
            'statistik' => view('portal.statistik', ['angka' => $this->angka(), 'kelompok' => $this->kelompok(), 'per' => StatistikPenduduk::max('per_tanggal')]),
            'transparansi' => $this->transparansi(),
            'pasar' => view('portal.pasar', ['umkm' => $this->aktif('umkm') ? $this->produkUmkm()->orderByDesc('unggulan')->orderBy('nama')->get() : collect(), 'bumdes' => $this->aktif('bumdes') ? Produk::with('unitUsaha')->where('tampil_katalog', true)->orderBy('nama')->get() : collect(), 'profil' => $this->aktif('bumdes') ? Bumdes::first() : null]),
            'peta' => view('portal.peta'),
            'pengaduan' => $this->aktif('complaints') ? view('portal.pengaduan', ['kategori' => KategoriPengaduan::orderBy('nama')->get()]) : abort(404),
            'tanya' => $this->aktif('ai') ? view('portal.tanya') : abort(404),
        };
    }

    private function kelompok(): array
    {
        return StatistikPenduduk::where('kelompok', '!=', 'ringkasan')->orderByDesc('jumlah')->get()->groupBy('kelompok')->map(function ($g) {
            [$besar, $kecil] = $g->partition(fn ($x) => $x->jumlah >= self::MIN_KELOMPOK || $x->jumlah === 0);
            $o = $besar->map(fn ($x) => ['label' => $x->label, 'n' => $x->jumlah])->values()->all();
            if ($kecil->isNotEmpty()) {
                $o[] = ['label' => 'Kelompok kecil (kurang dari '.self::MIN_KELOMPOK.' orang per kelompok)', 'n' => null];
            }

            return $o;
        })->all();
    }

    private function transparansi()
    {
        $th = Anggaran::max('tahun');

        return view('portal.transparansi', ['tahun' => $th, 'anggaran' => Anggaran::where('tahun', $th)->orderBy('kode')->get()->groupBy('jenis'), 'proyek' => $this->aktif('infrastructure') ? Proyek::with(['daftarProgresProyek' => fn ($q) => $q->whereNotNull('foto')->latest('tanggal')])->orderByDesc('tahun_anggaran')->limit(60)->get() : collect()]);
    }

    public function baca(string $slug, int $id) { return view('portal.baca', ['b' => $this->berita('semua')->findOrFail($id)]); }

    public function petaData()
    {
        $f = ObjekPeta::where('publik', true)->get()->map(fn ($o) => ['type' => 'Feature', 'geometry' => json_decode($o->geometri), 'properties' => ['nama' => $o->nama, 'lapisan' => \App\Modules\Field::optionLabel($o->lapisan), 'warna' => $o->warna]])->all();
        $kelas = ['Sekolah' => ['education', Sekolah::class], 'Posyandu' => ['posyandu', Posyandu::class], 'BUMDes' => ['bumdes', Bumdes::class], 'Fasilitas kesehatan' => ['health', \Modules\Health\Models\FasilitasKesehatan::class], 'UMKM' => ['umkm', Umkm::class], 'Proyek pembangunan' => ['infrastructure', Proyek::class]];
        foreach ($kelas as $l => [$m, $k]) {
            if ($this->aktif($m)) {
                foreach ($k::whereNotNull('lat')->whereNotNull('lng')->when($k === Umkm::class, fn ($q) => $q->where('status', 'terverifikasi'))->limit(500)->get() as $x) {
                    $f[] = ['type' => 'Feature', 'geometry' => ['type' => 'Point', 'coordinates' => [$x->lng, $x->lat]], 'properties' => ['nama' => $x->judul(), 'lapisan' => $l]];
                }
            }
        }

        return response()->json(['type' => 'FeatureCollection', 'features' => $f]);
    }

    /** Daftar tertutup: hanya kolom gambar ini yang boleh keluar tanpa masuk. */
    public function gambar(string $slug, string $jenis, int $id)
    {
        [$q, $kol] = match ($jenis) {
            'berita' => [$this->berita('semua'), 'gambar'],
            'galeri' => [Galeri::query(), 'foto'],
            'produk' => [Produk::where('tampil_katalog', true), 'foto'],
            'umkm' => [$this->produkUmkm(), 'foto'],
            'proyek' => [ProgresProyek::query(), 'foto'],
            default => abort(404),
        };
        $f = $q->findOrFail($id)->$kol;
        abort_unless($f && Storage::disk('local')->exists($f), 404);

        return Storage::disk('local')->response($f, null, ['Cache-Control' => 'public, max-age=3600']);
    }

    public function berkas(string $slug, int $id)
    {
        $d = DokumenPublik::where('akses', 'publik')->whereNotNull('berkas')->findOrFail($id);

        return Storage::disk('local')->download($d->berkas, \Illuminate\Support\Str::slug($d->judul).'.'.pathinfo($d->berkas, PATHINFO_EXTENSION));
    }

    public function pesan(Request $r, string $slug, string $jenis, int $id, PersediaanService $s)
    {
        abort_unless($this->aktif($jenis === 'bumdes' ? 'bumdes' : 'umkm'), 404);
        $d = $r->validate(['nama' => 'required|string|max:120', 'telepon' => ['required', 'regex:/^[0-9+ \-]{8,20}$/'], 'alamat' => 'nullable|required_if:jenis,bumdes|string|max:190', 'jumlah' => 'required|numeric|gt:0|max:1000', 'situs' => 'nullable|size:0']);
        if ($jenis === 'bumdes') {
            $n = $s->pesan(Produk::where('tampil_katalog', true)->findOrFail($id), ['nama_pemesan' => $d['nama'], 'telepon' => $d['telepon'], 'alamat_kirim' => $d['alamat'] ?? 'Diambil di tempat', 'jumlah' => $d['jumlah']])->nomor;
        } else {
            $p = $this->produkUmkm()->findOrFail($id);
            $n = \DB::connection('operations')->transaction(fn () => PenjualanUmkm::create(['produk_umkm_id' => $p->id, 'tanggal' => now()->toDateString(), 'nama_pembeli' => $d['nama'], 'kontak_pembeli' => $d['telepon'], 'jumlah' => $d['jumlah'], 'saluran' => 'marketplace', 'status' => 'baru']))->nomor;
            if ($p->umkm->created_by) {
                app(\App\Services\NotifikasiService::class)->kirim([$p->umkm->created_by], 'pesanan', "Pesanan baru $n", $p->nama, '/modul/umkm/penjualan_umkm', null, $p->village_id);
            }
        }

        return back()->with('sukses', "Pesanan $n diterima. Penjual akan menghubungi Anda untuk pembayaran dan pengiriman.");
    }

    public function adukan(Request $r, string $slug, PengaduanService $s)
    {
        abort_unless($this->aktif('complaints'), 404);
        $d = $r->validate(['kategori_pengaduan_id' => ['required', 'integer', fn ($a, $v, $g) => KategoriPengaduan::whereKey($v)->exists() || $g('Kategori tidak ditemukan.')], 'judul' => 'required|string|max:150', 'deskripsi' => 'required|string|min:20|max:5000', 'nama_pelapor' => 'nullable|string|max:120', 'kontak_pelapor' => 'nullable|string|max:120', 'lokasi' => 'nullable|string|max:190', 'lat' => 'nullable|numeric|between:-90,90', 'lng' => 'nullable|numeric|between:-180,180', 'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096', 'situs' => 'nullable|size:0']);
        unset($d['situs'], $d['foto']);
        if ($r->hasFile('foto')) {
            $d['foto'] = $r->file('foto')->store('modul/complaints/pengaduan', 'local');
        }
        [$p, $kode] = $s->buat($d);

        return back()->with('tiket', ['nomor' => $p->nomor_tiket, 'kode' => $kode]);
    }

    public function lacak(Request $r, string $slug, PengaduanService $s)
    {
        $d = $r->validate(['nomor' => 'required|string|max:40', 'kode' => 'required|string|max:20']);
        $p = $s->lacak($d['nomor'], $d['kode']);
        if (! $p) {
            return back()->withErrors(['nomor' => 'Nomor tiket atau kode lacak tidak cocok.'])->withInput($r->only('nomor'));
        }
        if ($r->filled('nilai') && $p->status === 'selesai' && ! $p->nilai) {
            $p->update($r->validate(['nilai' => 'integer|between:1,5', 'ulasan' => 'nullable|string|max:190']));
        }

        return view('portal.lacak', ['p' => $p, 'kode' => $d['kode'], 'riwayat' => $p->daftarRiwayatPengaduan()->where('publik', true)->orderBy('id')->get()]);
    }

    public function surat(string $slug, ?int $jenis = null)
    {
        abort_unless($this->aktif('administrasi'), 404);
        $q = JenisSurat::where(['aktif' => true, 'portal' => true]);
        if ($jenis) {
            return view('portal.surat', ['j' => $j = $q->findOrFail($jenis), 'isian' => SuratService::isian($j)]);
        }

        return view('portal.surat', ['jenis' => $q->orderBy('nama')->get()]);
    }

    public function ajukanSurat(Request $r, string $slug, int $jenis, SuratService $s)
    {
        abort_unless($this->aktif('administrasi'), 404);
        $j = JenisSurat::where(['aktif' => true, 'portal' => true])->findOrFail($jenis);
        $d = $r->validate(['pemohon' => 'required|string|min:3|max:120', 'nik' => 'required|digits:16', 'kontak' => 'required|string|min:5|max:120', 'keperluan' => 'required|string|max:190', 'setuju' => 'accepted', 'situs' => 'nullable|size:0'] + SuratService::aturan($j), ['setuju.accepted' => 'Pernyataan persetujuan wajib dicentang.'], collect(SuratService::isian($j))->mapWithKeys(fn ($f, $k) => ["isian.$k" => $f['label']])->all());
        // Nilai dari formulir publik tidak pernah menentukan penduduk mana yang dituju.
        unset($d['penduduk_id'], $d['situs'], $d['setuju']);
        [$m, $kode] = $s->ajukan($j, $d, 'portal');

        return redirect()->route('portal.surat', $slug)->with('permohonan', ['nomor' => $m->nomor_permohonan, 'kode' => $kode]);
    }

    public function lacakSurat(Request $r, string $slug, SuratService $s)
    {
        abort_unless($this->aktif('administrasi'), 404);
        $d = $r->validate(['nomor' => 'required|string|max:40', 'kode' => 'required|string|max:20']);
        if (! $m = $s->lacak($d['nomor'], $d['kode'])) {
            return back()->withErrors(['nomor' => 'Nomor permohonan atau kode lacak tidak cocok.'])->withInput($r->only('nomor'));
        }

        return view('portal.surat-status', ['s' => $m, 'riwayat' => $m->daftarRiwayatSurat()->orderBy('id')->get()]);
    }

    /** Asal pangan dari kode QR pada kemasan. Nama petani dan harga tidak ditampilkan. */
    public function telusur(string $slug, string $kode)
    {
        abort_unless($this->aktif('food-storage'), 404);
        [$id] = explode('-', $kode);
        $b = BatchStok::with(['komoditas', 'gudang', 'panen.tanam'])->findOrFail((int) $id);
        abort_unless(hash_equals(StokService::kodeTelusur($b), $kode), 404);

        return response()->view('portal.telusur', ['b' => $b])->header('X-Robots-Tag', 'noindex');
    }

    public function periksaSurat(string $slug, string $token, SuratService $s)
    {
        $h = $s->periksa($token);
        // Cukup untuk dicocokkan dengan surat yang dipegang, tanpa membuka nama lengkap.
        $nama = $h ? implode(' ', array_map(fn ($k) => mb_substr($k, 0, 1).str_repeat('•', max(1, mb_strlen($k) - 1)), preg_split('/\s+/u', trim($h['surat']->pemohon)))) : null;

        return response()->view('portal.surat-periksa', compact('h', 'nama'), $h ? 200 : 404)->header('X-Robots-Tag', 'noindex');
    }

    public function tanya(Request $r, string $slug, AsistenService $a)
    {
        abort_unless($this->aktif('ai'), 404);
        // Portal selalu menjawab sebagai pengunjung umum, walaupun peramban sedang masuk sebagai petugas.
        $q = $r->validate(['tanya' => 'required|string|min:3|max:500'])['tanya'];

        return response()->json($a->sebagaiPublik()->jawab($q));
    }

    public function apiDesa() { return ['data' => Village::where('active', true)->orderBy('name')->get(['slug', 'name', 'lat', 'lng'])]; }
    public function apiStatistik() { return ['desa' => $this->v()->name, 'dihitung_pada' => now()->toIso8601String(), 'angka' => $this->angka(), 'penduduk' => $this->kelompok()]; }
}
