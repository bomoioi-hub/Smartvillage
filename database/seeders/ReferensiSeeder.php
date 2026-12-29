<?php

namespace Database\Seeders;

use App\Models\Modul;
use App\Modules\ModuleManager;
use Illuminate\Database\Seeder;
use Modules\Mbg\Models\AturanPangan;
use Modules\Referensi\Models\Komoditas;

/** Data acuan yang diperlukan semua pemasangan. Baris yang sudah ada tidak ditimpa. */
class ReferensiSeeder extends Seeder
{
    public function run(ModuleManager $mm): void
    {
        app()->instance('audit.senyap', true);
        foreach ($mm->all() as $k => $m) {
            Modul::firstOrCreate(['kunci' => $k], ['nama' => $m['nama'], 'aktif' => true]);
        }
        // Gizi per 100 g bagian dapat dimakan. Yang tidak terbaca pada sumber dikosongkan, bukan ditebak.
        $s = 'TKPI 2017, Kementerian Kesehatan RI, kode ';
        foreach ([
            ['BRS', 'Beras', 'pangan_pokok', 'FIFO', 180, 357, 8.4, 1.7, 77.1, $s.'AR001'], ['GKG', 'Gabah kering giling', 'pangan_pokok', 'FIFO', 365], ['JGG', 'Jagung pipil kering', 'pangan_pokok', 'FIFO', 180, 366, 9.8, 7.3, 69.1, $s.'AR016'],
            ['SGK', 'Singkong', 'pangan_pokok', 'FEFO', 5, 154, 1.0, 0.3, 36.8, $s.'BR016'], ['KDL', 'Kedelai', 'protein_nabati', 'FIFO', 180],
            ['BYM', 'Bayam', 'sayur', 'FEFO', 3, 16, 0.9, 0.4, 2.9, $s.'DR008'], ['WRT', 'Wortel', 'sayur', 'FEFO', 14, 36, 1.0, 0.6, 7.9, $s.'DR166'], ['TMT', 'Tomat', 'sayur', 'FEFO', 7, 24, 1.3, 0.5, 4.7, $s.'DR161'],
            ['CBM', 'Cabai merah', 'bumbu', 'FEFO', 7], ['BWM', 'Bawang merah', 'bumbu', 'FEFO', 60], ['PSG', 'Pisang ambon', 'buah', 'FEFO', 7, 108, 1.0, 0.8, 24.3, $s.'ER074'],
            ['TPE', 'Tempe', 'protein_nabati', 'FEFO', 3, 201, 20.8, 8.8, 13.5, $s.'CP077'], ['THU', 'Tahu', 'protein_nabati', 'FEFO', 3, 80, 10.9, 4.7, 0.8, $s.'CP061'],
            ['TLR', 'Telur ayam', 'protein_hewani', 'FEFO', 21], ['AYM', 'Daging ayam', 'protein_hewani', 'FEFO', 3], ['LLE', 'Ikan lele', 'protein_hewani', 'FEFO', 2], ['SWT', 'Kelapa sawit (TBS)', 'perkebunan', 'FEFO', 2], ['KRT', 'Karet', 'perkebunan', 'FIFO', 365],
        ] as $k) {
            Komoditas::withTrashed()->firstOrCreate(['kode' => $k[0]], ['nama' => $k[1], 'kategori' => $k[2], 'satuan' => 'kg', 'metode_keluar' => $k[3], 'umur_simpan_hari' => $k[4], 'energi_kkal' => $k[5] ?? null, 'protein_g' => $k[6] ?? null, 'lemak_g' => $k[7] ?? null, 'karbohidrat_g' => $k[8] ?? null, 'sumber_data' => $k[9] ?? null]);
        }
        Komoditas::where('kode', 'GKG')->whereNull('rendemen_persen')->first()?->update(['olahan_id' => Komoditas::where('kode', 'BRS')->value('id'), 'rendemen_persen' => 64.02, 'sumber_rendemen' => 'BPS, Konversi Gabah ke Beras (SKGB) 2018, angka nasional']);
        $bgn = 'SE Kepala BGN No. 16/2026: konsumsi maksimal 4 jam sejak matang';
        $who = 'WHO Five Keys to Safer Food: suhu bahaya 5-60 °C, maksimal 2 jam di suhu ruang';
        foreach ([
            ['Makanan matang panas', 'matang_panas', 60, null, 240, 120, "$bgn; $who"],
            ['Makanan matang dingin', 'matang_dingin', null, 5, 240, 120, "$bgn; $who"],
            ['Makanan kering', 'kering', null, null, 240, 240, $bgn.'; untuk produk kemasan ikuti tanggal kedaluwarsa pada label'],
            ['Buah dan pangan segar potong', 'segar', null, 5, 240, 120, "$bgn; $who"],
        ] as $a) {
            AturanPangan::withTrashed()->firstOrCreate(['jenis_pangan' => $a[1]], ['nama' => $a[0], 'suhu_min' => $a[2], 'suhu_maks' => $a[3], 'batas_menit' => $a[4], 'batas_menit_tanpa_suhu' => $a[5], 'dasar' => mb_substr($a[6], 0, 190)]);
        }
        app()->forgetInstance('audit.senyap');
    }
}
