<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use App\Models\Region;
use App\Models\Role;
use App\Models\User;
use App\Models\Village;
use App\Support\Tenancy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\Bumdes\Models as B;
use Modules\Bumdes\Services\JurnalService;
use Modules\Bumdes\Services\PersediaanService;
use Modules\Complaints\Models\KategoriPengaduan;
use Modules\Complaints\Services\PengaduanService;
use Modules\Education\Models as E;
use Modules\Farming\Models as F;
use Modules\FoodSecurity\Models as K;
use Modules\FoodStorage\Models as L;
use Modules\FoodStorage\Services\StokService;
use Modules\Gis\Models\ObjekPeta;
use Modules\Governance\Models as G;
use Modules\Health\Models as H;
use Modules\Infrastructure\Models as I;
use Modules\Iot\Models as T;
use Modules\Mbg\Models as M;
use Modules\Pos\Services\KasirService;
use Modules\Posyandu\Models as P;
use Modules\Referensi\Models\Komoditas;
use Modules\Umkm\Models as U;

/**
 * Data demo sintetis. Semua wilayah, orang, dan angka adalah rekaan; kode wilayah 99 tidak dipakai Kemendagri.
 * Transaksi dibuat melalui layanan yang sama dengan aplikasi, sehingga stok, jurnal, dan nomor dokumen konsisten.
 */
class DemoSeeder extends Seeder
{
    private const DEPAN = ['Budi', 'Siti', 'Agus', 'Dewi', 'Rahmat', 'Nur', 'Joko', 'Lestari', 'Hendra', 'Wati', 'Bayu', 'Ratna', 'Dedi', 'Yuni', 'Andi', 'Maya', 'Rizal', 'Indah', 'Surya', 'Fitri', 'Togar', 'Rosma', 'Eko', 'Melati'];
    private const BELAKANG = ['Santoso', 'Rahayu', 'Wijaya', 'Hasanah', 'Siregar', 'Pratama', 'Lubis', 'Kusuma', 'Harahap', 'Permata', 'Nasution', 'Utami', 'Ginting', 'Saputra', 'Handayani', 'Hidayat'];
    private const DESA = ['Mekar Sari', 'Sumber Rejeki', 'Tanjung Harapan', 'Suka Damai', 'Bina Karya', 'Telaga Biru', 'Karang Asri', 'Pematang Indah', 'Lembah Hijau', 'Rimba Jaya'];

    private Tenancy $t;
    private array $kom;
    private Carbon $kini;

    public function run(): void
    {
        $sandi = Str::password(12, symbols: false);
        $this->jalankan($sandi);
        $this->command?->info("Kata sandi semua akun demo: $sandi");
        $this->command?->line('Kata sandi ini hanya ditampilkan sekali.');
    }

    public static function terpasang(): bool { return Pengaturan::where(['kunci' => 'data_demo', 'nilai' => '1'])->exists(); }

    public function jalankan(string $sandi): void
    {
        if (self::terpasang()) {
            // Data demo dari demo.sql tidak membawa kata sandi yang dapat dipakai, jadi kata sandinya dipasang di sini.
            User::where('username', 'like', 'demo.%')->update(['password' => Hash::make($sandi)]);

            return;
        }
        set_time_limit(900);
        // Benih tetap membuat data demo sama di setiap pemasangan.
        mt_srand(20260101);
        $this->t = app(Tenancy::class);
        $this->kini = now()->startOfDay()->addHours(10);
        $this->kom = Komoditas::pluck('id', 'kode')->all();
        app()->instance('audit.senyap', true);
        try {
            $this->semua($sandi);
            app(DemoPembangunanSeeder::class)->run();
            app(DemoLanjutanSeeder::class)->run();
            Pengaturan::updateOrCreate(['kunci' => 'data_demo'], ['nilai' => '1']);
        } finally {
            Carbon::setTestNow();
            app()->forgetInstance('audit.senyap');
            auth()->forgetUser();
        }
    }

    private function nama(): string { return self::DEPAN[mt_rand(0, 23)].' '.self::BELAKANG[mt_rand(0, 15)]; }
    private function acak(float $a, float $b, int $d = 0): float { return round($a + mt_rand() / mt_getrandmax() * ($b - $a), $d); }
    private function hari(int $lalu): string { return $this->kini->copy()->subDays($lalu)->toDateString(); }
    private function telp(): string { return '0800-0000-'.str_pad((string) mt_rand(0, 9999), 4, '0', STR_PAD_LEFT); }

    private function akun(string $peran, string $nama, string $user, string $hash, array $lain = []): User
    {
        $u = User::firstOrNew(['username' => $user]);
        $u->fill(['name' => $nama])->forceFill($lain + ['password' => $hash, 'role_id' => Role::where('key', $peran)->value('id'), 'active' => true])->save();

        return $u;
    }

    private function semua(string $sandi): void
    {
        $hash = Hash::make($sandi);
        $prov = Region::firstOrCreate(['code' => '99'], ['level' => 'provinsi', 'name' => 'Provinsi Demo']);
        $this->akun('admin_provinsi', 'Admin Provinsi Demo', 'demo.provinsi', $hash, ['region_id' => $prov->id]);
        $desa = [];
        foreach (['Kabupaten Demo Utara' => ['Kecamatan Hulu', 'Kecamatan Hilir'], 'Kabupaten Demo Selatan' => ['Kecamatan Pesisir', 'Kecamatan Lembah']] as $kn => $kc) {
            $kab = Region::firstOrCreate(['code' => '99.0'.(count($desa) ? 2 : 1)], ['parent_id' => $prov->id, 'level' => 'kabupaten', 'name' => $kn]);
            count($desa) || $this->akun('admin_kabupaten', 'Admin Kabupaten Demo Utara', 'demo.kabupaten', $hash, ['region_id' => $kab->id]);
            foreach ($kc as $i => $n) {
                $kec = Region::firstOrCreate(['code' => $kab->code.'.0'.($i + 1)], ['parent_id' => $kab->id, 'level' => 'kecamatan', 'name' => $n]);
                count($desa) || $this->akun('admin_kecamatan', 'Admin Kecamatan Hulu', 'demo.kecamatan', $hash, ['region_id' => $kec->id]);
                for ($d = 0; $d < ($i === 0 ? 3 : 2); $d++) {
                    $j = count($desa);
                    $r = Region::firstOrCreate(['code' => $kec->code.'.200'.($d + 1)], ['parent_id' => $kec->id, 'level' => 'desa', 'name' => self::DESA[$j]]);
                    $desa[] = $v = Village::firstOrCreate(['region_id' => $r->id], ['name' => $r->name, 'slug' => Str::slug($r->name), 'head_name' => $this->nama(), 'address' => 'Jalan Balai Desa No. '.($j + 1), 'phone' => $this->telp(), 'email' => "desa$j@example.invalid", 'lat' => 3.25 + $j * 0.05, 'lng' => 98.95 + ($j % 3) * 0.06,
                        'history' => "Desa {$r->name} adalah desa rekaan yang dibuat untuk memperagakan aplikasi. Seluruh nama, angka, dan peristiwa di dalamnya bukan data nyata.", 'vision' => 'Desa yang mandiri pangan, melek data, dan melayani warganya dengan baik.', 'mission' => "Memperkuat layanan administrasi.\nMengembangkan usaha desa dan pertanian.\nMenjaga gizi dan kesehatan keluarga."]);
                    foreach (['Dusun Satu', 'Dusun Dua'] as $x => $dn) {
                        $ds = Region::firstOrCreate(['code' => $r->code.'.'.($x + 1)], ['parent_id' => $r->id, 'level' => 'dusun', 'name' => $dn]);
                        $rw = Region::firstOrCreate(['code' => $ds->code.'.1'], ['parent_id' => $ds->id, 'level' => 'rw', 'name' => 'RW 001']);
                        foreach ([1, 2] as $rt) {
                            Region::firstOrCreate(['code' => $rw->code.'.'.$rt], ['parent_id' => $rw->id, 'level' => 'rt', 'name' => 'RT 00'.$rt]);
                        }
                    }
                }
            }
        }
        $this->t->forget();
        foreach ($desa as $j => $v) {
            $u = $this->pengguna($v, $j, $hash);
            // Desa yang sudah terisi dilewati, sehingga proses yang terputus dapat dilanjutkan.
            if ($this->t->runAs($v->id, fn () => B\Bumdes::exists())) {
                continue;
            }
            auth()->setUser($u['operator']);
            $this->t->runAs($v->id, fn () => DB::connection('operations')->transaction(fn () => $this->desa($v, $j, $u)));
        }
    }

