<?php

namespace Database\Seeders;

use App\Models\Initiator;
use Illuminate\Database\Seeder;
use Modules\Indeks\Models\VillageIndexDimensions;
use Modules\Indeks\Models\VillageIndexIndicators;
use Modules\Indeks\Models\VillageIndexTypes;
use Modules\Indeks\Models\VillageIndexVersions;
use Modules\Integrasi\Models\ApiDataMappings;
use Modules\Integrasi\Models\ApiEndpoints;
use Modules\Integrasi\Models\ApiProviders;
use Modules\Integrasi\Models\ApiSyncJobs;
use Modules\Integrasi\Models\DataSourceReferences;
use Modules\Sdgs\Models\SdgsGoals;
use Modules\Sdgs\Models\SdgsIndicators;
use Modules\Sdgs\Models\SdgsIndicatorVersions;

/** Metodologi, katalog sumber data, dan profil inisiator. Baris yang sudah ada tidak ditimpa. */
class MetodologiSeeder extends Seeder
{
    private const PEMETAAN = ['Tingkat kemiskinan Desa' => 'keluarga.miskin', 'Keluarga miskin penerima bantuan sosial' => 'keluarga.miskin_bansos', 'Prevalensi kurang gizi, kurus, stunting, dan anemia' => 'balita.gizi', 'Warga peserta BPJS Kesehatan' => 'penduduk.bpjs_kesehatan', 'Keluarga dengan air minum dan sanitasi layak' => 'keluarga.air_sanitasi', 'Tingkat pengangguran terbuka' => 'penduduk.pengangguran', 'Tingkat kemiskinan' => 'keluarga.miskin'];

    public function run(): void
    {
        app()->instance('audit.senyap', true);
        $this->sdgs();
        $this->indeks();
        $this->katalog();
        foreach ([['Dr.', 'Fauzan Nur Ahmadi', 'S.Kom., M.Cs.'], ['Prof. Dr.', 'Syahril Efendi', 'S.Si., M.I.T.'], ['Prof. Dr.', 'Tamrin', 'M.Sc.']] as $i => [$d, $n, $b]) {
            Initiator::firstOrCreate(['nama' => $n], ['urutan' => $i + 1, 'gelar_depan' => $d, 'gelar_belakang' => $b, 'institusi' => 'Universitas Sumatera Utara', 'aktif' => true]);
        }
        app()->forgetInstance('audit.senyap');
    }

    private function sdgs(): void
    {
        $d = require database_path('data/referensi/sdgs.php');
        foreach ($d['versi'] as $kode => $v) {
            if (SdgsIndicatorVersions::withTrashed()->where('kode', $kode)->exists()) {
                continue;
            }
            $m = SdgsIndicatorVersions::create(['kode' => $kode, 'terkunci' => false, 'metode' => 'Metode internal Smart Village AI. Indikator naik: nilai dibagi target. Indikator turun: jarak nilai terhadap batas terburuk. Indikator ada/tidak: 100 atau 0. Skor tujuan adalah rata-rata tertimbang indikator yang terisi, dan skor desa adalah rata-rata tertimbang tujuan. Bukan skor resmi pemerintah.'] + array_diff_key($v, ['tujuan' => 1, 'pilar' => 1]));
            $no = 0;
            foreach ($v['tujuan'] as $k => $nama) {
                $g = SdgsGoals::create(['versi_id' => $m->id, 'nomor' => ++$no, 'kode' => $k, 'nama' => $nama, 'pilar' => $v['pilar'][$k] ?? null, 'ikon' => $d['ikon'][$k], 'bobot' => 1]);
                foreach ($kode === 'SDGS-2020' ? ($d['indikator'][$k] ?? []) : [] as $i => [$n, $s, $a, $t]) {
                    // Persentase memiliki batas alami 100; satuan lain dibiarkan kosong sampai administrator menetapkannya.
                    SdgsIndicators::create(['goal_id' => $g->id, 'kode' => $no.'.'.($i + 1), 'nama' => $n, 'satuan' => $s, 'arah' => $a, 'target' => $t, 'batas_terburuk' => $a === 'turun' && $s === '%' ? 100 : null, 'bobot' => 1, 'sumber_target' => 'Transkripsi sekunder, lihat catatan versi instrumen', 'pemetaan' => self::PEMETAAN[$n] ?? null, 'aktif' => true]);
                }
            }
        }
    }

