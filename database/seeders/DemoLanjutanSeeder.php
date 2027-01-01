<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Village;
use App\Support\Tenancy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Administrasi\Models as A;
use Modules\Administrasi\Services\SuratService;
use Modules\Administrasi\Services\TemplatBawaan;
use Modules\Education\Models\Sekolah;
use Modules\Hukum\Models\NaskahHukum;
use Modules\Hukum\Models\Regulasi;
use Modules\Hukum\Services\DaftarAwal;
use Modules\Hukum\Services\PeriksaNaskah;
use Modules\Hukum\Services\TeksRegulasi;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Literasi\Models as L;
use Modules\Partisipasi\Models as P;
use Modules\Partisipasi\Services\SurveiService;
use Modules\Peringatan\Models\AturanPeringatan;
use Modules\Peringatan\Services\InsidenService;
use Modules\Referensi\Models\Komoditas;

/** Data rekaan modul administrasi, hukum, peringatan dini, literasi, dan partisipasi untuk desa demo (kode 99). */
class DemoLanjutanSeeder extends Seeder
{
    public const PERDA = "BAB I\nKETENTUAN UMUM\nPasal 1\nDalam peraturan rekaan ini yang dimaksud dengan sumur bor adalah lubang air yang dibuat dengan mesin.\nPasal 2\n(1) Pemilik sumur bor wajib melaporkan kedalaman sumur kepada kantor desa paling lambat 14 (empat belas) hari setelah sumur selesai dibuat.\n(2) Pemilik sumur gali dapat meminta bantuan pemeriksaan air kepada puskesmas.\nBAB II\nLARANGAN\nPasal 3\nSetiap orang dilarang membuang limbah ternak ke sungai dan saluran irigasi desa.";
    private const NASKAH = "RANCANGAN PERATURAN DESA TENTANG PENGELOLAAN AIR BERSIH\nMenimbang: bahwa air bersih perlu dikelola bersama;\nMengingat: Perda Rekaan 9/2099 tentang Sumur;\nMEMUTUSKAN:\nBAB I\nKETENTUAN UMUM\nPasal 1\nDalam peraturan desa ini yang dimaksud dengan sumur bor adalah lubang air yang dibuat dengan mesin.\nPasal 2\nPemilik sumur bor wajib melaporkan kedalaman sumur kepada kantor desa paling lambat 30 (tiga puluh) hari setelah sumur selesai dibuat.\nPasal 3\nPeternak dapat membuang limbah ternak ke saluran irigasi desa pada musim hujan.\nPasal 4\nPengelola air bersih memungut iuran yang wajar dan sebagainya.";

    public function run(): void
    {
        $t = app(Tenancy::class);
        $senyap = app()->bound('audit.senyap');
        app()->instance('audit.senyap', true);
        mt_srand(20270101);
        try {
            if (! $this->akun()) {
                return;
            }
            DaftarAwal::pasang();
            $r = Regulasi::firstOrCreate(['nama_singkat' => 'Perda Rekaan 9/2099'], ['jenis' => 'perda_kabupaten', 'nomor' => '9', 'tahun' => 2099, 'tentang' => 'Sumur (REKAAN untuk peragaan, bukan peraturan yang ada)', 'status' => 'berlaku', 'sumber_url' => 'https://contoh.invalid/perda-rekaan', 'catatan' => 'Teks rekaan. Hapus sebelum sistem dipakai sungguhan.']);
            $r->jumlah_ketentuan || app(TeksRegulasi::class)->muat($r, self::PERDA);
            foreach (Village::whereHas('region', fn ($q) => $q->where('code', 'like', '99.%'))->orderBy('id')->get()->values() as $j => $v) {
                $o = User::where('username', 'demo.operator'.($j + 1))->first();
                if (! $o || $t->runAs($v->id, fn () => A\PejabatDesa::exists())) {
                    continue;
                }
                auth()->setUser($o);
                $t->runAs($v->id, fn () => DB::connection('operations')->transaction(fn () => $this->desa($v, $j, $o)));
            }
        } finally {
            $senyap || app()->forgetInstance('audit.senyap');
            auth()->forgetUser();
        }
    }