    private function pengguna(Village $v, int $j, string $hash): array
    {
        $x = ['village_id' => $v->id];
        $o = ['operator' => $this->akun('operator_desa', "Operator {$v->name}", 'demo.operator'.($j + 1), $hash, $x), 'kades' => $this->akun('kepala_desa', $v->head_name, 'demo.kades'.($j + 1), $hash, $x)];
        // Kelengkapan 24 peran berada di desa pertama.
        foreach ($j ? ['kasir_bumdes' => 'kasir', 'pelaku_umkm' => 'umkm'] : ['sekretaris_desa' => 'sekdes', 'kaur_pemerintahan' => 'pemerintahan', 'kaur_keuangan' => 'keuangan', 'kaur_perencanaan' => 'perencanaan', 'kasi_pelayanan' => 'pelayanan', 'pengelola_bumdes' => 'bumdes', 'bendahara_bumdes' => 'bendahara', 'kasir_bumdes' => 'kasir', 'pengelola_lumbung' => 'lumbung', 'petugas_pertanian' => 'pertanian', 'ketua_kelompok_tani' => 'poktan', 'petugas_posyandu' => 'posyandu', 'tenaga_kesehatan' => 'nakes', 'pengelola_dapur' => 'dapur', 'petugas_distribusi' => 'distribusi', 'admin_sekolah' => 'sekolah', 'pelaku_umkm' => 'umkm', 'masyarakat' => 'warga'] as $p => $n) {
            $o[$n] = $this->akun($p, $this->nama(), "demo.$n".($j ? $j + 1 : ''), $hash, $x);
        }

        return $o;
    }

    private function desa(Village $v, int $j, array $u): void
    {
        $this->pemerintahan($v, $j);
        $tanam = $this->pertanian($v, $j);
        $sekolah = E\Sekolah::create(['nama' => 'SD Negeri Demo '.($j + 1), 'jenjang' => 'SD', 'kepala_sekolah' => $this->nama(), 'alamat' => 'Dusun Satu', 'penerima_mbg' => 120 + $j * 12, 'lat' => $v->lat + 0.004, 'lng' => $v->lng - 0.003]);
        foreach (range(1, 6) as $k) {
            E\KelasAgregat::create(['sekolah_id' => $sekolah->id, 'tahun_ajaran' => '2026/2027', 'nama_kelas' => "Kelas $k", 'siswa_laki' => 9 + ($k + $j) % 4, 'siswa_perempuan' => 10 + ($k * 2 + $j) % 4]);
        }
        isset($u['sekolah']) && $u['sekolah']->forceFill(['ref_type' => 'sekolah', 'ref_id' => $sekolah->id])->save();
        if ($j < 5) {
            $this->lumbung($v, $j, $tanam);
            $this->mbg($v, $j, $sekolah);
            $this->iot($v, $j);
        }
        $this->bumdes($v, $j, $u);
        $this->umkm($v, $j, $u);
        $this->kesehatan($v, $j);
        $this->pembangunan($v, $j);
        $this->pengaduan($v, $j, $u);
    }

