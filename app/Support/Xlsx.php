<?php

namespace App\Support;

use ZipArchive;

/**
 * Penulis XLSX satu lembar tanpa pustaka tambahan. Pustaka openspout sengaja tidak dipakai karena versi untuk PHP 8.3
 * masih terkena advisori GHSA-84qc-g7hh-cwgg. Kelas ini hanya menulis, tidak pernah membaca berkas dari luar.
 */
class Xlsx
{
    /** @param array<array> $baris baris pertama yang berisi judul kolom ditunjuk oleh $tebal */
    public static function tulis(string $berkas, string $lembar, array $baris, array $tebal = []): void
    {
        $x = fn ($s) => htmlspecialchars(preg_replace('/[^\P{C}\n\t]/u', '', (string) $s), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $s = '';
        foreach ($baris as $i => $b) {
            $s .= '<row r="'.($i + 1).'">';
            foreach (array_values($b) as $k => $v) {
                $ref = self::kolom($k).($i + 1);
                $g = in_array($i, $tebal, true) ? ' s="1"' : '';
                $s .= is_int($v) || is_float($v) ? "<c r=\"$ref\"$g><v>$v</v></c>" : "<c r=\"$ref\"$g t=\"inlineStr\"><is><t xml:space=\"preserve\">{$x($v)}</t></is></c>";
            }
            $s .= '</row>';
        }
        $lembar = $x(mb_substr(preg_replace('#[\\\\/?*\[\]:]#', ' ', $lembar), 0, 31));
        $h = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $n = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $z = new ZipArchive;
        if ($z->open($berkas, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Tidak dapat menulis berkas Excel.');
        }
        $z->addFromString('[Content_Types].xml', $h.'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $z->addFromString('_rels/.rels', $h.'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $z->addFromString('xl/workbook.xml', $h."<workbook xmlns=\"$n\" xmlns:r=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships\"><sheets><sheet name=\"$lembar\" sheetId=\"1\" r:id=\"rId1\"/></sheets></workbook>");
        $z->addFromString('xl/_rels/workbook.xml.rels', $h.'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $z->addFromString('xl/styles.xml', $h."<styleSheet xmlns=\"$n\"><fonts count=\"2\"><font><sz val=\"11\"/><name val=\"Calibri\"/></font><font><b/><sz val=\"11\"/><name val=\"Calibri\"/></font></fonts><fills count=\"1\"><fill><patternFill patternType=\"none\"/></fill></fills><borders count=\"1\"><border/></borders><cellStyleXfs count=\"1\"><xf/></cellStyleXfs><cellXfs count=\"2\"><xf xfId=\"0\"/><xf xfId=\"0\" fontId=\"1\" applyFont=\"1\"/></cellXfs></styleSheet>");
        $z->addFromString('xl/worksheets/sheet1.xml', $h."<worksheet xmlns=\"$n\"><sheetFormatPr defaultRowHeight=\"15\"/><cols><col min=\"1\" max=\"40\" width=\"20\" customWidth=\"1\"/></cols><sheetData>$s</sheetData></worksheet>");
        $z->close();
    }

    private static function kolom(int $i): string
    {
        $s = '';
        for ($i++; $i > 0; $i = intdiv($i - 1, 26)) {
            $s = chr(65 + ($i - 1) % 26).$s;
        }

        return $s;
    }

    /** Mencegah formula injection pada CSV yang dibuka di Excel. */
    public static function amanCsv($v): string
    {
        $v = (string) $v;

        return $v !== '' && ! is_numeric($v) && in_array($v[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$v : $v;
    }
}