    private function akun(): bool
    {
        $a = User::where('username', 'demo.operator1')->first();
        if (! $a) {
            return false;
        }
        foreach (['bpd' => 'bpd', 'bendahara_desa' => 'bendaharadesa', 'kepala_dusun' => 'kadus', 'petugas_gudang' => 'gudang', 'operator_sppg' => 'sppg', 'operator_iot' => 'iot', 'operator_gis' => 'gis', 'pustakawan' => 'pustakawan', 'peneliti' => 'peneliti'] as $peran => $u) {
            if ($r = Role::where('key', $peran)->first()) {
                $x = User::firstOrNew(['username' => "demo.$u"]);
                $x->exists || $x->fill(['name' => $r->name.' Demo'])->forceFill(['password' => $a->password, 'role_id' => $r->id, 'village_id' => $r->scope === 'desa' ? $a->village_id : null, 'active' => true])->save();
            }
        }

        return true;
    }

    private function desa(Village $v, int $j, User $o): void
    {
        $this->administrasi($j, $o);
        $n = NaskahHukum::create(['judul' => 'Rancangan Peraturan Desa tentang Pengelolaan Air Bersih (rekaan)', 'jenis' => 'peraturan_desa', 'teks' => self::NASKAH]);
        app(PeriksaNaskah::class)->periksa($n);
        $this->peringatan($j);
        $this->literasi($j);
        $this->partisipasi($j);
    }

    private function administrasi(int $j, User $o): void
    {
        TemplatBawaan::pasang();
        $ttd = null;
        foreach ([['Kepala Desa', 'pemerintah_desa', 'L', 'S1'], ['Sekretaris Desa', 'pemerintah_desa', 'P', 'S1'], ['Kaur Keuangan', 'pemerintah_desa', 'P', 'D3'], ['Ketua BPD', 'bpd', 'L', 'SMA']] as $i => [$jab, $lem, $jk, $pd]) {
            $p = A\PejabatDesa::create(['nama' => ['Hendra Santoso', 'Ratna Utami', 'Yuni Permata', 'Togar Hidayat'][($i + $j) % 4].' (rekaan)', 'lembaga' => $lem, 'jabatan' => $jab, 'jenis_kelamin' => $jk, 'pendidikan' => $pd, 'nomor_sk' => 'SK-DEMO/'.($i + 1), 'tanggal_sk' => '2024-01-02', 'akhir_jabatan' => '2030-01-01', 'boleh_tanda_tangan' => $i < 2, 'aktif' => true]);
            $ttd ??= $p;
        }
        $s = app(SuratService::class);
        $kades = User::where('village_id', $o->village_id)->whereHas('role', fn ($q) => $q->where('key', 'kepala_desa'))->first();
        $isi = ['domisili' => ['alamat_domisili' => 'Jalan Demo No. 3', 'sejak' => '2015-06-01'], 'usaha' => ['nama_usaha' => 'Keripik Demo', 'bidang_usaha' => 'pangan olahan', 'alamat_usaha' => 'Dusun Satu', 'sejak' => '2022-03-01'], 'pengantar_adminduk' => ['layanan' => 'kartu keluarga baru']];
        foreach (Penduduk::whereNotNull('nik')->orderBy('id')->limit(4)->get() as $i => $w) {
            $k = array_keys($isi)[$i % 3];
            [$x] = $s->ajukan(A\JenisSurat::where('kode', $k)->first(), ['penduduk_id' => $w->id, 'keperluan' => ['persyaratan administrasi', 'pengajuan modal usaha', 'pembaruan data'][$i % 3], 'isian' => $isi[$k]], 'loket');
            if ($i < 3) {
                auth()->setUser($o);
                $s->verifikasi($x, true, null);
            }
            if ($i < 2 && $kades && $kades->id !== $o->id) {
                auth()->setUser($kades);
                $s->terbitkan($x->fresh(), $ttd);
                auth()->setUser($o);
            }
        }
        foreach ([['masuk', 'Kecamatan Demo', 'Undangan rapat koordinasi'], ['masuk', 'Puskesmas Demo', 'Jadwal imunisasi'], ['keluar', 'Kecamatan Demo', 'Laporan bulanan kependudukan']] as $i => [$arah, $pihak, $hal]) {
            A\AgendaSurat::create(['arah' => $arah, 'tanggal_agenda' => now()->subDays(20 - $i * 5)->toDateString(), 'nomor_surat' => "0$i/DEMO/2026", 'tanggal_surat' => now()->subDays(22 - $i * 5)->toDateString(), 'pihak' => $pihak, 'perihal' => $hal, 'sifat' => 'biasa', 'nomor_agenda' => $i + 1]);
        }
        A\ProdukHukum::create(['jenis' => 'peraturan_desa', 'nomor' => '1', 'tahun' => 2026, 'tentang' => 'Pengelolaan Sampah (rekaan)', 'tanggal_ditetapkan' => '2026-03-10', 'tanggal_diundangkan' => '2026-03-11', 'tahap' => 'diundangkan']);
        foreach ([['Tanah kantor desa', 'tanah', 250000000], ['Komputer pelayanan', 'peralatan_mesin', 9500000], ['Balai pertemuan', 'gedung_bangunan', 320000000]] as [$nm, $g, $nl]) {
            A\AsetDesa::create(['nama' => $nm, 'golongan' => $g, 'asal' => 'dibeli_sendiri', 'tanggal_perolehan' => '2023-05-01', 'jumlah' => 1, 'nilai' => $nl, 'kondisi' => 'baik', 'lokasi' => 'Kantor desa']);
        }
        foreach ([['Penerimaan dana desa tahap satu', 300000000, 0], ['Pembelian alat tulis', 0, 1250000], ['Pembayaran pekerjaan jalan usaha tani', 0, 85000000]] as $i => [$u, $m, $k]) {
            A\KasDesa::create(['buku' => 'kas_umum', 'tanggal' => now()->subDays(40 - $i * 10)->toDateString(), 'nomor_bukti' => 'KAS-DEMO-'.($i + 1), 'uraian' => $u, 'penerimaan' => $m, 'pengeluaran' => $k]);
        }
    }