    private function pemerintahan(Village $v, int $j): void
    {
        foreach (['Kepala Desa', 'Sekretaris Desa', 'Kaur Keuangan', 'Kaur Perencanaan', 'Kasi Pelayanan', 'Kepala Dusun Satu'] as $i => $jb) {
            G\Aparatur::create(['external_id' => "DEMO-$i", 'nama' => $i ? $this->nama() : $v->head_name, 'jabatan' => $jb, 'nomor_sk' => '141/'.(10 + $i).'/2024', 'masa_jabatan' => $i ? null : '2024-2032', 'aktif' => true, 'urutan' => $i]);
        }
        $n = 1400 + $j * 130;
        $sp = function ($kel, $k, $l, $a, $b) { G\StatistikPenduduk::create(['kelompok' => $kel, 'kunci' => $k, 'label' => $l, 'laki' => $a, 'perempuan' => $b, 'jumlah' => $a + $b, 'per_tanggal' => $this->hari(0)]); };
        $l = intdiv($n, 2) + 7;
        $sp('ringkasan', 'penduduk', 'Jumlah penduduk', $l, $n - $l);
        $sp('ringkasan', 'keluarga', 'Jumlah keluarga', intdiv($n, 4), 0);
        $bagi = function ($kel, array $porsi) use ($sp, $l, $n) {
            [$a, $b] = [$l, $n - $l];
            $akhir = array_key_last($porsi);
            foreach ($porsi as $k => $p) {
                [$x, $y] = $k === $akhir ? [$a, $b] : [(int) round($l * $p), (int) round(($n - $l) * $p)];
                $sp($kel, Str::slug($k), $k, $x, $y);
                $a -= $x;
                $b -= $y;
            }
        };
        $bagi('umur', ['0-4 tahun' => .08, '5-17 tahun' => .22, '18-59 tahun' => .58, '60 tahun ke atas' => .12]);
        $bagi('dusun', ['Dusun Satu' => .55, 'Dusun Dua' => .45]);
        $bagi('pekerjaan', ['Petani' => .32, 'Wiraswasta' => .14, 'Karyawan' => .11, 'Pelajar' => .23, 'Lainnya' => .20]);
        $bagi('pendidikan', ['Belum tamat SD' => .24, 'SD' => .26, 'SMP' => .21, 'SMA' => .23, 'Perguruan tinggi' => .06]);
        for ($i = 0; $i < 90; $i++) {
            G\LayananSurat::create(['external_id' => "DEMO-$i", 'tanggal' => $this->hari(mt_rand(1, 350)), 'jenis_surat' => ['Surat Keterangan Usaha', 'Surat Keterangan Domisili', 'Surat Pengantar', 'Surat Keterangan Tidak Mampu'][mt_rand(0, 3)], 'nomor_surat' => sprintf('470/%03d/DEMO', $i + 1), 'penandatangan' => 'Kepala Desa', 'status' => 'selesai']);
        }
        foreach (['sedang_diperiksa', 'menunggu_tanda_tangan', 'siap_diambil', 'sudah_diambil'] as $i => $s) {
            G\PermohonanSurat::create(['external_id' => "DEMO-$i", 'tanggal' => $this->hari($i + 1), 'jenis_surat' => 'Surat Keterangan Usaha', 'nomor_antrean' => 'A-'.($i + 1), 'status' => $s, 'tanggal_ubah' => $this->hari($i)]);
        }
        G\SuratMasuk::create(['external_id' => 'DEMO-1', 'tanggal' => $this->hari(9), 'nomor_surat' => '005/12/KEC-DEMO', 'pengirim' => 'Kantor Kecamatan', 'ringkasan' => 'Undangan rapat koordinasi desa.']);
        G\SuratKeluar::create(['external_id' => 'DEMO-1', 'tanggal' => $this->hari(6), 'nomor_surat' => '005/31/DEMO', 'tujuan' => 'Kantor Kecamatan', 'ringkasan' => 'Penyampaian laporan bulanan.']);
        foreach ([['peralatan', 'Laptop pelayanan', 9500000, 2023], ['gedung', 'Balai desa', 420000000, 2015], ['tanah', 'Tanah kas desa', 750000000, 1998]] as $i => [$g, $b, $h, $t]) {
            G\Inventaris::create(['external_id' => "DEMO-$i", 'golongan' => $g, 'nama_barang' => $b, 'kode_barang' => '02.0'.($i + 1), 'tahun' => $t, 'asal' => 'Pembelian APBDes', 'harga' => $h]);
        }
        $th = $this->kini->year;
        foreach ([['pendapatan', '4.1', 'Pendapatan Asli Desa', 85, .92], ['pendapatan', '4.2.1', 'Dana Desa', 870, 1], ['pendapatan', '4.2.3', 'Alokasi Dana Desa', 412, .97], ['belanja', '5.1', 'Penyelenggaraan Pemerintahan', 390, .93], ['belanja', '5.2', 'Pelaksanaan Pembangunan', 610, .86], ['belanja', '5.3', 'Pembinaan Kemasyarakatan', 120, .81], ['belanja', '5.4', 'Pemberdayaan Masyarakat', 247, .88], ['pembiayaan', '6.2', 'Penyertaan Modal BUMDes', 60, 1]] as [$jn, $kd, $ur, $jt, $r]) {
            $a = ($jt + $j * 7) * 1e6;
            G\Anggaran::create(['tahun' => $th, 'jenis' => $jn, 'kode' => $kd, 'uraian' => $ur, 'anggaran' => $a, 'realisasi' => round($a * $r)]);
        }
        foreach ([['Musyawarah perencanaan pembangunan desa', 6, 'Balai desa'], ['Gotong royong saluran irigasi', 11, 'Dusun Dua'], ['Pelatihan pembukuan UMKM', 1, 'Aula BUMDes'], ['Rapat koordinasi perangkat', -12, 'Kantor desa']] as [$jd, $h, $lk]) {
            G\Agenda::create(['judul' => $jd, 'mulai' => $this->kini->copy()->addDays($h)->setTime(9, 0), 'selesai' => $this->kini->copy()->addDays($h)->setTime(12, 0), 'lokasi' => $lk, 'penyelenggara' => 'Pemerintah desa', 'publik' => $h > 0]);
        }
        foreach ([['berita', 'Panen padi bersama kelompok tani', 'Kelompok tani melaksanakan panen padi bersama. Hasilnya dicatat pada aplikasi desa dan sebagian disimpan di lumbung pangan sebagai cadangan.'], ['pengumuman', 'Jadwal pelayanan akhir tahun', 'Kantor desa tetap melayani warga pada jam kerja. Layanan tutup pada hari libur nasional.'], ['potensi', 'Pertanian padi dan jagung', 'Lahan sawah desa cocok untuk padi dan jagung dengan pola tanam dua sampai tiga kali setahun.']] as $i => [$jn, $jd, $is]) {
            G\Berita::create(['jenis' => $jn, 'judul' => $jd, 'isi' => $is.' (Data demo)', 'kategori' => $jn === 'berita' ? 'pertanian' : 'umum', 'terbit_pada' => $this->hari($i * 9 + 2), 'status' => 'terbit']);
        }
        $kabar = [
            ['pembangunan', 'Perbaikan jalan dusun memasuki tahap akhir', 'Pekerjaan perkerasan jalan dusun hampir selesai. Warga diminta berhati-hati saat melintas sampai rambu dilepas.'],
            ['kesehatan', 'Posyandu membuka layanan timbang balita', 'Kader posyandu melayani penimbangan balita dan pemeriksaan ibu hamil. Warga diminta membawa buku KIA.'],
            ['ekonomi', 'Pelaku UMKM belajar mencatat penjualan harian', 'Pelatihan membahas pencatatan penjualan dan stok memakai ponsel. Peserta berlatih dengan contoh usahanya sendiri.'],
            ['lingkungan', 'Warga membersihkan saluran air sebelum musim hujan', 'Gotong royong dilakukan di sepanjang saluran utama supaya air tidak meluap ke permukiman.'],
            ['pendidikan', 'Perpustakaan desa menambah jam buka sore', 'Jam buka tambahan disediakan supaya anak sekolah dapat meminjam buku setelah pelajaran selesai.'],
            ['pemerintahan', 'Musyawarah desa membahas prioritas tahun depan', 'Perangkat desa, BPD, dan perwakilan warga membahas usulan kegiatan yang dikumpulkan dari setiap dusun.'],
            ['sosial_budaya', 'Pemuda desa berlatih tari untuk pentas akhir tahun', 'Latihan berlangsung di balai desa dan terbuka bagi warga yang ingin bergabung.'],
        ];
        [$kt, $jd, $is] = $kabar[$j % count($kabar)];
        G\Berita::create(['jenis' => 'berita', 'kategori' => $kt, 'judul' => $jd, 'ringkasan' => strtok($is, '.').'.', 'isi' => $is.' (Data demo)', 'penulis' => 'Tim informasi desa', 'terbit_pada' => $this->hari($j % 7), 'status' => 'terbit', 'utama' => $j < 2]);
        foreach ([
            ['persyaratan_layanan', 'Persyaratan Surat Keterangan Usaha', 'Pemohon membawa KTP dan Kartu Keluarga asli beserta salinannya. Pemohon menyerahkan surat pengantar RT dan RW serta foto tempat usaha. Permohonan surat keterangan usaha diajukan di loket pelayanan atau melalui layanan mandiri OpenSID. Surat selesai paling lama dua hari kerja dan tidak dipungut biaya.'],
            ['persyaratan_layanan', 'Persyaratan Surat Keterangan Domisili', 'Persyaratan surat domisili adalah KTP dan Kartu Keluarga, surat pengantar RT dan RW, serta bukti menempati rumah. Surat keterangan domisili berlaku enam bulan dan tidak dipungut biaya.'],
            ['sop', 'Tata Cara Pendaftaran UMKM Desa', 'Pelaku usaha mendaftar UMKM dengan meminta akun pelaku UMKM kepada operator desa. Setelah masuk, pelaku usaha mengisi profil usaha, kategori, nomor izin berusaha bila ada, dan produk. Pemerintah desa memeriksa pendaftaran paling lama tiga hari kerja sebelum produk tampil di pasar desa.'],
            ['sop', 'Tata Cara Pengaduan Masyarakat', 'Warga mengajukan pengaduan melalui halaman Pengaduan di portal desa. Warga menerima nomor tiket dan kode lacak yang harus disimpan. Pengaduan diverifikasi paling lama tiga hari kerja, lalu diteruskan kepada penanggung jawab. Perkembangan dapat dilihat dengan nomor tiket dan kode lacak.'],
            ['perdes', 'Peraturan Desa tentang Pengelolaan BUMDes (contoh)', 'Hasil usaha BUMDes dibagi untuk penambahan modal, pendapatan asli desa, cadangan, dan pengurus sesuai anggaran dasar. Pengelola menyampaikan laporan keuangan kepada musyawarah desa sedikitnya satu kali dalam setahun. Dokumen ini adalah contoh dan bukan produk hukum yang berlaku.'],
        ] as $i => [$jn, $jd, $is]) {
            G\DokumenPublik::create(['jenis' => $jn, 'judul' => $jd, 'nomor' => 'DEMO-'.($i + 1), 'tahun' => $th, 'isi_teks' => $is, 'akses' => 'publik']);
        }
        G\DokumenPublik::create(['jenis' => 'laporan', 'judul' => 'Catatan internal rapat anggaran', 'tahun' => $th, 'isi_teks' => 'Catatan internal rapat anggaran perubahan yang belum disahkan.', 'akses' => 'internal']);
        [$a, $b] = [$v->lat, $v->lng];
        $kotak = fn ($y1, $x1, $y2, $x2) => json_encode(['type' => 'Polygon', 'coordinates' => [[[$b + $x1, $a + $y1], [$b + $x2, $a + $y1], [$b + $x2 + .002, $a + ($y1 + $y2) / 2], [$b + $x2, $a + $y2], [$b + $x1, $a + $y2], [$b + $x1, $a + $y1]]]]);
        foreach ([['Batas Desa '.$v->name, 'batas_desa', $kotak(-.016, -.018, .016, .018), '#0f766e'], ['Dusun Satu', 'batas_dusun', $kotak(-.015, -.017, .015, 0), '#2563eb'], ['Dusun Dua', 'batas_dusun', $kotak(-.015, .001, .015, .017), '#7c3aed'], ['Kantor Desa', 'kantor_desa', json_encode(['type' => 'Point', 'coordinates' => [$b, $a]]), '#dc2626'], ['Jalan Poros Desa', 'jalan', json_encode(['type' => 'LineString', 'coordinates' => [[$b - .017, $a - .002], [$b, $a], [$b + .016, $a + .004]]]), '#334155'], ['Saluran Irigasi', 'irigasi', json_encode(['type' => 'LineString', 'coordinates' => [[$b - .01, $a + .014], [$b - .006, $a + .002], [$b - .004, $a - .013]]]), '#0284c7']] as [$n2, $lp, $g, $w]) {
            ObjekPeta::create(['nama' => $n2, 'lapisan' => $lp, 'geometri' => $g, 'warna' => $w, 'publik' => true]);
        }
    }

