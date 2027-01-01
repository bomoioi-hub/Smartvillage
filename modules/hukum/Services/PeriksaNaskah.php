<?php

namespace Modules\Hukum\Services;

use App\Support\Bm25;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Hukum\Models\Ketentuan;
use Modules\Hukum\Models\NaskahHukum;
use Modules\Hukum\Models\Regulasi;

/**
 * Pemeriksaan awal rancangan peraturan desa dengan aturan yang dapat ditelusuri.
 * Semua temuan berstatus usulan sampai diputus peninjau manusia.
 */
class PeriksaNaskah
{
    /** Ambang kemiripan kosinus TF-IDF. Ditetapkan pada pasangan contoh rekaan; lihat docs/HUKUM.md. */
    public const MIRIP = 0.45;
    public const SAMA = 0.85;
    /** Urutan hierarki hanya dipakai untuk menamai arah perbandingan, bukan untuk memutus keabsahan. */
    private const TINGGI = ['uud' => 1, 'uu_perppu' => 3, 'pp' => 4, 'perpres' => 5, 'perda_provinsi' => 6, 'perda_kabupaten' => 7, 'peraturan_menteri' => 7, 'peraturan_lembaga' => 7, 'peraturan_kepala_daerah' => 8, 'putusan_pengadilan' => 1];
    private const KABUR = ['dan lain-lain', 'dan sebagainya', 'secukupnya', 'sewajarnya', 'apabila dianggap perlu', 'bila dipandang perlu', 'kurang lebih', 'seperlunya', 'pihak terkait', 'instansi terkait'];

    public function periksa(NaskahHukum $n): int
    {
        if ($n->status === 'selesai_ditinjau') {
            throw ValidationException::withMessages(['status' => 'Naskah sudah selesai ditinjau. Buat naskah baru untuk perubahan berikutnya.']);
        }
        $k = TeksRegulasi::urai($n->teks);
        $t = [...$this->struktur($n->teks, $k), ...$this->rujukan($n->teks), ...$this->isi($k), ...$this->banding($k)];
        $r = Regulasi::where('versi_teks', '>', 0)->where('status', '!=', 'dicabut')->get();
        $cakup = $r->isEmpty() ? 'Belum ada regulasi pembanding yang teksnya dimuat, sehingga kesesuaian substansi belum diperiksa.'
            : 'Dibandingkan dengan '.$r->count().' regulasi ('.$r->sum('jumlah_ketentuan').' ketentuan): '.$r->countBy('jenis')->map(fn ($x, $j) => "$x ".str_replace('_', ' ', $j))->implode(', ').'. Regulasi di luar daftar ini, putusan pengadilan yang belum dimuat, serta hukum adat dan kekhususan daerah tidak ikut dinilai.';
        DB::connection('operations')->transaction(function () use ($n, $t, $cakup) {
            // Keputusan peninjau atas temuan yang sama dipertahankan ketika naskah diperiksa ulang.
            $lama = $n->daftarTemuanHukum()->where('keputusan', '!=', 'belum')->get()->keyBy(fn ($x) => $this->kunci($x->toArray()));
            $n->daftarTemuanHukum()->get()->each->forceDelete();
            foreach ($t as $x) {
                $s = $lama[$this->kunci($x)] ?? null;
                $n->daftarTemuanHukum()->create($x + ($s ? $s->only(['keputusan', 'catatan', 'diputus_oleh']) : []));
            }
            $n->update(['status' => 'diperiksa_sistem', 'diperiksa_pada' => now(), 'cakupan_pembanding' => $cakup]);
        });

        return count($t);
    }

    private function kunci(array $x): string { return md5(json_encode([$x['bagian'], $x['kategori'], $x['kutipan'] ?? null, $x['uraian']])); }

