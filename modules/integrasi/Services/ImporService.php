<?php

namespace Modules\Integrasi\Services;

use App\Models\Village;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Indeks\Models\VillageIndexAssessments;
use Modules\Indeks\Models\VillageIndexHistory;
use Modules\Indeks\Models\VillageIndexVersions;
use Modules\Indeks\Services\IndeksService;
use Modules\Integrasi\Models\ApiDataConflicts;
use Modules\Integrasi\Models\ApiImportBatches;
use Modules\Integrasi\Models\ApiImportRows;
use Modules\Sdgs\Models\SdgsAssessments;
use Modules\Sdgs\Models\SdgsIndicatorVersions;
use Modules\Sdgs\Models\SdgsVerifications;
use Modules\Sdgs\Services\SdgsService;

/** Impor skor resmi (IDM, Indeks Desa, SDGs): dipratinjau, disetujui, baru diterapkan. Data lokal tidak ditimpa tanpa keputusan. */
class ImporService
{
    public const DATASET = ['indeks_desa' => 'Indeks Desa', 'idm' => 'Indeks Desa Membangun', 'sdgs' => 'SDGs Desa'];
    private const ALIAS = ['kode' => ['kode_desa', 'kode_kemendagri', 'kode_wilayah', 'kode'], 'tahun' => ['tahun', 'periode'], 'nilai' => ['nilai', 'skor', 'skor_idm', 'nilai_idm', 'indeks', 'indeks_desa'], 'status' => ['status', 'status_desa']];

    public function __construct(private Tenancy $t, private IndeksService $indeks, private SdgsService $sdgs) {}

    /** @param iterable<int,array<string,mixed>> $baris */
    public function tahap(string $dataset, iterable $baris, string $nama, string $sumber, ?int $tahun, string $asal = 'berkas', ?string $checksum = null, ?int $log = null): ApiImportBatches
    {
        isset(self::DATASET[$dataset]) || throw ValidationException::withMessages(['dataset' => 'Dataset ini tidak dapat diimpor.']);
        if ($checksum && ApiImportBatches::where(['dataset' => $dataset, 'checksum' => $checksum])->where('status', '<>', 'ditolak')->exists()) {
            throw ValidationException::withMessages(['berkas' => 'Berkas yang sama sudah pernah diimpor.']);
        }

        return DB::connection('operations')->transaction(function () use ($dataset, $baris, $nama, $sumber, $tahun, $asal, $checksum, $log) {
            $b = ApiImportBatches::create(['nama' => mb_substr($nama, 0, 190), 'dataset' => $dataset, 'asal' => $asal, 'log_id' => $log, 'sumber' => $sumber, 'tahun' => $tahun, 'checksum' => $checksum, 'status' => 'pratinjau']);
            $desa = Village::join('regions', 'regions.id', '=', 'villages.region_id')->pluck('villages.id', 'regions.code')->all();
            $lama = $this->lama($dataset);
            [$sudah, $hit, $isi, $n] = [[], [], [], 0];
            foreach ($baris as $no => $r) {
                $x = $this->periksa($dataset, $r, $tahun, $desa, $lama, $sudah);
                $hit[$x['tindakan']] = ($hit[$x['tindakan']] ?? 0) + 1;
                $isi[] = ['batch_id' => $b->id, 'nomor' => $no, 'data' => json_encode($x['data']), 'created_at' => now(), 'updated_at' => now()] + $x;
                $n++;
                if (count($isi) === 500) {
                    DB::connection('operations')->table('api_import_rows')->insert($isi);
                    $isi = [];
                }
            }
            $isi && DB::connection('operations')->table('api_import_rows')->insert($isi);
            $n || throw ValidationException::withMessages(['berkas' => 'Tidak ada baris data yang terbaca.']);
            $b->update(['jumlah' => $n, 'ringkasan' => $hit]);

            return $b;
        });
    }

    private function versi(string $dataset, int $tahun)
    {
        $m = $dataset === 'sdgs' ? SdgsIndicatorVersions::query() : VillageIndexVersions::whereHas('type', fn ($q) => $q->where('kode', $dataset === 'idm' ? 'IDM' : 'INDEKS_DESA'));

        return $m->where('tahun_mulai', '<=', $tahun)->where(fn ($q) => $q->whereNull('tahun_akhir')->orWhere('tahun_akhir', '>=', $tahun))->orderByDesc('tahun_mulai')->first();
    }