    private function pertanian(Village $v, int $j): array
    {
        $tani = [];
        foreach (['Tani Maju', 'Karya Tani'] as $i => $n) {
            $kt = F\KelompokTani::create(['nama' => $n, 'ketua' => $this->nama(), 'tahun_berdiri' => 2010 + $i + $j, 'kelas' => ['lanjut', 'madya'][$i], 'alamat' => $i ? 'Dusun Dua' : 'Dusun Satu']);
            for ($k = 0; $k < 3; $k++) {
                $tani[] = F\Petani::create(['kelompok_tani_id' => $kt->id, 'nama' => $this->nama(), 'jenis_kelamin' => $k === 2 ? 'P' : 'L', 'telepon' => $this->telp(), 'alamat' => $kt->alamat]);
            }
        }
        $panen = [];
        foreach ($tani as $i => $p) {
            $luas = $this->acak(.4, 1.8, 2);
            $y = $v->lat - .012 + $i * .004;
            $x = $v->lng + ($i % 2 ? .008 : -.013);
            $s = sqrt($luas * 10000) / 111320;
            $lh = F\Lahan::create(['petani_id' => $p->id, 'nama' => "Petak {$p->nama}", 'jenis_lahan' => $i % 3 ? 'sawah_irigasi' : 'tegalan', 'status_kelola' => ['milik', 'sewa', 'bagi_hasil'][$i % 3], 'luas_ha' => $luas, 'lat' => $y + $s / 2, 'lng' => $x + $s / 2, 'batas' => json_encode(['type' => 'Polygon', 'coordinates' => [[[$x, $y], [$x + $s, $y], [$x + $s, $y + $s], [$x, $y + $s], [$x, $y]]]])]);
            $kode = $i % 3 ? 'GKG' : 'JGG';
            $mutu = $this->acak(.85, 1.15, 3);
            // Tujuh musim dengan jeda empat bulan; tiap petani bergeser agar panen tersebar sepanjang tahun.
            for ($m = 7; $m >= 0; $m--) {
                $tgl = $this->kini->copy()->subDays($m * 122 + 20 + $i * 19);
                $est = $tgl->copy()->addDays($kode === 'GKG' ? 112 : 104);
                $sudah = $est->lt($this->kini->copy()->subDay());
                $pupuk = $this->acak(900000, 2600000);
                $hasil = $luas * ($kode === 'GKG' ? 3900 : 4600) * $mutu * (.78 + $pupuk / 7000000) * (1 + .08 * sin($m)) * $this->acak(.94, 1.06, 3);
                $t = F\Tanam::create(['kode' => sprintf('TNM-%d%02d-%d', $tgl->year, $tgl->month, $i + 1), 'lahan_id' => $lh->id, 'komoditas_id' => $this->kom[$kode], 'tanggal_tanam' => $tgl->toDateString(), 'estimasi_panen' => $est->toDateString(), 'luas_tanam_ha' => $luas, 'estimasi_produksi_kg' => round($luas * ($kode === 'GKG' ? 4500 : 5200)), 'kondisi' => 'baik', 'status' => $sudah ? 'selesai' : 'tumbuh']);
                foreach ([['pupuk', 'NPK dan urea', $pupuk * $luas, 300 * $luas], ['benih', 'Benih bersertifikat', $this->acak(280000, 520000) * $luas, 25 * $luas], ['pestisida', 'Pestisida nabati', $this->acak(80000, 330000) * $luas, 3 * $luas], ['tenaga_kerja', 'Upah olah tanah dan panen', 3200000 * $luas, 20 * $luas]] as [$js, $nm, $by, $jm]) {
                    F\Saprodi::create(['tanam_id' => $t->id, 'tanggal' => $tgl->toDateString(), 'jenis' => $js, 'nama' => $nm, 'jumlah' => round($jm, 1), 'satuan' => $js === 'tenaga_kerja' ? 'HOK' : 'kg', 'biaya' => round($by)]);
                }
                if ($sudah) {
                    $panen[] = F\Panen::create(['tanam_id' => $t->id, 'tanggal' => $est->copy()->addDays(mt_rand(-2, 1))->toDateString(), 'jumlah_kg' => round($hasil), 'mutu' => ['A', 'B', 'B'][mt_rand(0, 2)], 'harga_kg' => $kode === 'GKG' ? 6500 : 5500]);
                }
            }
        }
        F\Hama::create(['lahan_id' => $lh->id, 'tanggal' => $this->hari(13), 'jenis_hama' => 'Wereng batang cokelat', 'tingkat' => 'ringan', 'tindakan' => 'Pengamatan mingguan dan pengaturan jarak tanam.']);
        for ($i = 1; $i <= 14; $i++) {
            F\Cuaca::create(['tanggal' => $this->hari($i), 'curah_hujan_mm' => max(0, $this->acak(-8, 32, 1)), 'suhu_min' => $this->acak(22, 24, 1), 'suhu_maks' => $this->acak(30, 34, 1), 'kelembapan' => $this->acak(74, 92), 'sumber' => 'Data demo sintetis']);
        }
        foreach (['BRS' => [82, 14000], 'TLR' => [7.5, 29000], 'CBM' => [2.2, 42000]] as $k => [$kon, $h]) {
            K\KebutuhanPangan::create(['komoditas_id' => $this->kom[$k], 'tahun' => $this->kini->year, 'jumlah_penduduk' => 1400 + $j * 130, 'konsumsi_kg_kapita_tahun' => $kon, 'sumber' => 'Angka demo, ganti dengan Susenas BPS']);
            for ($i = 0; $i < 12; $i++) {
                K\HargaPangan::create(['komoditas_id' => $this->kom[$k], 'tanggal' => $this->hari($i * 7), 'harga' => round($h * $this->acak(.93, 1.07, 3), -2), 'lokasi' => 'Pasar desa', 'sumber' => 'Data demo sintetis']);
            }
        }
        foreach ([['masuk_desa', 9000, 'Pasar kabupaten'], ['bantuan_warga', 450, 'Keluarga penerima bantuan']] as [$ar, $jm, $tj]) {
            K\DistribusiPangan::create(['komoditas_id' => $this->kom['BRS'], 'tanggal' => $this->hari(25), 'arah' => $ar, 'jumlah_kg' => $jm, 'tujuan' => $tj]);
        }
        K\KonsumsiPangan::create(['komoditas_id' => $this->kom['BRS'], 'periode' => $this->kini->copy()->startOfMonth()->subMonth()->toDateString(), 'jumlah_kg' => 340, 'jumlah_responden' => 50, 'metode' => 'Survei rumah tangga (demo)']);

        return $panen;
    }