    private function t(string $bagian, string $kat, string $uraian, string $metode, string $yakin, ?string $kutip = null, array $l = []): array
    {
        return ['bagian' => $bagian, 'kategori' => $kat, 'uraian' => $uraian, 'metode' => $metode, 'keyakinan' => $yakin, 'kutipan' => $kutip ? mb_substr($kutip, 0, 1500) : null] + $l;
    }

    private static function nama(array $x): string { return "Pasal {$x['pasal']}".($x['ayat'] ? " ayat ({$x['ayat']})" : ''); }

    private function struktur(string $teks, array $k): array
    {
        $o = [];
        foreach (['Menimbang' => 'konsiderans Menimbang', 'Mengingat' => 'dasar hukum Mengingat', 'MEMUTUSKAN' => 'diktum Memutuskan', 'Menetapkan' => 'kata Menetapkan'] as $c => $l) {
            if (! preg_match('/'.$c.'/iu', $teks)) {
                $o[] = $this->t('Kerangka', 'struktur', "Naskah tidak memuat $l.", 'pemeriksaan kerangka', 'tinggi');
            }
        }
        $no = array_values(array_unique(array_column($k, 'pasal')));
        if (! $no) {
            return [...$o, $this->t('Batang tubuh', 'struktur', 'Tidak ditemukan pasal. Tulis setiap judul pasal pada baris tersendiri, misalnya "Pasal 1".', 'pemeriksaan kerangka', 'tinggi')];
        }
        foreach ($no as $i => $x) {
            if ((int) $x !== $i + 1 && ! preg_match('/[A-Z]/', $x)) {
                $o[] = $this->t("Pasal $x", 'struktur', 'Penomoran pasal tidak berurutan: seharusnya Pasal '.($i + 1).'.', 'pemeriksaan nomor', 'tinggi');
                break;
            }
        }
        foreach ($k as $x) {
            // Rujukan ke peraturan lain ("Pasal 5 Undang-Undang ...") tidak diperiksa di sini.
            preg_match_all('/Pasal\s+(\d+[A-Z]{0,2})(?![^.;]{0,40}\b(?:Undang|Peraturan)\b)/u', $x['teks'], $m);
            foreach (array_unique($m[1]) as $s) {
                in_array($s, $no, true) || $o[] = $this->t(self::nama($x), 'rujukan', "Merujuk Pasal $s yang tidak ada dalam naskah.", 'pemeriksaan rujukan dalam', 'tinggi', $x['teks']);
            }
        }

        return $o;
    }

    private function rujukan(string $teks): array
    {
        $o = [];
        $pola = ['Undang-Undang' => ['uu_perppu'], 'Peraturan Pemerintah' => ['pp'], 'Peraturan Presiden' => ['perpres'], 'Peraturan Menteri[^;.\n]{0,80}?' => ['peraturan_menteri'], 'Peraturan Daerah[^;.\n]{0,80}?' => ['perda_kabupaten', 'perda_provinsi']];
        $teks = preg_replace('/\s+/u', ' ', $teks);
        foreach ($pola as $p => $jenis) {
            preg_match_all("/\b($p)\s+(?:Nomor|No\.?)\s*(\d+)\s+Tahun\s+(\d{4})/iu", $teks, $m, PREG_SET_ORDER);
            foreach (collect($m)->unique(fn ($x) => $x[2].'/'.$x[3]) as $x) {
                $r = Regulasi::whereIn('jenis', $jenis)->where(['nomor' => $x[2], 'tahun' => $x[3]])->get();
                $nm = trim($x[1])." Nomor {$x[2]} Tahun {$x[3]}";
                if ($r->isEmpty()) {
                    $o[] = $this->t('Rujukan peraturan', 'rujukan', "$nm belum ada pada basis data regulasi, sehingga status berlakunya tidak dapat diperiksa.", 'pencocokan nomor dan tahun', 'rendah');
                } elseif ($r->contains(fn ($y) => in_array($y->status, ['dicabut', 'diubah', 'dicabut_sebagian'], true))) {
                    $y = $r->first(fn ($y) => $y->status !== 'berlaku');
                    $o[] = $this->t('Rujukan peraturan', 'rujukan', "$nm tercatat ".str_replace('_', ' ', $y->status).($y->catatan ? ". {$y->catatan}" : '. Periksa peraturan pengubah atau penggantinya.'), 'pencocokan nomor dan tahun', $y->status === 'dicabut' ? 'tinggi' : 'sedang');
                }
            }
        }

        return $o;
    }

