<?php

namespace Modules\Kualitas\Services;

use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Models\DugaanDuplikat;

/**
 * Duplicate Population Detection Engine. Pasangan calon dipilih lewat blok (NIK, tanggal lahir, nama dan tahun lahir, KK),
 * lalu diberi skor berbobot. Hasilnya hanya dugaan: tidak ada data yang digabung atau dihapus otomatis.
 */
class DuplikatService
{
    public const BOBOT = ['nama' => 30, 'tanggal_lahir' => 22, 'nama_ibu' => 12, 'tempat_lahir' => 8, 'nama_ayah' => 8, 'no_kk' => 8, 'jenis_kelamin' => 5, 'alamat' => 4, 'hubungan_keluarga' => 3];
    public const AMBANG = ['identik' => 100, 'tinggi' => 88, 'sedang' => 75, 'rendah' => 60];

    private const GELAR = '/\b(H|HJ|DR|DRS|DRA|IR|PROF|ALM|ALMH|S ?PD|S ?E|S ?H|S ?KOM|S ?SOS|S ?AG|M ?PD|M ?SI)\b/u';
    private const EJAAN = ['MUHAMAD' => 'MUHAMMAD', 'MOHAMAD' => 'MUHAMMAD', 'MOHAMMAD' => 'MUHAMMAD', 'MOCHAMAD' => 'MUHAMMAD', 'MOCHAMMAD' => 'MUHAMMAD', 'MOH' => 'MUHAMMAD', 'MUH' => 'MUHAMMAD', 'MHD' => 'MUHAMMAD', 'MOCH' => 'MUHAMMAD', 'ACHMAD' => 'AHMAD', 'AKHMAD' => 'AHMAD', 'ABD' => 'ABDUL', 'ST' => 'SITI', 'SITTI' => 'SITI'];

    public function __construct(private Tenancy $t) {}

    public static function normal(?string $s): string
    {
        $s = mb_strtoupper(trim((string) $s));
        $s = preg_replace(self::GELAR, ' ', preg_replace('/[\s.,]+/u', ' ', $s));
        $s = preg_replace('/[^\p{L}\p{N} ]/u', '', str_replace('-', ' ', $s));

        return implode(' ', array_map(fn ($k) => self::EJAAN[$k] ?? $k, preg_split('/\s+/', trim($s), -1, PREG_SPLIT_NO_EMPTY)));
    }

    public static function jaroWinkler(string $a, string $b): float
    {
        if ($a === $b) {
            return $a === '' ? 0.0 : 1.0;
        }
        [$x, $y] = [mb_str_split($a), mb_str_split($b)];
        [$n, $m] = [count($x), count($y)];
        if (! $n || ! $m) {
            return 0.0;
        }
        $j = max(0, intdiv(max($n, $m), 2) - 1);
        $px = $py = [];
        $c = 0;
        for ($i = 0; $i < $n; $i++) {
            for ($k = max(0, $i - $j); $k < min($m, $i + $j + 1); $k++) {
                if (! isset($py[$k]) && $x[$i] === $y[$k]) {
                    $px[$i] = $py[$k] = true;
                    $c++;
                    break;
                }
            }
        }
        if (! $c) {
            return 0.0;
        }
        ksort($py);
        $q = array_keys($py);
        $tukar = 0;
        foreach (array_keys($px) as $u => $i) {
            $x[$i] !== $y[$q[$u]] && $tukar++;
        }
        $jaro = ($c / $n + $c / $m + ($c - $tukar / 2) / $c) / 3;
        $awal = 0;
        while ($awal < 4 && isset($x[$awal], $y[$awal]) && $x[$awal] === $y[$awal]) {
            $awal++;
        }

        return $jaro + $awal * 0.1 * (1 - $jaro);
    }

    /** Rata-rata Jaro-Winkler dan jarak Levenshtein, juga dicoba dengan urutan kata yang diabaikan. */
    public static function mirip(?string $a, ?string $b): ?float
    {
        [$a, $b] = [self::normal($a), self::normal($b)];
        if ($a === '' || $b === '') {
            return null;
        }
        $f = fn ($p, $q) => (self::jaroWinkler($p, $q) + 1 - levenshtein(mb_substr($p, 0, 120), mb_substr($q, 0, 120)) / max(strlen($p), strlen($q), 1)) / 2;
        $urut = function ($s) {
            $k = explode(' ', $s);
            sort($k);

            return implode(' ', $k);
        };

        return max(0.0, $f($a, $b), $f($urut($a), $urut($b)));
    }