    private function lumbung(Village $v, int $j, array $panen): void
    {
        $s = app(StokService::class);
        $g = [];
        foreach ([['Gudang Utama', 40000], ['Gudang Cadangan', 15000]] as $i => [$n, $kap]) {
            $g[] = L\Gudang::create(['nama' => $n, 'kapasitas_kg' => $kap, 'penanggung_jawab' => $this->nama(), 'kondisi' => $i && $j === 0 ? 'perlu_perbaikan' : 'baik', 'alamat' => 'Dusun Satu', 'lat' => $v->lat - .003 - $i * .002, 'lng' => $v->lng + .003]);
        }
        $mt = L\MitraLumbung::create(['nama' => 'Gabungan petani desa', 'jenis' => 'petani', 'telepon' => $this->telp()]);
        $dp = L\MitraLumbung::create(['nama' => 'Dapur MBG desa', 'jenis' => 'dapur_mbg']);
        $bm = L\MitraLumbung::create(['nama' => 'Unit Toko BUMDes', 'jenis' => 'bumdes']);
        $gkg = collect($panen)->filter(fn ($p) => $p->tanam->komoditas_id === $this->kom['GKG'])->sortBy('tanggal')->values();
        for ($w = 26; $w >= 1; $w--) {
            $tgl = $this->hari($w * 7);
            if ($w % 2 === 0) {
                $s->terima(['gudang_id' => $g[0]->id, 'komoditas_id' => $this->kom['BRS'], 'jumlah' => 1500 + mt_rand(0, 4) * 50, 'tanggal' => $tgl, 'harga' => 12500, 'mutu' => 'B', 'mitra_id' => $mt->id]);
            }
            // Pengeluaran wajar, ditambah satu lonjakan yang sengaja dibuat untuk memperagakan deteksi anomali.
            foreach ([[$dp, 330 + 45 * sin($w / 2)], [$bm, 260]] as [$m, $dsr]) {
                $s->keluarkan(['gudang_id' => $g[0]->id, 'komoditas_id' => $this->kom['BRS'], 'jumlah' => round($dsr * $this->acak(.9, 1.1, 3) * ($w === 5 && $m === $bm ? 3.6 : 1)), 'tanggal' => $tgl, 'harga' => 13200, 'mitra_id' => $m->id]);
            }
        }
        foreach ($gkg->take(-4) as $p) {
            $s->terima(['gudang_id' => $g[0]->id, 'komoditas_id' => $this->kom['GKG'], 'jumlah' => min(2500, round($p->jumlah_kg * .4)), 'tanggal' => $p->tanggal->toDateString(), 'harga' => 6500, 'mutu' => $p->mutu, 'mitra_id' => $mt->id, 'panen_id' => $p->id]);
        }
        $s->terima(['gudang_id' => $g[1]->id, 'komoditas_id' => $this->kom['TLR'], 'jumlah' => 120, 'tanggal' => $this->hari(13), 'harga' => 27000, 'mutu' => 'A', 'mitra_id' => $mt->id]);
        $s->transfer(['gudang_id' => $g[0]->id, 'gudang_tujuan_id' => $g[1]->id, 'komoditas_id' => $this->kom['BRS'], 'jumlah' => 300, 'tanggal' => $this->hari(3)]);
        $b = L\BatchStok::where('komoditas_id', $this->kom['GKG'])->first();
        $b && $s->opname($b->id, $b->sisa - 12, $this->hari(1), 'Susut pengeringan');
        foreach ([['BRS', 0, 4000, 20000], ['GKG', 0, 1000, null], ['TLR', 1, 50, null]] as [$k, $i, $mn, $mx]) {
            L\BatasStok::create(['gudang_id' => $g[$i]->id, 'komoditas_id' => $this->kom[$k], 'stok_minimum' => $mn, 'stok_maksimum' => $mx, 'hari_peringatan' => 14]);
        }
    }

    private function mbg(Village $v, int $j, E\Sekolah $s): void
    {
        $paud = E\Sekolah::create(['nama' => 'PAUD Demo '.($j + 1), 'jenjang' => 'PAUD', 'kepala_sekolah' => $this->nama(), 'alamat' => 'Dusun Dua', 'penerima_mbg' => 45, 'lat' => $v->lat - .006, 'lng' => $v->lng - .005]);
        foreach (['senin', 'selasa', 'rabu', 'kamis', 'jumat'] as $h) {
            E\JadwalMakan::create(['sekolah_id' => $s->id, 'hari' => $h, 'jam' => '10:00', 'jumlah_porsi' => $s->penerima_mbg]);
        }
        $d = M\Dapur::create(['kode_sppg' => 'SPPG-DEMO-'.($j + 1), 'nama' => 'Dapur MBG '.$v->name, 'kapasitas_porsi' => 600, 'penanggung_jawab' => $this->nama(), 'nomor_slhs' => 'DEMO/SLHS/'.($j + 1), 'alamat' => 'Dusun Satu', 'lat' => $v->lat + .002, 'lng' => $v->lng + .006]);
        $pt = null;
        foreach (['kepala', 'ahli_gizi', 'juru_masak', 'distribusi'] as $tg) {
            $x = M\PetugasDapur::create(['dapur_id' => $d->id, 'nama' => $this->nama(), 'tugas' => $tg]);
            $tg === 'juru_masak' && $pt = $x;
        }
        $pm = M\PemasokMbg::create(['nama' => 'Lumbung Pangan Desa', 'jenis' => 'lumbung', 'telepon' => $this->telp()]);
        $menu = [];
        foreach (['Nasi, tempe, bayam, dan pisang' => ['BRS' => 80, 'TPE' => 50, 'BYM' => 50, 'PSG' => 75], 'Nasi, ayam, wortel, dan pisang' => ['BRS' => 80, 'AYM' => 50, 'WRT' => 50, 'PSG' => 75], 'Nasi, tahu, tomat, dan pisang' => ['BRS' => 80, 'THU' => 75, 'TMT' => 40, 'PSG' => 75]] as $n => $bh) {
            $menu[] = $m = M\MenuMbg::create(['nama' => $n, 'jenis_pangan' => 'matang_panas', 'sasaran' => 'sd']);
            foreach ($bh as $k => $gr) {
                M\MenuBahan::create(['menu_mbg_id' => $m->id, 'komoditas_id' => $this->kom[$k], 'gram_per_porsi' => $gr]);
            }
        }
        $dasar = $s->penerima_mbg + 45;
        for ($h = 100; $h >= 0; $h--) {
            $tgl = $this->kini->copy()->subDays($h);
            if ($tgl->isWeekend() && $h > 0) {
                continue;
            }
            $jd = $h === 0;
            $porsi = $dasar - ($tgl->isFriday() ? 12 : 0) + mt_rand(-5, 5);
            $siap = $tgl->copy()->setTime(8, mt_rand(0, 25));
            $p = M\Produksi::create(['nomor_batch' => 'MBG-'.$tgl->format('ymd').'-'.($j + 1), 'dapur_id' => $d->id, 'menu_mbg_id' => $menu[$h % 3]->id, 'tanggal' => $tgl->toDateString(), 'jam_mulai' => $tgl->copy()->setTime(4, 30), 'jam_selesai' => $siap, 'jam_siap' => $siap, 'suhu_simpan' => $h % 9 === 4 ? null : $this->acak(62, 68, 1), 'jumlah_porsi' => $porsi, 'biaya_bahan' => $porsi * mt_rand(9300, 9900), 'biaya_operasional' => $porsi * 2800, 'petugas_dapur_id' => $pt->id, 'tahap' => $jd ? 'siap' : 'selesai', 'status_periksa' => 'lulus']);
            if ($h > 30) {
                continue;
            }
            foreach ([[$s, $porsi - 45], [$paud, 45]] as $i => [$sk, $n]) {
                $brk = $siap->copy()->addMinutes(25);
                $tb = $brk->copy()->addMinutes(mt_rand(18, 55));
                $sj = M\SuratJalan::create(['nomor' => 'SJ-'.$tgl->format('ymd').'-'.($j + 1).($i + 1), 'produksi_id' => $p->id, 'sekolah_id' => $sk->id, 'jumlah_porsi' => $n, 'pengantar' => $this->nama(), 'target_tiba' => $jd ? $this->kini->copy()->addHours(1) : $brk->copy()->addMinutes(45), 'status' => $jd ? ($i ? 'disiapkan' : 'dikirim') : 'diterima'] + ($jd && $i ? [] : ['jam_berangkat' => $brk]) + ($jd ? [] : ['jam_diterima' => $tb, 'nama_penerima' => $sk->kepala_sekolah, 'porsi_diterima' => $n, 'suhu_terima' => $this->acak(56, 63, 1)]));
                if (! $jd && $h % 3 === 0) {
                    M\EvaluasiMbg::create(['surat_jalan_id' => $sj->id, 'sekolah_id' => $sk->id, 'tanggal' => $tgl->toDateString(), 'nilai_rasa' => mt_rand(3, 5), 'nilai_mutu' => mt_rand(3, 5), 'sisa_porsi' => mt_rand(0, 9)]);
                }
            }
            if ($tgl->isMonday()) {
                M\PenerimaanBahan::create(['nomor' => 'TB-'.$tgl->format('ymd').'-'.($j + 1), 'dapur_id' => $d->id, 'pemasok_mbg_id' => $pm->id, 'komoditas_id' => $this->kom['BRS'], 'tanggal' => $tgl->toDateString(), 'jumlah_kg' => 80, 'harga_total' => 1056000, 'hasil_periksa' => 'diterima', 'lokasi_simpan' => 'kering']);
            }
        }
    }