    private function indeks(): void
    {
        $t = fn ($k, $n, $x) => VillageIndexTypes::withTrashed()->firstOrCreate(['kode' => $k], ['nama' => $n, 'keterangan' => $x])->id;
        $idm = $t('IDM', 'Indeks Desa Membangun', 'Dipakai sampai tahun 2024. Disimpan sebagai data historis.');
        $id = $t('INDEKS_DESA', 'Indeks Desa', 'Menggantikan Indeks Desa Membangun berdasarkan Permendesa PDTT Nomor 9 Tahun 2024.');
        $v = VillageIndexVersions::withTrashed()->firstOrCreate(['kode' => 'IDM-2016'], ['type_id' => $idm, 'nama' => 'IDM 2016', 'regulasi' => 'Permendesa PDTT Nomor 2 Tahun 2016 (dicabut oleh Permendesa PDTT Nomor 9 Tahun 2024)', 'sumber_url' => 'https://peraturan.bpk.go.id/Download/142786/Permendesa%20Nomor%202%20Tahun%202016.pdf', 'tahun_mulai' => 2016, 'tahun_akhir' => 2024, 'rumus' => 'IDM = 1/3 (IKS + IKE + IKL)', 'skala_maks' => 1,
            'ambang' => ['faktor' => 10000, 'op' => '>', 'batas' => ['mandiri' => 8155, 'maju' => 7072, 'berkembang' => 5989, 'tertinggal' => 4907]]]);
        if ($v->wasRecentlyCreated) {
            foreach (['IKS' => 'Indeks Ketahanan Sosial', 'IKE' => 'Indeks Ketahanan Ekonomi', 'IKL' => 'Indeks Ketahanan Lingkungan'] as $k => $n) {
                VillageIndexDimensions::create(['version_id' => $v->id, 'urutan' => array_search($k, ['IKS', 'IKE', 'IKL'], true) + 1, 'kode' => $k, 'nama' => $n, 'skor_maks' => 1, 'bobot' => 33.3333]);
            }
        }
        $v = VillageIndexVersions::withTrashed()->firstOrCreate(['kode' => 'ID-2024'], ['type_id' => $id, 'nama' => 'Indeks Desa 2024', 'regulasi' => 'Permendesa PDTT Nomor 9 Tahun 2024', 'sumber_url' => 'https://peraturan.bpk.go.id/Details/307189/permendesa-pdtt-no-9-tahun-2024', 'tahun_mulai' => 2024, 'tahun_akhir' => null, 'rumus' => 'Indeks Desa = total skor 127 pertanyaan / 635 × 100', 'skala_maks' => 100,
            'ambang' => ['faktor' => 100, 'op' => '>=', 'batas' => ['mandiri' => 7963, 'maju' => 6935, 'berkembang' => 5739, 'tertinggal' => 4949]]]);
        if ($v->wasRecentlyCreated) {
            $d = require database_path('data/referensi/indeks_desa.php');
            $dim = [];
            foreach ($d['dimensi'] as $i => [$n, $maks, $b]) {
                $dim[$i + 1] = VillageIndexDimensions::create(['version_id' => $v->id, 'urutan' => $i + 1, 'kode' => 'D'.($i + 1), 'nama' => $n, 'skor_maks' => $maks, 'bobot' => $b])->id;
            }
            foreach ($d['butir'] as $i => [$k, $sub, $ind, $tanya, $opsi]) {
                VillageIndexIndicators::create(['dimension_id' => $dim[$k], 'urutan' => $i + 1, 'subdimensi' => $sub, 'indikator' => $ind, 'pertanyaan' => $tanya, 'opsi' => $opsi, 'skor_maks' => 5]);
            }
        }
    }

    private function katalog(): void
    {
        $d = require database_path('data/referensi/katalog_api.php');
        foreach ($d['rujukan'] as $r) {
            DataSourceReferences::withTrashed()->firstOrCreate(['nama' => $r['nama']], $r);
        }
        foreach ($d['penyedia'] as $p) {
            $m = ApiProviders::withTrashed()->firstOrCreate(['kode' => $p['kode']], array_diff_key($p, ['endpoint' => 1]));
            foreach ($m->wasRecentlyCreated ? $p['endpoint'] ?? [] : [] as $e) {
                $x = ApiEndpoints::create(['provider_id' => $m->id] + array_diff_key($e, ['peta' => 1, 'jadwal' => 1]));
                foreach ($e['peta'] ?? [] as [$a, $b, $c]) {
                    ApiDataMappings::create(['endpoint_id' => $x->id, 'kolom_sumber' => $a, 'kolom_lokal' => $b, 'transformasi' => $c]);
                }
                ApiSyncJobs::create(['endpoint_id' => $x->id, 'nama' => $e['nama'], 'jadwal' => $e['jadwal'] ?? 'manual', 'mode' => 'incremental', 'perlu_persetujuan' => $e['dataset'] !== 'cuaca', 'aktif' => false]);
            }
        }
    }
}