    private function isi(array $k): array
    {
        $o = [];
        foreach ($k as $x) {
            $l = mb_strtolower($x['teks']);
            if (preg_match('/\b(pidana|kurungan|penjara)\b/u', $l)) {
                $o[] = $this->t(self::nama($x), 'potensi_kelebihan_kewenangan', 'Memuat ketentuan pidana. Pasal 15 UU 12/2011 membatasi materi pidana pada undang-undang, peraturan daerah provinsi, dan peraturan daerah kabupaten atau kota. Cocokkan dengan naskah resmi dan perubahannya.', 'kata kunci', 'sedang', $x['teks']);
            }
            if (preg_match('/\b(pungutan|retribusi|iuran wajib|tarif)\b/u', $l)) {
                $o[] = $this->t(self::nama($x), 'potensi_kelebihan_kewenangan', 'Memuat pungutan. Pasal 69 UU 6/2014 mewajibkan evaluasi bupati atau wali kota atas rancangan peraturan desa tentang pungutan sebelum ditetapkan. Pastikan dasar kewenangan dan evaluasinya.', 'kata kunci', 'sedang', $x['teks']);
            }
            foreach (self::KABUR as $f) {
                if (str_contains($l, $f)) {
                    $o[] = $this->t(self::nama($x), 'ketidakjelasan', "Frasa \"$f\" dapat ditafsirkan berbeda. Pertimbangkan rumusan yang tegas.", 'daftar frasa', 'rendah', $x['teks']);
                }
            }
        }

        return $o;
    }

    private function banding(array $k): array
    {
        $reg = Regulasi::where('versi_teks', '>', 0)->where('status', '!=', 'dicabut')->get()->keyBy('id');
        $p = $reg->flatMap(fn ($r) => Ketentuan::where(['regulasi_id' => $r->id, 'versi' => $r->versi_teks])->get())->values();
        if (! $k || $p->isEmpty()) {
            return [];
        }
        $tokP = $p->map(fn ($x) => array_count_values(Bm25::pecah($x->teks)))->all();
        $tokK = array_map(fn ($x) => array_count_values(Bm25::pecah($x['teks'])), $k);
        $df = [];
        foreach ([...$tokP, ...$tokK] as $t) {
            foreach ($t as $w => $_) {
                $df[$w] = ($df[$w] ?? 0) + 1;
            }
        }
        $N = count($tokP) + count($tokK);
        $bobot = function (array $t) use ($df, $N) {
            $v = [];
            foreach ($t as $w => $f) {
                $v[$w] = (1 + log($f)) * (log(($N + 1) / ($df[$w] + 1)) + 1);
            }
            $n = sqrt(array_sum(array_map(fn ($x) => $x * $x, $v))) ?: 1;

            return array_map(fn ($x) => $x / $n, $v);
        };
        $indeks = [];
        foreach ($tokP as $i => $t) {
            foreach ($bobot($t) as $w => $b) {
                $indeks[$w][$i] = $b;
            }
        }
        $o = [];
        foreach ($k as $i => $x) {
            if (count($tokK[$i]) < 4) {
                continue;
            }
            $s = [];
            foreach ($bobot($tokK[$i]) as $w => $b) {
                foreach ($indeks[$w] ?? [] as $j => $c) {
                    $s[$j] = ($s[$j] ?? 0) + $b * $c;
                }
            }
            arsort($s);
            foreach (array_slice($s, 0, 3, true) as $j => $v) {
                if ($v < self::MIRIP) {
                    break;
                }
                $q = $p[$j];
                $r = $reg[$q->regulasi_id];
                $beda = self::beda($x['teks'], $q->teks);
                $ruj = $r->nama_singkat.' '.self::nama(['pasal' => $q->pasal, 'ayat' => $q->ayat]);
                $lain = ['ketentuan_id' => $q->id, 'kemiripan' => round($v, 4)];
                if ($beda) {
                    $vert = isset(self::TINGGI[$r->jenis]);
                    $o[] = $this->t(self::nama($x), $vert ? 'potensi_konflik_vertikal' : 'potensi_konflik_horizontal', "Mengatur hal yang mirip dengan $ruj, tetapi ".implode(' dan ', $beda).'.'.($vert ? ' Peraturan yang lebih tinggi mengesampingkan yang lebih rendah bila pertentangan itu benar.' : ' Pertimbangkan asas peraturan yang lebih khusus atau lebih baru.'), 'kemiripan TF-IDF dan perbandingan norma', $v >= 0.65 ? 'sedang' : 'rendah', $x['teks'], $lain);
                } elseif ($v >= self::SAMA) {
                    $o[] = $this->t(self::nama($x), 'tumpang_tindih', "Hampir sama dengan $ruj. Periksa apakah pengulangan norma ini diperlukan.", 'kemiripan TF-IDF', 'sedang', $x['teks'], $lain);
                }
            }
        }

        return $o;
    }