    private function bumdes(Village $v, int $j, array $u): void
    {
        $b = B\Bumdes::create(['nama' => 'BUMDes '.$v->name.' Mandiri', 'nomor_badan_hukum' => 'DEMO-AHU-'.(100 + $j), 'nomor_perdes' => '0'.(1 + $j % 9).'/2019', 'tanggal_berdiri' => '2019-03-0'.(1 + $j % 9), 'modal_awal' => 60000000, 'telepon' => $this->telp(), 'alamat' => 'Dusun Satu', 'lat' => $v->lat - .002, 'lng' => $v->lng - .004]);
        $toko = B\UnitUsaha::create(['bumdes_id' => $b->id, 'nama' => 'Toko Sembako', 'jenis' => 'perdagangan', 'penanggung_jawab' => $this->nama()]);
        $sewa = B\UnitUsaha::create(['bumdes_id' => $b->id, 'nama' => 'Sewa Alat Pertanian', 'jenis' => 'persewaan', 'penanggung_jawab' => $this->nama()]);
        $u['kasir']->forceFill(['ref_type' => 'unit_usaha', 'ref_id' => $toko->id])->save();
        foreach ([['Penasihat', 'penasihat'], ['Direktur', 'pelaksana'], ['Bendahara', 'pelaksana'], ['Pengawas', 'pengawas'], ['Penjaga toko', 'karyawan']] as [$jb, $jn]) {
            B\PengurusBumdes::create(['bumdes_id' => $b->id, 'nama' => $this->nama(), 'jabatan' => $jb, 'jenis' => $jn, 'mulai' => '2024-01-02']);
        }
        $kt = B\KategoriProduk::create(['nama' => 'Sembako']);
        $kr = B\KategoriProduk::create(['nama' => 'Rumah tangga']);
        $sup = B\MitraBumdes::create(['nama' => 'Grosir Demo Jaya', 'jenis' => 'supplier', 'telepon' => $this->telp()]);
        $pel = B\MitraBumdes::create(['nama' => 'Warung Ibu Demo', 'jenis' => 'pelanggan', 'telepon' => $this->telp()]);
        $n = $j < 2 ? 180 : 45;
        $awal = $this->kini->copy()->subDays($n + 2);
        $jr = app(JurnalService::class);
        $jr->posting($toko->id, $awal->toDateString(), 'Penyertaan modal desa', 'modal', [['1101', 45000000, 0], ['3101', 0, 45000000]]);
        $jr->posting($sewa->id, $awal->toDateString(), 'Penyertaan modal desa', 'modal', [['1201', 15000000, 0], ['3101', 0, 15000000]]);
        $as = B\AsetBumdes::create(['unit_usaha_id' => $sewa->id, 'nama' => 'Traktor tangan', 'jenis' => 'peralatan', 'tanggal_perolehan' => $awal->toDateString(), 'nilai_perolehan' => 15000000, 'nilai_residu' => 3000000, 'umur_bulan' => 60, 'kondisi' => 'baik']);
        B\PemeliharaanAset::create(['aset_bumdes_id' => $as->id, 'tanggal' => $this->hari(20), 'uraian' => 'Ganti oli dan servis', 'biaya' => 250000]);
        $jr->posting($sewa->id, $this->hari(20), 'Servis traktor tangan', 'manual', [['5105', 250000, 0], ['1101', 0, 250000]]);
        $prod = [];
        foreach ([['Beras 5 kg', 'karung', 64000, 71000, 1.6, $kt], ['Minyak goreng 1 L', 'botol', 16500, 18500, 2.4, $kt], ['Gula pasir 1 kg', 'kg', 16000, 18000, 2.0, $kt], ['Telur ayam 1 kg', 'kg', 27000, 30000, 1.4, $kt], ['Kopi bubuk desa 200 g', 'bungkus', 18000, 24000, .8, $kt], ['Sabun cuci 800 g', 'bungkus', 17000, 20000, .7, $kr], ['Lampu LED 9 W', 'buah', 14000, 19000, .15, $kr], ['Tikar pandan', 'lembar', 45000, 60000, 0, $kr]] as $i => [$nm, $st, $hb, $hj, $lk, $k]) {
            $prod[] = ['p' => B\Produk::create(['unit_usaha_id' => $toko->id, 'kategori_produk_id' => $k->id, 'barcode' => '899000'.($j).str_pad((string) ($i + 1), 6, '0', STR_PAD_LEFT), 'nama' => $nm, 'satuan' => $st, 'harga_jual' => $hj, 'stok_minimum' => $lk ? 10 : 2, 'tampil_katalog' => true, 'deskripsi' => 'Produk demo toko BUMDes.']), 'beli' => $hb, 'laju' => $lk];
        }
        $prs = app(PersediaanService::class);
        $beli = function (Carbon $tgl, float $hr, string $mt = 'tunai') use ($prs, $prod, $toko, $sup) {
            $it = [];
            foreach ($prod as $x) {
                $q = $x['laju'] ? (int) ceil($x['laju'] * $hr * 1.1) : ($hr > 30 ? 6 : 0);
                $q && $it[] = ['produk_id' => $x['p']->id, 'jumlah' => $q, 'harga' => $x['beli']];
            }
            $prs->beli(['unit_usaha_id' => $toko->id, 'mitra_id' => $sup->id, 'tanggal' => $tgl->toDateString(), 'metode' => $mt, 'item' => $it]);
        };
        $kasir = app(KasirService::class);
        $op = auth()->user();
        for ($h = $n; $h >= 0; $h--) {
            $tgl = $this->kini->copy()->subDays($h);
            Carbon::setTestNow($tgl->copy()->setTime(8, 0));
            if (($n - $h) % 30 === 0) {
                auth()->setUser($op);
                $beli($tgl, min(31, $h + 4) + ($h === $n ? 6 : 0), $h < 31 && $h > 0 ? 'utang' : 'tunai');
            }
            if ($h % 7 === 0 && $h > 0) {
                $jr->posting($sewa->id, $tgl->toDateString(), 'Pendapatan sewa traktor', 'manual', [['1101', 350000, 0], ['4102', 0, 350000]]);
            }
            auth()->setUser($u['kasir']);
            $kasir->buka($toko->id, 200000);
            $akhir = $tgl->isWeekend() ? 1.5 : 1;
            for ($x = 0, $c = (int) round(($j < 2 ? 4 : 2) * $akhir) + mt_rand(0, 1); $x < $c; $x++) {
                Carbon::setTestNow($tgl->copy()->setTime(8 + $x * 2, mt_rand(0, 59)));
                $it = [];
                foreach ($prod as $y) {
                    $pel1 = $y['laju'] / ($j < 2 ? 4.8 : 5);
                    if (mt_rand() / mt_getrandmax() < min(.9, $pel1)) {
                        $it[$y['p']->id] = ['produk_id' => $y['p']->id, 'jumlah' => 1];
                    }
                }
                // Kopi dan gula sengaja sering dibeli bersama agar analisis keranjang punya pola.
                isset($it[$prod[4]['p']->id]) && mt_rand(0, 9) < 8 && $it[$prod[2]['p']->id] = ['produk_id' => $prod[2]['p']->id, 'jumlah' => 1];
                $it = array_filter($it, fn ($z) => B\Produk::whereKey($z['produk_id'])->value('stok') >= 1);
                if ($it) {
                    $kasir->jual(['item' => array_values($it), 'metode' => mt_rand(0, 9) < 8 ? 'tunai' : 'transfer', 'dibayar' => 1000000, 'referensi_bayar' => 'DEMO', 'diskon' => 0]);
                }
            }
            if ($h > 0) {
                $sh = $kasir->shift();
                $s2 = $sh->kas_awal + \Modules\Pos\Models\Penjualan::where(['shift_kasir_id' => $sh->id, 'metode' => 'tunai'])->sum('total');
                $kasir->tutup($sh, $s2 - ($h === 8 ? 5000 : 0));
            }
        }
        $kasir->jual(['item' => [['produk_id' => $prod[0]['p']->id, 'jumlah' => 1]], 'metode' => 'piutang', 'pelanggan_id' => $pel->id]);
        Carbon::setTestNow();
        auth()->setUser($op);
        $prs->pesan($prod[4]['p']->fresh(), ['nama_pemesan' => 'Pembeli Demo', 'telepon' => $this->telp(), 'alamat_kirim' => 'Dusun Dua RT 001', 'jumlah' => 2]);
    }

