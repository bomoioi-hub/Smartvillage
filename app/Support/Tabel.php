<?php

namespace App\Support;

use Generator;
use Illuminate\Validation\ValidationException;
use XMLReader;
use ZipArchive;

/** Pembaca berkas tabel untuk impor: CSV, XLSX, dan JSON. Berkas dari luar diperlakukan sebagai data yang tidak dipercaya. */
class Tabel
{
    private const MAKS_BUKA = 200 << 20;

    /** @return Generator<int,array<string,string>> nomor baris => kolom (nama kolom huruf kecil, spasi menjadi garis bawah) */
    public static function baca(string $berkas, string $jenis, int $maks = 200000): Generator
    {
        $sumber = match (strtolower($jenis)) {
            'csv', 'txt' => self::csv($berkas), 'gz' => self::csv('compress.zlib://'.$berkas), 'xlsx' => self::xlsx($berkas), 'json' => self::json($berkas),
            default => self::tolak('Jenis berkas tidak didukung. Gunakan CSV, XLSX, atau JSON.'),
        };
        $kepala = null;
        $n = 0;
        foreach ($sumber as $no => $b) {
            $b = array_map(fn ($v) => is_scalar($v) || $v === null ? trim((string) $v) : '', $b);
            if ($kepala === null) {
                if (count(array_filter($b, fn ($v) => $v !== '')) < 2) {
                    continue;
                }
                $kepala = array_map(fn ($v) => trim(preg_replace('/[^a-z0-9]+/', '_', mb_strtolower($v)), '_'), $b);
                continue;
            }
            if (implode('', $b) === '') {
                continue;
            }
            if (++$n > $maks) {
                self::tolak('Berkas melebihi '.number_format($maks, 0, ',', '.').' baris.');
            }
            $o = [];
            foreach ($kepala as $i => $k) {
                $k !== '' && $o[$k] = $b[$i] ?? '';
            }
            yield $no => $o;
        }
        $kepala === null && self::tolak('Baris judul kolom tidak ditemukan.');
    }

    private static function tolak(string $p): never { throw ValidationException::withMessages(['berkas' => $p]); }

    private static function csv(string $f): Generator
    {
        $h = @fopen($f, 'r') ?: self::tolak('Berkas tidak dapat dibaca.');
        try {
            $awal = (string) fgets($h);
            $pemisah = collect([';', ',', "\t"])->sortByDesc(fn ($p) => substr_count($awal, $p))->first();
            rewind($h);
            $no = 0;
            while (($b = fgetcsv($h, null, $pemisah, '"', '')) !== false) {
                $no++;
                if ($no === 1) {
                    $b[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $b[0]);
                }
                if (! mb_check_encoding(implode('', $b), 'UTF-8')) {
                    $b = array_map(fn ($v) => mb_convert_encoding((string) $v, 'UTF-8', 'Windows-1252'), $b);
                }
                yield $no => $b;
            }
        } finally {
            fclose($h);
        }
    }

    private static function json(string $f): Generator
    {
        filesize($f) > 30 << 20 && self::tolak('Berkas JSON terlalu besar (maksimum 30 MB).');
        $j = json_decode((string) file_get_contents($f), true);
        $d = is_array($j) ? (array_is_list($j) ? $j : ($j['data'] ?? null)) : null;
        (! is_array($d) || ! isset($d[0]) || ! is_array($d[0])) && self::tolak('JSON harus berupa larik objek, atau objek dengan kunci "data" berisi larik objek.');
        $k = array_keys($d[0]);
        yield 0 => $k;
        foreach ($d as $i => $b) {
            yield $i + 1 => is_array($b) ? array_map(fn ($x) => $b[$x] ?? '', $k) : [];
        }
    }

    /** Membaca lembar pertama. Entitas XML, berkas berisi DOCTYPE, dan arsip yang mengembang berlebihan ditolak. */
    private static function xlsx(string $f): Generator
    {
        $z = new ZipArchive;
        $z->open($f, ZipArchive::RDONLY) === true || self::tolak('Berkas bukan XLSX yang sah.');
        $total = 0;
        for ($i = 0; $i < $z->numFiles; $i++) {
            $total += $z->statIndex($i)['size'];
        }
        ($total > self::MAKS_BUKA || $z->numFiles > 2000) && self::tolak('Isi berkas Excel terlalu besar.');
        $lembar = $z->locateName('xl/worksheets/sheet1.xml') !== false ? 'xl/worksheets/sheet1.xml' : null;
        for ($i = 0; ! $lembar && $i < $z->numFiles; $i++) {
            preg_match('#^xl/worksheets/[^/]+\.xml$#', $z->getNameIndex($i)) && $lembar = $z->getNameIndex($i);
        }
        $lembar || self::tolak('Berkas Excel tidak memuat lembar kerja.');
        $buka = function (string $n) use ($z): array {
            $t = tempnam(sys_get_temp_dir(), 'xls');
            $s = $z->getStream($n);
            file_put_contents($t, $s);
            fclose($s);
            if (stripos((string) file_get_contents($t, false, null, 0, 4096), '<!DOCTYPE') !== false) {
                unlink($t);
                self::tolak('Berkas Excel memuat DOCTYPE dan ditolak.');
            }

            return [XMLReader::open($t, null, LIBXML_NONET | LIBXML_COMPACT), $t];
        };
        $teks = [];
        if ($z->locateName('xl/sharedStrings.xml') !== false) {
            [$x, $t] = $buka('xl/sharedStrings.xml');
            $kini = null;
            while ($x->read()) {
                if ($x->nodeType === XMLReader::ELEMENT && $x->localName === 'si') {
                    $kini = '';
                    $x->isEmptyElement && $teks[] = '';
                } elseif ($x->nodeType === XMLReader::ELEMENT && $x->localName === 't' && $kini !== null) {
                    $kini .= $x->readString();
                } elseif ($x->nodeType === XMLReader::END_ELEMENT && $x->localName === 'si') {
                    $teks[] = $kini;
                    $kini = null;
                }
            }
            $x->close();
            unlink($t);
        }
        [$x, $t] = $buka($lembar);
        try {
            $baris = [];
            $no = $kol = 0;
            $jenis = '';
            while ($x->read()) {
                if ($x->nodeType === XMLReader::ELEMENT) {
                    if ($x->localName === 'row') {
                        $no = (int) ($x->getAttribute('r') ?: $no + 1);
                        $baris = [];
                        $kol = -1;
                    } elseif ($x->localName === 'c') {
                        $kol = preg_match('/^([A-Z]{1,3})/', (string) $x->getAttribute('r'), $m) ? array_reduce(str_split($m[1]), fn ($a, $c) => $a * 26 + ord($c) - 64, 0) - 1 : $kol + 1;
                        $jenis = (string) $x->getAttribute('t');
                        while ($kol < 300 && count($baris) < $kol) {
                            $baris[] = '';
                        }
                        $kol < 300 && $baris[$kol] = '';
                    } elseif (in_array($x->localName, ['v', 't'], true) && $kol >= 0 && $kol < 300) {
                        $v = $x->readString();
                        $baris[$kol] .= $jenis === 's' ? ($teks[(int) $v] ?? '') : $v;
                    }
                } elseif ($x->nodeType === XMLReader::END_ELEMENT && $x->localName === 'row') {
                    yield $no => $baris;
                }
            }
        } finally {
            $x->close();
            unlink($t);
            $z->close();
        }
    }
}
