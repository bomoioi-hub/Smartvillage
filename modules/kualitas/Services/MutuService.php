<?php

namespace Modules\Kualitas\Services;

use App\Models\Pengaturan;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Modules\Kependudukan\Models\DokumenPenduduk;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Models\DugaanDuplikat;

/** Community Data Quality Management System: skor enam dimensi dari individu sampai desa, dan rekap wilayah di atasnya. */
class MutuService
{
    public const BOBOT = ['completeness' => 25, 'accuracy' => 20, 'consistency' => 20, 'uniqueness' => 15, 'validity' => 10, 'timeliness' => 10];
    public const LABEL = ['completeness' => 'Kelengkapan', 'accuracy' => 'Akurasi', 'consistency' => 'Konsistensi', 'uniqueness' => 'Keunikan', 'validity' => 'Validitas', 'timeliness' => 'Kemutakhiran'];
    public const KELAS = ['sangat_baik' => 90, 'baik' => 80, 'cukup' => 70, 'kurang' => 60, 'kritis' => 0];
    /** Di bawah bobot terukur ini, kelas tidak diberikan. */
    public const MIN_TERUKUR = 60;

    public function __construct(private Tenancy $t, private ValidasiService $v, private DuplikatService $d) {}

    public static function bobot(): array
    {
        $b = json_decode((string) Pengaturan::where('kunci', 'bobot_mutu')->value('nilai'), true);

        return is_array($b) && array_keys($b) === array_keys(self::BOBOT) && array_sum($b) == 100 ? $b : self::BOBOT;
    }

    public static function kelas(?float $skor, float $terukur): string
    {
        if ($skor === null || $terukur < self::MIN_TERUKUR) {
            return 'belum_terverifikasi';
        }
        foreach (self::KELAS as $k => $min) {
            if ($skor >= $min) {
                return $k;
            }
        }

        return 'kritis';
    }

    /**
     * Skor = Σ(skor dimensi × bobot) / Σ bobot yang terukur. Dimensi null tidak dianggap nol maupun sempurna;
     * porsi yang belum terukur dilaporkan sebagai bobot terukur di bawah 100%.
     *
     * @param  array<string,?float>  $dim
     * @param  array<string,float>  $porsi  bagian data yang terukur per dimensi (0 sampai 1)
     */
    public static function gabung(array $dim, array $bobot, array $porsi = []): array
    {
        $s = $w = $terukur = 0;
        foreach ($bobot as $k => $b) {
            if (($dim[$k] ?? null) !== null) {
                $s += $dim[$k] * $b;
                $w += $b;
                $terukur += $b * ($porsi[$k] ?? 1);
            }
        }
        $skor = $w > 0 ? round($s / $w, 2) : null;
        $terukur = round($terukur, 2);

        return ['skor' => $skor, 'bobot_terukur' => $terukur, 'kelas' => self::kelas($skor, $terukur)];
    }

