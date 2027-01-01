<?php

namespace Tests\Integrasi;

use Modules\Hukum\Models\NaskahHukum;
use Modules\Hukum\Models\Regulasi;
use Modules\Hukum\Services\PeriksaNaskah;
use Modules\Hukum\Services\TanyaRegulasi;
use Modules\Hukum\Services\TeksRegulasi;
use Tests\TestCase;

/**
 * Mengukur pendeteksi pada pasangan norma rekaan. Kelas: konflik, tumpang, aman.
 * Angkanya menggambarkan contoh ini saja dan tidak menunjukkan ketepatan pada peraturan nyata.
 */
class EvaluasiHukumTest extends TestCase
{
    private const PASANGAN = [
        // [pembanding, rancangan, kelas]
        ['Pemilik warung wajib menutup tempat sampah setiap malam.', 'Pemilik warung dilarang menutup tempat sampah setiap malam.', 'konflik'],
        ['Peminjam mesin perontok wajib mengembalikan mesin paling lambat 3 (tiga) hari.', 'Peminjam mesin perontok wajib mengembalikan mesin paling lambat 10 (sepuluh) hari.', 'konflik'],
        ['Anggota kelompok ronda dibebaskan dari iuran keamanan lingkungan.', 'Anggota kelompok ronda wajib membayar iuran keamanan lingkungan.', 'konflik'],
        ['Setiap orang dilarang menebang pohon pelindung di tepi jalan utama.', 'Setiap orang dapat menebang pohon pelindung di tepi jalan utama setelah memberi tahu ketua dusun.', 'konflik'],
        ['Jumlah pengurus lembaga adat paling banyak 7 (tujuh) orang.', 'Jumlah pengurus lembaga adat paling banyak 15 (lima belas) orang.', 'konflik'],
        ['Pembagian hasil sewa kolam ikan untuk pengelola sebesar 30 persen.', 'Pembagian hasil sewa kolam ikan untuk pengelola sebesar 55 persen.', 'konflik'],
        ['Penyewa balai pertemuan wajib memberi uang jaminan kebersihan.', 'Mereka yang memakai gedung serbaguna tidak perlu menyerahkan deposit apa pun.', 'konflik'],
        ['Kandang unggas berjarak paling sedikit 25 meter dari sumber air.', 'Kandang unggas berjarak paling sedikit 5 meter dari sumber air.', 'konflik'],
        ['Setiap rumah wajib menyediakan tempat cuci tangan di halaman depan.', 'Setiap rumah wajib menyediakan tempat cuci tangan di halaman depan.', 'tumpang'],
        ['Kepala dusun mencatat tamu yang menginap lebih dari satu malam.', 'Kepala dusun mencatat tamu yang menginap lebih dari satu malam di wilayahnya.', 'tumpang'],
        ['Panitia melaporkan penggunaan dana kegiatan kepada musyawarah desa.', 'Panitia kegiatan melaporkan penggunaan dana kegiatan kepada musyawarah desa.', 'tumpang'],
        ['Pengunjung pasar memarkir kendaraan pada tempat yang disediakan pengelola.', 'Pengunjung pasar memarkir kendaraan pada tempat yang disediakan pengelola pasar.', 'tumpang'],
        ['Pemilik sapi wajib memasang penanda telinga.', 'Petani jagung dapat mengikuti pelatihan pemupukan berimbang.', 'aman'],
        ['Perpustakaan dibuka setiap hari kerja pukul delapan.', 'Jadwal pengambilan air irigasi disusun oleh kelompok pemakai air.', 'aman'],
        ['Pembuatan batik menggunakan pewarna alami yang aman.', 'Kader posyandu mencatat berat badan balita setiap bulan.', 'aman'],
        ['Perahu wisata wajib membawa pelampung sesuai jumlah penumpang.', 'Perahu nelayan mendaftarkan nama pemiliknya kepada kelompok nelayan.', 'aman'],
        ['Warga menerima bibit mangrove untuk ditanam di pesisir.', 'Warga menerima kartu antrean untuk pemeriksaan gigi gratis.', 'aman'],
        ['Koperasi menyusun neraca pada akhir tahun buku.', 'Koperasi memilih pengawas melalui rapat anggota.', 'aman'],
        ['Lapangan sepak bola dipakai bergiliran antardusun.', 'Lampu jalan dipadamkan setelah matahari terbit.', 'aman'],
        ['Setiap orang dilarang membakar jerami di dekat permukiman.', 'Setiap orang dilarang memasang jerat listrik di kebun.', 'aman'],
    ];

    public function test_ketepatan_pendeteksi_pada_pasangan_rekaan(): void
    {
        $pasal = fn (int $k) => implode("\n", array_map(fn ($i, $x) => 'Pasal '.($i + 1)."\n".$x[$k], array_keys(self::PASANGAN), self::PASANGAN));
        $r = Regulasi::create(['nama_singkat' => 'Rekaan Evaluasi', 'jenis' => 'perda_kabupaten', 'nomor' => '1', 'tahun' => 2020, 'tentang' => 'Evaluasi', 'status' => 'berlaku', 'sumber_url' => '-']);
        app(TeksRegulasi::class)->muat($r, $pasal(0));
        $t = $this->di('a', function () use ($pasal) {
            $n = NaskahHukum::create(['judul' => 'Evaluasi', 'jenis' => 'peraturan_desa', 'teks' => $pasal(1)]);
            app(PeriksaNaskah::class)->periksa($n);

            return $n->daftarTemuanHukum()->with('ketentuan')->whereNotNull('ketentuan_id')->get();
        });
        $h = ['konflik' => [0, 0, 0], 'tumpang' => [0, 0, 0]];
        foreach (self::PASANGAN as $i => [, , $kelas]) {
            $x = $t->where('bagian', 'Pasal '.($i + 1));
            foreach (['konflik' => fn ($y) => str_starts_with($y->kategori, 'potensi_konflik'), 'tumpang' => fn ($y) => $y->kategori === 'tumpang_tindih'] as $k => $f) {
                $kena = $x->contains($f);
                $kena && $kelas === $k && $h[$k][0]++;
                $kena && $kelas !== $k && $h[$k][1]++;
                ! $kena && $kelas === $k && $h[$k][2]++;
            }
        }
        $tanya = [['penanda telinga sapi', '13'], ['jarak kandang unggas dari sumber air', '8'], ['batas pengembalian mesin perontok', '2'], ['pelampung perahu wisata', '16'], ['membakar jerami', '20'], ['uang jaminan kebersihan balai', '7']];
        $tepat = count(array_filter($tanya, fn ($q) => (app(TanyaRegulasi::class)->cari($q[0], 1)[0]['pasal'] ?? null) === $q[1]));
        $o = ['pasangan' => count(self::PASANGAN), 'pencarian_teratas_benar' => "$tepat/".count($tanya)];
        foreach ($h as $k => [$tp, $fp, $fn]) {
            $o[$k] = compact('tp', 'fp', 'fn') + ['presisi' => $tp + $fp ? round($tp / ($tp + $fp), 2) : null, 'perolehan' => round($tp / ($tp + $fn), 2)];
        }
        fwrite(STDERR, "\nEVALUASI HUKUM ".json_encode($o)."\n");
        $this->assertGreaterThanOrEqual(0.8, $o['konflik']['presisi']);
        $this->assertGreaterThanOrEqual(0.7, $o['konflik']['perolehan']);
    }
}