    /** @return array{skor:float,kategori:?string,rincian:array} */
    public function banding(Penduduk $a, Penduduk $b): array
    {
        $sama = fn ($x, $y) => $x === null || $y === null || $x === '' || $y === '' ? null : (float) ($x === $y);
        $tgl = fn ($p) => $p->tanggal_lahir?->toDateString();
        $lahir = $sama($tgl($a), $tgl($b));
        if ($lahir === 0.0) {
            // Hari dan bulan yang tertukar atau satu angka berbeda adalah kesalahan ketik yang lazim.
            [$x, $y] = [$tgl($a), $tgl($b)];
            $lahir = substr($x, 0, 4) === substr($y, 0, 4) && substr($x, 5, 2) === substr($y, 8, 2) && substr($x, 8, 2) === substr($y, 5, 2) ? 0.8 : (levenshtein($x, $y) === 1 ? 0.7 : 0.0);
        }
        $r = [
            'nama' => self::mirip($a->nama, $b->nama), 'tanggal_lahir' => $lahir, 'nama_ibu' => self::mirip($a->nama_ibu, $b->nama_ibu), 'tempat_lahir' => self::mirip($a->tempat_lahir, $b->tempat_lahir), 'nama_ayah' => self::mirip($a->nama_ayah, $b->nama_ayah),
            'no_kk' => $sama($a->keluarga_id, $b->keluarga_id), 'jenis_kelamin' => $sama($a->jenis_kelamin, $b->jenis_kelamin), 'alamat' => self::mirip($a->alamat, $b->alamat), 'hubungan_keluarga' => $sama($a->hubungan_keluarga, $b->hubungan_keluarga),
        ];
        $w = $s = 0;
        foreach ($r as $k => $v) {
            if ($v !== null) {
                $w += self::BOBOT[$k];
                $s += self::BOBOT[$k] * $v;
            }
        }
        $nik = $a->nik_hash && $a->nik_hash === $b->nik_hash;
        $skor = $nik ? 100.0 : ($w ? round($s / $w * 100, 2) : 0.0);
        // Skor dari sedikit pembanding tidak boleh tampak meyakinkan.
        ! $nik && $w < 50 && $skor = min($skor, 74.99);
        // Dua NIK sah yang berbeda menurunkan dugaan, misalnya pada anak kembar.
        $beda = ! $nik && $a->nik_hash && $b->nik_hash;
        $beda && $skor = round($skor * 0.93, 2);
        // Kategori identik hanya untuk NIK yang sama; kemiripan data lain tidak pernah dianggap kepastian.
        $nik || $skor = min($skor, 99.99);
        $kat = null;
        foreach (self::AMBANG as $k => $min) {
            if ($skor >= $min) {
                $kat = $k;
                break;
            }
        }

        return ['skor' => $skor, 'kategori' => $kat, 'rincian' => ['parameter' => array_map(fn ($v) => $v === null ? null : round($v * 100, 1), $r), 'nik_sama' => $nik, 'nik_berbeda' => (bool) $beda, 'bobot_terpakai' => $w]];
    }

    /** @return array{diperiksa:int,pasangan:int,ditemukan:int} */
    public function pindai(int $desa): array
    {
        return $this->t->runAs($desa, function () {
            $semua = Penduduk::whereIn('status_penduduk', ValidasiService::AKTIF)->get()->keyBy('id');
            $blok = [];
            foreach ($semua as $p) {
                $n = self::normal($p->nama);
                $p->nik_hash && $blok['n'.$p->nik_hash][] = $p->id;
                $p->tanggal_lahir && $blok['t'.$p->tanggal_lahir->toDateString()][] = $p->id;
                $n !== '' && $blok['y'.mb_substr($n, 0, 4).$p->tanggal_lahir?->year][] = $p->id;
                $p->keluarga_id && $blok['k'.$p->keluarga_id][] = $p->id;
            }
            $lama = DugaanDuplikat::withTrashed()->get()->keyBy(fn ($d) => $d->penduduk_a_id.'-'.$d->penduduk_b_id);
            $sudah = [];
            $n = ['diperiksa' => $semua->count(), 'pasangan' => 0, 'ditemukan' => 0];
            DB::connection('operations')->transaction(function () use ($blok, $semua, $lama, &$sudah, &$n) {
                foreach ($blok as $ids) {
                    $ids = array_values(array_unique($ids));
                    sort($ids);
                    for ($i = 0, $c = count($ids); $i < $c; $i++) {
                        for ($j = $i + 1; $j < $c; $j++) {
                            $kunci = $ids[$i].'-'.$ids[$j];
                            if (isset($sudah[$kunci])) {
                                continue;
                            }
                            $sudah[$kunci] = true;
                            $n['pasangan']++;
                            $h = $this->banding($semua[$ids[$i]], $semua[$ids[$j]]);
                            $ada = $lama->pull($kunci);
                            if (! $h['kategori']) {
                                $ada?->status === 'baru' && $ada->forceDelete();
                                continue;
                            }
                            $n['ditemukan']++;
                            // Keputusan petugas tidak diubah oleh pemindaian berikutnya.
                            if (! $ada) {
                                DugaanDuplikat::create(['penduduk_a_id' => $ids[$i], 'penduduk_b_id' => $ids[$j], 'status' => 'baru'] + $h);
                            } elseif ($ada->status === 'baru' && (float) $ada->skor !== $h['skor']) {
                                $ada->update($h);
                            }
                        }
                    }
                }
                $lama->where('status', 'baru')->each(fn ($d) => $d->forceDelete());
            });

            return $n;
        });
    }

    /** Sidik NIK yang juga aktif di desa lain. Identitas dan lokasi desa lain tidak dikembalikan. */
    public function nikLuar(int $desa): array
    {
        return DB::connection('operations')->table('penduduk as a')->join('penduduk as b', fn ($j) => $j->on('a.nik_hash', '=', 'b.nik_hash')->on('a.village_id', '<>', 'b.village_id'))
            ->where('a.village_id', $desa)->whereNull('a.deleted_at')->whereNull('b.deleted_at')->whereIn('a.status_penduduk', ValidasiService::AKTIF)->whereIn('b.status_penduduk', ValidasiService::AKTIF)->distinct()->pluck('a.nik_hash')->flip()->map(fn () => true)->all();
    }
}