    private function peringatan(int $j): void
    {
        $k = Komoditas::orderBy('id')->first();
        $k && AturanPeringatan::create(['nama' => 'Stok '.$k->nama.' menipis', 'kategori' => 'pangan', 'sumber' => 'stok_pangan', 'komoditas_id' => $k->id, 'arah' => 'di_bawah', 'batas_waspada' => 200, 'batas_siaga' => 100, 'batas_darurat' => 50, 'dasar' => 'Ambang rekaan untuk peragaan.']);
        $s = app(InsidenService::class);
        foreach ([['Genangan di jalan dusun', 'banjir', 'waspada', 2, null], ['Saluran irigasi tersumbat', 'infrastruktur', 'informasi', 30, 'ditangani'], ['Pohon tumbang menutup jalan', 'cuaca', 'siaga', 96, 'selesai']] as $i => [$jd, $kt, $tk, $jam, $ke]) {
            $x = $s->buat(['judul' => $jd, 'kategori' => $kt, 'tingkat' => $tk, 'mulai' => now()->subHours($jam), 'lokasi' => 'Dusun '.['Satu', 'Dua'][$i % 2], 'uraian' => 'Kejadian rekaan untuk peragaan.', 'imbauan' => 'Gunakan jalan lain sampai petugas selesai bekerja.', 'simulasi' => true]);
            if ($ke) {
                $s->ubah($x->fresh(), 'ditangani', 'Petugas menuju lokasi.');
                $ke === 'selesai' && $s->ubah($x->fresh(), 'selesai', 'Jalan sudah dapat dilalui.');
            }
        }
    }