    /** @return array<string,object> penilaian resmi yang sudah ada, kunci "desa|versi|tahun" */
    private function lama(string $dataset): array
    {
        [$tb, $v, $n] = $dataset === 'sdgs' ? ['sdgs_assessments', 'versi_id', 'skor'] : ['village_index_assessments', 'version_id', 'nilai'];

        return DB::connection('operations')->table($tb)->where('jenis', 'resmi')->whereNull('deleted_at')->get(['id', 'village_id', "$v as versi", 'tahun', "$n as nilai"])->keyBy(fn ($r) => "$r->village_id|$r->versi|$r->tahun")->all();
    }

    private array $cache = [];

    private function periksa(string $dataset, array $r, ?int $tahun, array $desa, array $lama, array &$sudah): array
    {
        $a = fn ($k) => collect(self::ALIAS[$k])->map(fn ($n) => $r[$n] ?? null)->first(fn ($v) => $v !== null && $v !== '');
        $kode = preg_replace('/\s+/', '', (string) $a('kode'));
        if (preg_match('/^\d{10}$/', $kode)) {
            $kode = substr($kode, 0, 2).'.'.substr($kode, 2, 2).'.'.substr($kode, 4, 2).'.'.substr($kode, 6);
        }
        $th = (int) ($a('tahun') ?: $tahun);
        $mentah = trim((string) $a('nilai'));
        $angka = is_numeric($mentah) ? (float) $mentah : (preg_match('/^\d+,\d+$/', $mentah) ? (float) str_replace(',', '.', $mentah) : null);
        $st = str_replace([' ', '-'], '_', mb_strtolower(trim((string) $a('status'))));
        $data = array_filter(['tahun' => $th, 'nilai' => $angka, 'status' => $st ?: null], fn ($v) => $v !== null);
        $hasil = fn ($t, $p = null, $d = null) => ['kode_wilayah' => mb_substr($kode, 0, 20) ?: null, 'desa_id' => $d, 'data' => $data, 'tindakan' => $t, 'pesan' => $p];
        if (! preg_match('/^\d\d\.\d\d\.\d\d\.\d{4}$/', $kode)) {
            return $hasil('tidak_valid', 'Kode Kemendagri desa tidak sesuai format.');
        }
        if (! ($d = $desa[$kode] ?? null)) {
            return $hasil('tidak_valid', 'Desa belum terdaftar pada aplikasi.');
        }
        if ($th < 2016 || $th > now()->year) {
            return $hasil('tidak_valid', 'Tahun tidak valid.', $d);
        }
        $v = $this->cache["$dataset|$th"] ??= $this->versi($dataset, $th) ?? false;
        if (! $v) {
            return $hasil('tidak_valid', "Tidak ada metodologi yang berlaku untuk tahun $th.", $d);
        }
        $maks = $dataset === 'sdgs' ? 100 : (float) $v->skala_maks;
        if ($angka === null || $angka < 0 || $angka > $maks) {
            return $hasil('tidak_valid', 'Nilai harus angka antara 0 dan '.$maks.'.', $d);
        }
        if ($dataset !== 'sdgs' && $st && $st !== ($h = IndeksService::statusDari($angka, $v->ambang))) {
            return $hasil('tidak_valid', 'Status pada sumber tidak sesuai ambang regulasi untuk nilai tersebut ('.str_replace('_', ' ', $h).').', $d);
        }
        $k = "$d|$v->id|$th";
        if (isset($sudah[$k])) {
            return $hasil('tidak_valid', 'Baris ganda untuk desa dan tahun yang sama.', $d);
        }
        $sudah[$k] = true;
        $l = $lama[$k] ?? null;

        return match (true) {
            ! $l => $hasil('baru', null, $d),
            abs((float) $l->nilai - $angka) < 0.00005 => $hasil('tetap', null, $d),
            default => $hasil('konflik', 'Nilai lokal '.(float) $l->nilai.' berbeda dari sumber.', $d),
        };
    }

