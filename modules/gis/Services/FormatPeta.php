<?php

namespace Modules\Gis\Services;

use RuntimeException;

/** Mengubah KML dan CSV menjadi fitur GeoJSON dan sebaliknya. Koordinat WGS84. */
class FormatPeta
{
    public static function dariKml(string $xml): array
    {
        if (stripos($xml, '<!DOCTYPE') !== false || stripos($xml, '<!ENTITY') !== false) {
            throw new RuntimeException('KML dengan deklarasi DOCTYPE tidak diterima.');
        }
        $d = new \DOMDocument;
        if (! @$d->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR)) {
            throw new RuntimeException('Berkas KML tidak dapat dibaca.');
        }
        $x = new \DOMXPath($d);
        $fitur = [];
        $garis = fn (string $s) => array_values(array_map(fn ($t) => array_map('floatval', array_slice(explode(',', $t), 0, 2)), preg_split('/\s+/', trim($s), -1, PREG_SPLIT_NO_EMPTY)));
        foreach ($x->query('//*[local-name()="Placemark"]') as $p) {
            $nama = trim((string) $x->evaluate('string(./*[local-name()="name"])', $p));
            foreach ($x->query('.//*[local-name()="Point" or local-name()="LineString" or local-name()="Polygon"]', $p) as $g) {
                if ($g->localName === 'Polygon') {
                    $c = [];
                    foreach (['outerBoundaryIs', 'innerBoundaryIs'] as $b) {
                        foreach ($x->query("./*[local-name()='$b']//*[local-name()='coordinates']", $g) as $k) {
                            $c[] = $garis($k->textContent);
                        }
                    }
                } else {
                    $c = $garis((string) $x->evaluate('string(./*[local-name()="coordinates"])', $g));
                    $g->localName === 'Point' && $c = $c[0] ?? [];
                }
                $fitur[] = ['type' => 'Feature', 'geometry' => ['type' => $g->localName, 'coordinates' => $c], 'properties' => ['nama' => $nama ?: null]];
            }
        }

        return $fitur;
    }

    /** Baris judul wajib memuat lat/lintang dan lng/lon/bujur. */
    public static function dariCsv(string $teks): array
    {
        $teks = preg_replace('/^\xEF\xBB\xBF/', '', $teks);
        $b = preg_split('/\r\n|\n|\r/', trim($teks));
        $s = substr_count($b[0], ';') > substr_count($b[0], ',') ? ';' : ',';
        $j = array_map(fn ($v) => strtolower(trim((string) $v)), str_getcsv(array_shift($b), $s, '"', ''));
        $cari = fn (array $n) => current(array_intersect_key(array_flip($j), array_flip($n)));
        [$la, $ln, $nm] = [$cari(['lat', 'lintang', 'latitude']), $cari(['lng', 'lon', 'bujur', 'longitude']), $cari(['nama', 'name'])];
        if ($la === false || $ln === false) {
            throw new RuntimeException('Baris judul CSV harus memuat kolom lat dan lng.');
        }
        $o = [];
        foreach ($b as $i => $r) {
            if (trim($r) === '') {
                continue;
            }
            $v = str_getcsv($r, $s, '"', '');
            [$y, $z] = array_map(fn ($x) => str_replace(',', '.', trim((string) $x)), [$v[$la] ?? '', $v[$ln] ?? '']);
            if (! is_numeric($y) || ! is_numeric($z)) {
                throw new RuntimeException('Koordinat pada baris '.($i + 2).' bukan angka.');
            }
            $o[] = ['type' => 'Feature', 'geometry' => ['type' => 'Point', 'coordinates' => [(float) $z, (float) $y]], 'properties' => ['nama' => $nm === false ? null : ($v[$nm] ?? null)]];
        }

        return $o;
    }

    public static function keKml(array $fc): string
    {
        $w = new \XMLWriter;
        $w->openMemory();
        $w->startDocument('1.0', 'UTF-8');
        $w->startElementNs(null, 'kml', 'http://www.opengis.net/kml/2.2');
        $w->startElement('Document');
        $s = fn (array $c) => implode(' ', array_map(fn ($p) => "$p[0],$p[1]", $c));
        $tulis = function (array $g) use (&$tulis, $w, $s) {
            $jamak = ['MultiPoint' => 'Point', 'MultiLineString' => 'LineString', 'MultiPolygon' => 'Polygon'];
            if (isset($jamak[$g['type']])) {
                $w->startElement('MultiGeometry');
                foreach ($g['coordinates'] as $c) {
                    $tulis(['type' => $jamak[$g['type']], 'coordinates' => $c]);
                }
                $w->endElement();

                return;
            }
            $w->startElement($g['type']);
            if ($g['type'] === 'Polygon') {
                foreach ($g['coordinates'] as $i => $c) {
                    $w->startElement($i ? 'innerBoundaryIs' : 'outerBoundaryIs');
                    $w->startElement('LinearRing');
                    $w->writeElement('coordinates', $s($c));
                    $w->endElement();
                    $w->endElement();
                }
            } else {
                $w->writeElement('coordinates', $s($g['type'] === 'Point' ? [$g['coordinates']] : $g['coordinates']));
            }
            $w->endElement();
        };
        foreach ($fc['features'] as $f) {
            $w->startElement('Placemark');
            $w->writeElement('name', (string) $f['properties']['nama']);
            $w->writeElement('description', (string) $f['properties']['lapisan']);
            $tulis($f['geometry']);
            $w->endElement();
        }
        $w->endElement();
        $w->endElement();

        return $w->outputMemory();
    }

    /** Hanya titik; garis dan bidang tidak dapat diwakili CSV. */
    public static function keCsv(array $fc): string
    {
        $h = fopen('php://temp', 'r+');
        fputcsv($h, ['nama', 'lapisan', 'lat', 'lng'], ',', '"', '');
        foreach ($fc['features'] as $f) {
            if ($f['geometry']['type'] === 'Point') {
                // Awalan = + - @ dapat dijalankan sebagai rumus oleh aplikasi lembar kerja.
                $a = fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'".$v : (string) $v;
                fputcsv($h, [$a($f['properties']['nama']), $f['properties']['lapisan'], $f['geometry']['coordinates'][1], $f['geometry']['coordinates'][0]], ',', '"', '');
            }
        }
        rewind($h);

        return stream_get_contents($h);
    }
}