    /** Perbedaan sifat norma dan angka antara dua ketentuan yang mirip. */
    public static function beda(string $a, string $b): array
    {
        $norma = function (string $t) {
            $t = mb_strtolower($t);

            return match (true) {
                (bool) preg_match('/\b(dilarang|tidak boleh|tidak dapat|tidak diperbolehkan)\b/u', $t) => 'larangan',
                (bool) preg_match('/\b(tidak wajib|dibebaskan dari|tidak diwajibkan)\b/u', $t) => 'pembebasan',
                (bool) preg_match('/\b(wajib|harus)\b/u', $t) => 'kewajiban',
                (bool) preg_match('/\b(dapat|berhak|boleh|diperbolehkan)\b/u', $t) => 'kebolehan',
                default => null,
            };
        };
        $o = [];
        [$x, $y] = [$norma($a), $norma($b)];
        $lawan = [['kewajiban', 'larangan'], ['kewajiban', 'pembebasan'], ['kebolehan', 'larangan'], ['kewajiban', 'kebolehan']];
        foreach ($lawan as [$p, $q]) {
            if (($x === $p && $y === $q) || ($x === $q && $y === $p)) {
                $o[] = "rancangan memuat $x sedangkan pembandingnya memuat $y";
            }
        }
        $angka = function (string $t) {
            preg_match_all('/(\d+(?:[.,]\d+)*)\s*(?:\([^)]*\)\s*)?(hari(?: kerja)?|bulan|tahun|persen|%|orang|kali|meter|hektare?|rupiah)/iu', $t, $m, PREG_SET_ORDER);
            $r = [];
            foreach ($m as $z) {
                // Tahun peraturan dan tahun anggaran bukan batas waktu.
                if (! (mb_strtolower($z[2]) === 'tahun' && (int) $z[1] > 1900)) {
                    $r[str_replace('persen', '%', mb_strtolower($z[2]))][] = $z[1];
                }
            }

            return $r;
        };
        [$p, $q] = [$angka($a), $angka($b)];
        foreach (array_intersect_key($p, $q) as $s => $v) {
            if (! array_intersect($v, $q[$s])) {
                $o[] = 'angkanya berbeda ('.implode(', ', $v)." $s dibandingkan ".implode(', ', $q[$s])." $s)";
            }
        }

        return $o;
    }
}
