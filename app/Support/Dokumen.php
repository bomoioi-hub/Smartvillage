<?php

namespace App\Support;

use App\Models\Village;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

/** Keluaran PDF, Excel, CSV, dan cetak untuk laporan khusus. Bagian: [['judul' => ?, 'kolom' => [...], 'baris' => [[...]]]] */
class Dokumen
{
    public const FORMAT = ['pdf', 'xlsx', 'csv', 'cetak'];

    /** @param array<string,?string> $meta */
    public static function kirim(string $format, string $judul, array $meta, array $bagian, ?Village $desa = null, ?string $catatan = null)
    {
        abort_unless(in_array($format, self::FORMAT, true), 404);
        $sil = $desa ? $desa->region->silsilah() : [];
        $meta = array_filter(['Judul' => $judul, 'Desa' => $desa?->name ?? 'Beberapa desa', 'Kode Kemendagri' => $desa?->region->code, 'Kecamatan' => $sil['kecamatan'] ?? null, 'Kabupaten' => $sil['kabupaten'] ?? null, 'Provinsi' => $sil['provinsi'] ?? null] + $meta + ['Tanggal cetak' => Format::waktu(now()), 'Petugas' => auth()->user()->name ?? 'Sistem'], fn ($v) => filled($v));
        app(AuditService::class)->catat('ekspor', 'laporan.'.Str::slug($judul), null, ['format' => $format, 'baris' => array_sum(array_map(fn ($b) => count($b['baris']), $bagian))], $desa?->id);
        $nama = Str::slug($judul.($desa ? ' '.$desa->name : '').'-'.now()->format('Ymd-Hi'));
        if ($format === 'pdf' || $format === 'cetak') {
            $lebar = max([1, ...array_map(fn ($b) => count($b['kolom']), $bagian)]);
            $v = ['info' => ['desa' => $desa, 'meta' => $meta], 'bagian' => $bagian, 'lebar' => $lebar, 'catatan' => $catatan, 'pdf' => $format === 'pdf'];

            return $format === 'pdf' ? Pdf::loadView('laporan.umum', $v)->setPaper('a4', $lebar > 6 ? 'landscape' : 'portrait')->download("$nama.pdf") : view('laporan.umum', $v);
        }
        $baris = array_map(fn ($k, $v) => [$k, $v], array_keys($meta), array_values($meta));
        $baris[] = ['Aplikasi', config('app.name').' '.config('smartvillage.versi').', digagas oleh Universitas Sumatera Utara (USU)'];
        $catatan && $baris[] = ['Catatan', $catatan];
        $tebal = [0];
        foreach ($bagian as $b) {
            $baris[] = [];
            if ($b['judul'] ?? null) {
                $tebal[] = count($baris);
                $baris[] = [$b['judul']];
            }
            $tebal[] = count($baris);
            $baris[] = array_values($b['kolom']);
            array_push($baris, ...array_map(array_values(...), $b['baris']));
        }
        $tmp = tempnam(sys_get_temp_dir(), 'dok');
        if ($format === 'xlsx') {
            Xlsx::tulis($tmp, 'Laporan', $baris, $tebal);
        } else {
            $h = fopen($tmp, 'w');
            fwrite($h, "\xEF\xBB\xBF");
            foreach ($baris as $b) {
                fputcsv($h, array_map(Xlsx::amanCsv(...), $b), ';', '"', '');
            }
            fclose($h);
        }

        return response()->download($tmp, "$nama.$format", ['Content-Type' => $format === 'csv' ? 'text/csv; charset=UTF-8' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])->deleteFileAfterSend();
    }
}