    private function umkm(Village $v, int $j, array $u): void
    {
        $op = auth()->user();
        foreach ([['Keripik Singkong Renyah', 'kuliner', [['Keripik singkong original', 15000], ['Keripik singkong balado', 16000]]], ['Anyaman Pandan Lestari', 'kerajinan', [['Tas anyaman pandan', 85000]]]] as $i => [$nm, $kt, $pr]) {
            auth()->setUser($i ? $op : $u['umkm']);
            $x = U\Umkm::create(['nama_usaha' => $nm, 'pemilik' => $i ? $this->nama() : $u['umkm']->name, 'kategori' => $kt, 'nib' => 'DEMO'.(1000 + $j * 2 + $i), 'izin_lain' => $i ? null : 'PIRT contoh', 'telepon' => $this->telp(), 'alamat' => 'Dusun '.($i ? 'Dua' : 'Satu'), 'deskripsi' => 'Usaha demo milik warga desa.', 'lat' => $v->lat + .005 - $i * .009, 'lng' => $v->lng + .009 - $i * .002]);
            $x->update(['status' => $i && $j === 0 ? 'diajukan' : 'terverifikasi']);
            foreach ($pr as $k => [$pn, $hg]) {
                $p = U\ProdukUmkm::create(['umkm_id' => $x->id, 'nama' => $pn, 'harga' => $hg, 'satuan' => $i ? 'buah' : 'bungkus', 'stok' => 5000, 'deskripsi' => 'Produk demo.', 'unggulan' => $k === 0]);
                for ($b = 17; $b >= 0; $b--) {
                    $t = $this->kini->copy()->startOfMonth()->subMonths($b)->addDays(min(mt_rand(2, 25), $b ? 25 : $this->kini->day - 1));
                    U\PenjualanUmkm::create(['nomor' => sprintf('UM-%s-%d%d', $t->format('ym'), $p->id, $b), 'produk_umkm_id' => $p->id, 'tanggal' => $t->toDateString(), 'jumlah' => max(1, round(($i ? 6 : 42) * (1 + .02 * (17 - $b) + .2 * sin($t->month / 12 * 2 * M_PI)) * $this->acak(.9, 1.1, 3))), 'saluran' => 'langsung', 'status' => 'selesai']);
                }
                DB::connection('operations')->table('produk_umkm')->where('id', $p->id)->update(['stok' => $i ? 14 : 80]);
            }
        }
        auth()->setUser($op);
    }

    private function kesehatan(Village $v, int $j): void
    {
        $lms = json_decode(file_get_contents(database_path('data/who/lms.json')), true);
        $ps = P\Posyandu::create(['nama' => 'Posyandu Melati '.($j + 1), 'strata' => ['madya', 'purnama', 'mandiri'][$j % 3], 'alamat' => 'Dusun Satu', 'lat' => $v->lat + .007, 'lng' => $v->lng + .002]);
        foreach (range(1, 3) as $_) {
            P\Kader::create(['posyandu_id' => $ps->id, 'nama' => $this->nama(), 'telepon' => $this->telp()]);
        }
        foreach ([8, 38] as $h) {
            P\JadwalPosyandu::create(['posyandu_id' => $ps->id, 'waktu' => $this->kini->copy()->addDays($h)->setTime(8, 30), 'kegiatan' => 'Penimbangan dan imunisasi', 'keterangan' => 'Bawa buku KIA.']);
        }
        $fk = H\FasilitasKesehatan::create(['nama' => 'Puskesmas Pembantu '.$v->name, 'jenis' => 'pustu', 'telepon' => $this->telp(), 'alamat' => 'Dusun Satu', 'lat' => $v->lat + .001, 'lng' => $v->lng - .008]);
        for ($i = 0; $i < 8; $i++) {
            $jk = $i % 2 ? 'P' : 'L';
            $um = 5 + $i * 6;
            $lhr = $this->kini->copy()->subMonths($um)->subDays(4);
            $b = P\Balita::create(['posyandu_id' => $ps->id, 'nama' => 'Anak '.$this->nama(), 'jenis_kelamin' => $jk, 'tanggal_lahir' => $lhr->toDateString(), 'nama_ibu' => 'Ibu '.$this->nama(), 'berat_lahir_kg' => $this->acak(2.7, 3.5, 1), 'panjang_lahir_cm' => $this->acak(47, 51, 1)]);
            // Sebaran z-score buatan: sebagian besar normal, satu anak di bawah -2 SD agar alur tinjauan dapat dicoba.
            $z = $i === 3 ? -2.5 : $this->acak(-1.4, 1.1, 2);
            for ($m = max(0, $um - 5); $m <= $um; $m++) {
                [$lt, $mt, $st] = $lms[$m < 24 ? 'lfa' : 'hfa'][$jk][(string) $m];
                [$lb, $mb, $sb] = $lms['wfa'][$jk][(string) $m];
                P\PemeriksaanBalita::create(['balita_id' => $b->id, 'tanggal' => $lhr->copy()->addMonths($m)->addDays(3)->toDateString(), 'tinggi_cm' => round($mt * (1 + $lt * $st * $z) ** (1 / $lt), 1), 'berat_kg' => round($mb * (1 + $lb * $sb * $z * .8) ** (1 / $lb), 1), 'cara_ukur' => $m < 24 ? 'telentang' : 'berdiri', 'lingkar_kepala_cm' => 40 + min(8, $m / 5), 'lila_cm' => 13.5]);
            }
            P\Imunisasi::create(['balita_id' => $b->id, 'tanggal' => $lhr->copy()->addMonth()->toDateString(), 'jenis_vaksin' => 'BCG', 'dosis_ke' => 1, 'petugas' => 'Bidan desa']);
            if ($i === 3) {
                P\Pmt::create(['balita_id' => $b->id, 'tanggal' => $this->hari(10), 'jenis' => 'Makanan tambahan pangan lokal', 'jumlah' => '14 porsi']);
                H\Intervensi::create(['balita_id' => $b->id, 'tanggal' => $this->hari(9), 'jenis' => 'Konseling gizi keluarga', 'pelaksana' => 'Bidan desa']);
                H\Rujukan::create(['balita_id' => $b->id, 'fasilitas_kesehatan_id' => $fk->id, 'tanggal' => $this->hari(8), 'alasan' => 'Pemeriksaan lanjutan pertumbuhan', 'status' => 'diajukan']);
            }
        }
        foreach (['hamil', 'menyusui'] as $s) {
            $ib = H\Ibu::create(['posyandu_id' => $ps->id, 'nama' => 'Ibu '.$this->nama(), 'tanggal_lahir' => '1998-05-12', 'status' => $s, 'hpht' => $s === 'hamil' ? $this->hari(130) : null, 'perkiraan_lahir' => $s === 'hamil' ? $this->hari(-150) : null]);
            H\PemeriksaanIbu::create(['ibu_id' => $ib->id, 'tanggal' => $this->hari(12), 'berat_kg' => 56.5, 'tekanan_darah' => '110/70', 'lila_cm' => 25, 'tablet_fe' => 30]);
        }
    }