    private function literasi(int $j): void
    {
        $b = [];
        foreach ([['Bertani Cabai di Lahan Sempit', 'pertanian'], ['Dongeng Kancil untuk Anak', 'anak'], ['Gizi Keluarga Sehari-hari', 'kesehatan'], ['Membuat Pupuk Kompos', 'pertanian'], ['Belajar Komputer dari Nol', 'keterampilan'], ['Kumpulan Cerpen Desa', 'fiksi']] as $i => [$jd, $kt]) {
            $b[] = L\BukuPustaka::create(['kode' => 'PUS-'.sprintf('%03d', $i + 1), 'judul' => $jd, 'pengarang' => 'Penulis Rekaan', 'kategori' => $kt, 'jumlah' => 2 + $i % 3, 'rak' => 'R'.(1 + $i % 3)]);
        }
        foreach (['anak', 'pelajar', 'umum'] as $i => $g) {
            $a = L\AnggotaPustaka::create(['nomor' => 'AGT-'.sprintf('%03d', $i + 1), 'nama' => ['Maya Kusuma', 'Bayu Pratama', 'Rosma Utami'][$i], 'golongan' => $g]);
            L\PinjamanBuku::create(['buku_pustaka_id' => $b[$i]->id, 'anggota_pustaka_id' => $a->id, 'tanggal_pinjam' => now()->subDays(4 + $i * 5)->toDateString(), 'jatuh_tempo' => now()->subDays($i * 5 - 3)->toDateString()]);
        }
        L\KegiatanLiterasi::create(['nama' => 'Kelas membaca sore', 'jenis' => 'membaca', 'tanggal' => now()->subDays(12)->toDateString(), 'tempat' => 'Perpustakaan desa', 'peserta_laki' => 9 + $j, 'peserta_perempuan' => 13]);
        foreach (Sekolah::orderBy('id')->limit(2)->get() as $i => $s) {
            L\GuruSekolah::create(['sekolah_id' => $s->id, 'nama' => ['Lestari Wijaya', 'Agus Saputra'][$i], 'tugas' => ['Guru kelas', 'Matematika'][$i], 'kepegawaian' => ['asn', 'honorer'][$i], 'pendidikan' => 'S1']);
        }
        L\AnakPutusSekolah::create(['nama' => 'Anak Rekaan', 'umur' => 14, 'jenis_kelamin' => 'L', 'jenjang_terakhir' => 'SMP', 'penyebab' => 'ekonomi', 'rencana' => 'Didaftarkan ke program kesetaraan.', 'status' => 'didampingi']);
        L\BeasiswaDesa::create(['program' => 'Beasiswa Desa (rekaan)', 'tahun' => 2026, 'sumber_dana' => 'PADes', 'penerima' => 'Siswa Rekaan', 'jenjang' => 'SMA', 'nilai' => 1500000, 'status' => 'disalurkan']);
        L\PendidikanNonformal::create(['nama' => 'Kelompok Belajar Paket B', 'jenis' => 'paket_b', 'penyelenggara' => 'PKBM Demo', 'peserta' => 18, 'mulai' => '2026-07-15']);
    }

    private function partisipasi(int $j): void
    {
        $s = P\Survei::create(['judul' => 'Kepuasan pelayanan kantor desa', 'pengantar' => 'Jawaban dipakai untuk memperbaiki pelayanan. Survei ini tidak meminta nama.', 'mulai' => now()->subDays(14)->toDateString(), 'sampai' => now()->addDays(60)->toDateString(), 'status' => 'draf', 'hasil_publik' => true]);
        $a = P\PertanyaanSurvei::create(['survei_id' => $s->id, 'urutan' => 1, 'pertanyaan' => 'Layanan apa yang terakhir Anda pakai?', 'jenis' => 'pilihan', 'pilihan' => "Surat\nPengaduan\nPerpustakaan"]);
        $b = P\PertanyaanSurvei::create(['survei_id' => $s->id, 'urutan' => 2, 'pertanyaan' => 'Seberapa puas Anda?', 'jenis' => 'skala']);
        $s->update(['status' => 'terbit']);
        foreach (range(1, 12) as $i) {
            app(SurveiService::class)->simpan($s, [$a->id => mt_rand(0, 2), $b->id => mt_rand(2, 5)]);
        }
        foreach ([['Lampu jalan di dekat sekolah', 'pembangunan', 'diterima'], ['Pelatihan pemasaran daring', 'pemberdayaan', 'dipertimbangkan'], ['Jadwal angkut sampah ditambah', 'lingkungan', 'masuk']] as $i => [$jd, $bd, $st]) {
            P\UsulanWarga::create(['judul' => $jd, 'bidang' => $bd, 'uraian' => 'Usulan rekaan untuk peragaan.', 'lokasi' => 'Dusun Satu', 'status' => $st, 'publik' => $i < 2]);
        }
        P\MusyawarahDesa::create(['nama' => 'Musyawarah Perencanaan Desa', 'jenis' => 'musrenbang', 'waktu' => now()->addDays(20), 'tempat' => 'Balai desa', 'pokok_bahasan' => 'Penyusunan prioritas kegiatan tahun depan.', 'publik' => true]);
    }
}