    /** @return array<string,int> */
    public function terapkan(ApiImportBatches $b, string $oleh): array
    {
        return DB::connection('operations')->transaction(function () use ($b, $oleh) {
            $b = ApiImportBatches::lockForUpdate()->findOrFail($b->id);
            $b->status === 'pratinjau' || throw ValidationException::withMessages(['status' => 'Impor ini sudah diputuskan.']);
            $n = ['baru' => 0, 'konflik' => 0];
            $lama = $this->lama($b->dataset);
            foreach (ApiImportRows::where('batch_id', $b->id)->whereIn('tindakan', ['baru', 'konflik'])->orderBy('id')->cursor() as $r) {
                $v = $this->versi($b->dataset, $r->data['tahun']);
                $l = $lama["$r->desa_id|$v->id|{$r->data['tahun']}"] ?? null;
                if ($l && abs((float) $l->nilai - $r->data['nilai']) >= 0.00005) {
                    ApiDataConflicts::create(['batch_id' => $b->id, 'dataset' => $b->dataset, 'kode_wilayah' => $r->kode_wilayah, 'desa_id' => $r->desa_id, 'data_lokal' => ['id' => $l->id, 'nilai' => (float) $l->nilai, 'tahun' => $r->data['tahun']], 'data_sumber' => $r->data, 'status' => 'terbuka']);
                    $n['konflik']++;
                } elseif (! $l) {
                    $this->t->runAs($r->desa_id, fn () => $this->buat($b, $v, $r->data, $oleh));
                    $n['baru']++;
                }
            }
            $b->update(['status' => 'diterapkan', 'diputuskan_oleh' => $oleh, 'diputuskan_pada' => now()]);
            app(AuditService::class)->catat('terapkan_impor', 'integrasi.api_import_batches', $b->id, $n);

            return $n;
        });
    }

    private function buat(ApiImportBatches $b, $v, array $d, string $oleh): void
    {
        $ket = 'Diterapkan dari impor '.$b->nama.' oleh '.$oleh;
        if ($b->dataset === 'sdgs') {
            $a = $this->sdgs->buat($v, $d['tahun'], 'resmi', $b->sumber, $d['nilai']);
            $a->update(['status' => 'terverifikasi']);
            SdgsVerifications::create(['assessment_id' => $a->id, 'waktu' => now(), 'keputusan' => 'terverifikasi', 'oleh' => $oleh, 'catatan' => mb_substr($ket, 0, 190)]);

            return;
        }
        $a = $this->indeks->buat($v, $d['tahun'], 'resmi', $b->sumber, $d['nilai'], $ket);
        $a->update(['status' => 'terverifikasi', 'kunci_impor' => 'impor:'.$b->id]);
        VillageIndexHistory::create(['assessment_id' => $a->id, 'waktu' => now(), 'keputusan' => 'terverifikasi', 'nilai' => $a->nilai, 'status_desa' => $a->status_desa, 'oleh' => $oleh, 'catatan' => mb_substr($ket, 0, 190)]);
    }

    public function selesaikan(ApiDataConflicts $k, string $pilih, string $oleh): void
    {
        DB::connection('operations')->transaction(function () use ($k, $pilih, $oleh) {
            $k = ApiDataConflicts::lockForUpdate()->findOrFail($k->id);
            $k->status === 'terbuka' || throw ValidationException::withMessages(['status' => 'Konflik ini sudah diselesaikan.']);
            if ($pilih === 'pakai_sumber') {
                $this->t->runAs($k->desa_id, function () use ($k, $oleh) {
                    [$n, $lama, $sumber] = [$k->data_sumber['nilai'], $k->data_lokal['nilai'], ApiImportBatches::find($k->batch_id)->sumber];
                    $ket = mb_substr("Nilai lama $lama diganti dari sumber resmi", 0, 190);
                    if ($k->dataset === 'sdgs') {
                        $a = SdgsAssessments::findOrFail($k->data_lokal['id']);
                        $a->update(['skor' => $n, 'sumber' => $sumber, 'status' => 'terverifikasi']);
                        SdgsVerifications::create(['assessment_id' => $a->id, 'waktu' => now(), 'keputusan' => 'terverifikasi', 'oleh' => $oleh, 'catatan' => $ket]);
                    } else {
                        $a = VillageIndexAssessments::findOrFail($k->data_lokal['id']);
                        $a->update(['nilai' => $n, 'status_desa' => IndeksService::statusDari($n, $a->salinan_metode['ambang']), 'sumber' => $sumber, 'status' => 'terverifikasi', 'dihitung_pada' => now()]);
                        VillageIndexHistory::create(['assessment_id' => $a->id, 'waktu' => now(), 'keputusan' => 'nilai_diganti', 'nilai' => $n, 'status_desa' => $a->status_desa, 'oleh' => $oleh, 'catatan' => $ket]);
                    }
                });
            }
            $k->update(['status' => $pilih, 'diselesaikan_oleh' => $oleh]);
        });
    }
}