    private function pembangunan(Village $v, int $j): void
    {
        $th = $this->kini->year;
        foreach ([['Rabat beton jalan Dusun Dua', 'jalan', 185, 100, 100, 200, 40], ['Rehabilitasi saluran irigasi', 'irigasi', 140, 62, 71, 90, $j % 3 ? -30 : 12], ['Pembangunan jamban sehat', 'sanitasi', 75, 0, 0, -20, -110]] as $i => [$n, $jn, $jt, $fis, $dana, $ml, $tg]) {
            $p = I\Proyek::create(['nama' => $n, 'tahun_anggaran' => $th, 'jenis' => $jn, 'sumber_dana' => 'Dana Desa', 'anggaran' => $jt * 1e6, 'pelaksana' => 'Tim Pelaksana Kegiatan', 'lokasi' => 'Dusun Dua', 'mulai' => $this->hari($ml), 'target_selesai' => $this->hari($tg), 'status' => $ml > 0 ? 'berjalan' : 'perencanaan', 'manfaat' => 'Dirasakan warga dua dusun.', 'lat' => $v->lat - .008 + $i * .006, 'lng' => $v->lng + .01]);
            if ($fis) {
                foreach ([['sebelum', 0, 0, $ml], ['proses', $fis / 2, $dana / 2, intdiv($ml + max(3, $tg), 2)], [$fis >= 100 ? 'sesudah' : 'proses', $fis, $dana, max(3, $tg)]] as [$th2, $f, $dn, $h]) {
                    I\ProgresProyek::create(['proyek_id' => $p->id, 'tanggal' => $this->hari($h), 'tahap' => $th2, 'progres_fisik' => $f, 'realisasi_dana' => $jt * 1e4 * $dn]);
                }
                I\PengawasanProyek::create(['proyek_id' => $p->id, 'tanggal' => $this->hari(max(3, $tg)), 'pengawas' => 'Badan Permusyawaratan Desa', 'temuan' => 'Pekerjaan sesuai gambar, papan informasi perlu diperbarui.', 'status' => $fis >= 100 ? 'selesai' : 'terbuka']);
            }
        }
    }

    private function pengaduan(Village $v, int $j, array $u): void
    {
        $kat = [];
        foreach (['Infrastruktur' => 14, 'Pelayanan' => 5, 'Kebersihan' => 7] as $n => $h) {
            $kat[] = KategoriPengaduan::create(['nama' => $n, 'target_hari' => $h]);
        }
        $s = app(PengaduanService::class);
        $op = auth()->user();
        $jalur = ['diverifikasi', 'didisposisikan', 'diproses', 'selesai'];
        foreach ([['Lampu jalan padam di Dusun Dua', 0, 4, 30], ['Antrean pelayanan terlalu lama', 1, 2, 12], ['Sampah menumpuk di dekat pasar', 2, 0, 1], ['Jalan berlubang dekat sekolah', 0, 3, 19]] as $i => [$jd, $k, $n, $h]) {
            Carbon::setTestNow($this->kini->copy()->subDays($h));
            $i === 0 && isset($u['warga']) && auth()->setUser($u['warga']);
            [$p] = $s->buat(['kategori_pengaduan_id' => $kat[$k]->id, 'judul' => $jd, 'deskripsi' => $jd.'. Mohon ditindaklanjuti oleh pemerintah desa. (Data demo)', 'lokasi' => 'Dusun Dua', 'lat' => $v->lat + .003 * $i, 'lng' => $v->lng - .002 * $i]);
            auth()->setUser($op);
            foreach (array_slice($jalur, 0, $n) as $x) {
                Carbon::setTestNow(now()->addHours(20));
                $s->ubah($p, $x, ['diverifikasi' => 'Laporan sudah diperiksa petugas.', 'didisposisikan' => 'Diteruskan kepada penanggung jawab.', 'diproses' => 'Pekerjaan dijadwalkan.', 'selesai' => 'Perbaikan sudah selesai.'][$x], true, $x === 'didisposisikan' ? $u['kades']->id : null);
            }
        }
        Carbon::setTestNow();
    }

    private function iot(Village $v, int $j): void
    {
        $g = L\Gudang::where('nama', 'Gudang Utama')->first();
        foreach ([['GDG', 'Sensor Gudang Utama', 'gudang', $g?->id, ['suhu' => [27, 2, 32, '°C'], 'kelembapan' => [66, 6, 75, '%']]], ['TNH', 'Sensor Tanah Sawah', 'kelembapan_tanah', null, ['kelembapan_tanah' => [48, 8, 80, '%']]]] as $i => [$k, $n, $jn, $gd, $par]) {
            $p = T\Perangkat::create(['device_id' => "DEMO-$k-".($j + 1), 'nama' => $n, 'jenis' => $jn, 'gudang_id' => $gd, 'interval_detik' => 1800, 'lat' => $v->lat - .003, 'lng' => $v->lng + .003 * ($i + 1)]);
            $br = [];
            foreach ($par as $pr => [$dsr, $am, $mx, $st]) {
                T\AmbangSensor::create(['perangkat_id' => $p->id, 'parameter' => $pr, 'minimum' => $pr === 'kelembapan_tanah' ? 30 : null, 'maksimum' => $mx, 'satuan' => $st]);
                for ($m = 7 * 48; $m >= 0; $m--) {
                    $w = now()->subMinutes($m * 30);
                    $br[] = ['village_id' => $v->id, 'perangkat_id' => $p->id, 'waktu' => $w, 'parameter' => $pr, 'nilai' => round($dsr + $am * sin(($w->hour - 8) / 24 * 2 * M_PI) + $this->acak(-.6, .6, 2), 2), 'created_at' => now(), 'updated_at' => now()];
                }
            }
            foreach (array_chunk($br, 500) as $c) {
                DB::connection('operations')->table('data_sensor')->insert($c);
            }
            $p->forceFill(['terakhir_terlihat' => now()])->save();
        }
    }
}