    public function hitung(int $desa): array
    {
        return $this->t->runAs($desa, function () use ($desa) {
            $pindai = $this->d->pindai($desa);
            $bobot = self::bobot();
            $kini = now();
            $periode = $kini->format('Y-m');
            $k = [
                'wilayah_sah' => ValidasiService::wilayahSah($desa), 'nik_luar' => $this->d->nikLuar($desa),
                'kepala' => Penduduk::where('hubungan_keluarga', 'kepala_keluarga')->whereIn('status_penduduk', ValidasiService::AKTIF)->whereNotNull('keluarga_id')->get(['id', 'keluarga_id', 'tanggal_lahir'])->mapWithKeys(fn ($p) => [$p->keluarga_id => ['lahir' => $p->tanggal_lahir]])->all(),
                'dokumen' => DokumenPenduduk::whereNotNull('berkas')->get(['penduduk_id', 'jenis'])->groupBy('penduduk_id')->map(fn ($g) => $g->pluck('jenis')->all())->all(), 'mirip' => [],
            ];
            foreach (DugaanDuplikat::whereIn('kategori', ['identik', 'tinggi', 'sedang'])->whereNotIn('status', ['bukan_duplikat'])->get(['penduduk_a_id', 'penduduk_b_id', 'skor']) as $x) {
                foreach ([$x->penduduk_a_id, $x->penduduk_b_id] as $i) {
                    $k['mirip'][$i] = max($k['mirip'][$i] ?? 0, (float) $x->skor);
                }
            }
            $dasar = ['village_id' => $desa, 'created_at' => $kini, 'updated_at' => $kini];
            $baris = $temuan = $grup = [];
            Penduduk::with('keluarga')->orderBy('id')->chunk(500, function ($c) use (&$baris, &$temuan, &$grup, $k, $bobot, $dasar, $periode, $kini) {
                foreach ($c as $p) {
                    $h = $this->v->periksa($p, $k);
                    foreach ($h['temuan'] as $t) {
                        $temuan[] = $t + ['penduduk_id' => $p->id, 'keluarga_id' => $p->keluarga_id] + $dasar;
                    }
                    if (! in_array($p->status_penduduk, ValidasiService::AKTIF, true)) {
                        continue;
                    }
                    $baris[] = ['cakupan' => 'individu', 'kunci' => (string) $p->id, 'penduduk_id' => $p->id, 'jumlah_data' => 1] + $this->bulat($h['skor']) + self::gabung($h['skor'], $bobot) + ['periode' => $periode, 'dihitung_pada' => $kini] + $dasar;
                    $d = trim((string) $p->dusun);
                    $w = $p->rw !== null && $p->rw !== '' ? 'RW '.str_pad($p->rw, 3, '0', STR_PAD_LEFT) : '';
                    $r = $p->rt !== null && $p->rt !== '' ? 'RT '.str_pad($p->rt, 3, '0', STR_PAD_LEFT) : '';
                    foreach (['keluarga' => $p->keluarga_id ? (string) $p->keluarga_id : null, 'rt' => $r ? trim("$r $w $d") : null, 'rw' => $w ? trim("$w $d") : null, 'dusun' => $d ?: null, 'desa' => 'desa'] as $g => $kunci) {
                        $kunci !== null && $grup[$g][mb_substr($kunci, 0, 190)][] = $h['skor'];
                    }
                }
            });
            foreach ($grup as $g => $isi) {
                foreach ($isi as $kunci => $skor) {
                    [$dim, $porsi] = self::rata($skor);
                    $baris[] = ['cakupan' => $g, 'kunci' => (string) $kunci, 'penduduk_id' => null, 'jumlah_data' => count($skor)] + $this->bulat($dim) + self::gabung($dim, $bobot, $porsi) + ['periode' => $periode, 'dihitung_pada' => $kini] + $dasar;
                }
            }
            DB::connection('operations')->transaction(function () use ($desa, $periode, $baris, $temuan) {
                $db = DB::connection('operations');
                // Rincian di bawah desa hanya disimpan untuk perhitungan terakhir; nilai desa disimpan per bulan sebagai tren.
                $db->table('nilai_mutu')->where('village_id', $desa)->where(fn ($q) => $q->where('cakupan', '<>', 'desa')->orWhere('periode', $periode))->delete();
                $db->table('temuan_mutu')->where('village_id', $desa)->delete();
                foreach (['nilai_mutu' => $baris, 'temuan_mutu' => $temuan] as $t => $isi) {
                    foreach (array_chunk($isi, 500) as $c) {
                        $db->table($t)->insert($c);
                    }
                }
            });

            return ['penduduk' => count(array_filter($baris, fn ($b) => $b['cakupan'] === 'individu')), 'temuan' => count($temuan), 'duplikat' => $pindai['ditemukan']];
        });
    }

    private function bulat(array $d): array { return array_map(fn ($v) => $v === null ? null : round($v, 2), array_replace(array_fill_keys(array_keys(self::BOBOT), null), $d)); }

    /** @return array{0:array<string,?float>,1:array<string,float>} rata-rata dan porsi data yang terukur */
    private static function rata(array $skor): array
    {
        $dim = $porsi = [];
        foreach (array_keys(self::BOBOT) as $k) {
            $v = array_filter(array_column($skor, $k), fn ($x) => $x !== null);
            $dim[$k] = $v ? array_sum($v) / count($v) : null;
            $porsi[$k] = count($v) / count($skor);
        }

        return [$dim, $porsi];
    }

    /** Rekap kecamatan sampai nasional: rata-rata nilai desa tertimbang jumlah penduduk, hanya desa dalam kewenangan. */
    public function wilayah(array $desa): array
    {
        $db = DB::connection('operations');
        $akhir = $db->table('nilai_mutu')->where('cakupan', 'desa')->whereIn('village_id', $desa)->groupBy('village_id')->selectRaw('village_id, max(periode) p');
        $b = $db->table('nilai_mutu as n')->joinSub($akhir, 'a', fn ($j) => $j->on('a.village_id', '=', 'n.village_id')->on('a.p', '=', 'n.periode'))->where('n.cakupan', 'desa')->get(['n.*']);
        $peta = \App\Models\Village::with('region.parent.parent.parent')->whereIn('id', $b->pluck('village_id'))->get()->keyBy('id');
        $grup = [];
        foreach ($b as $x) {
            $r = $peta[$x->village_id]->region ?? null;
            $grup['nasional']['Indonesia'][] = $x;
            foreach (['kecamatan' => $r?->parent, 'kabupaten' => $r?->parent?->parent, 'provinsi' => $r?->parent?->parent?->parent] as $t => $w) {
                $w && $grup[$t][$w->sebutan()][] = $x;
            }
        }

        return array_map(fn ($g) => array_map(function ($isi) {
            $n = array_sum(array_column($isi, 'jumlah_data')) ?: 1;
            $f = fn ($k) => round(array_sum(array_map(fn ($x) => (float) $x->$k * $x->jumlah_data, $isi)) / $n, 2);
            $u = $f('bobot_terukur');

            return ['desa' => count($isi), 'penduduk' => $n, 'skor' => $f('skor'), 'bobot_terukur' => $u, 'kelas' => self::kelas($f('skor'), $u)];
        }, $g), $grup);
    }
}
