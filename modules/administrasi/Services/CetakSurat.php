<?php

namespace Modules\Administrasi\Services;

use App\Support\Qr;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Administrasi\Models\SuratDesa;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class CetakSurat
{
    public const CATATAN = 'Gambar tanda tangan dan kode QR pada surat ini bukan tanda tangan elektronik tersertifikasi. Keasliannya diperiksa melalui alamat pada kode QR.';

    public function __construct(private SuratService $s) {}

    private function data(SuratDesa $s): array
    {
        $isi = $s->isi_terbit ?: $this->s->susun($s);
        $v = $s->village;
        $url = isset($isi['token']) ? route('portal.surat.periksa', [$v->slug, $isi['token']]) : null;
        $ttd = ($isi['gambar_ttd'] ?? null) && Storage::disk('local')->exists($isi['gambar_ttd']) ? Storage::disk('local')->path($isi['gambar_ttd']) : null;
        $logo = $v->logo && Storage::disk('public')->exists($v->logo) ? Storage::disk('public')->path($v->logo) : null;

        return ['s' => $s, 'i' => $isi, 'v' => $v, 'url' => $url, 'ttd' => $ttd, 'logo' => $logo, 'catatan' => self::CATATAN];
    }

    private function nama(SuratDesa $s, string $e): string { return Str::slug($s->jenisSurat->nama.' '.$s->nomor_surat).".$e"; }

    public function pratinjau(SuratDesa $s) { return view('administrasi::cetak', $this->data($s) + ['pdf' => false]); }

    public function pdf(SuratDesa $s) { return Pdf::loadView('administrasi::cetak', $this->data($s) + ['pdf' => true])->setPaper('a4')->download($this->nama($s, 'pdf')); }

    public function docx(SuratDesa $s)
    {
        $d = $this->data($s);
        $i = $d['i'];
        \PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true);
        $w = new PhpWord;
        $w->setDefaultFontName('Times New Roman');
        $w->setDefaultFontSize(12);
        $b = $w->addSection(['paperSize' => 'A4', 'marginTop' => 900, 'marginBottom' => 900, 'marginLeft' => 1400, 'marginRight' => 1200]);
        $t = ['alignment' => 'center', 'spaceAfter' => 0];
        $kop = $b->addTable()->addRow();
        $sel = $kop->addCell(1300);
        $d['logo'] && $sel->addImage($d['logo'], ['height' => 56]);
        $sel = $kop->addCell(7900);
        foreach ([['PEMERINTAH '.Str::upper($i['kabupaten']), 12], ['KECAMATAN '.Str::upper($i['kecamatan']), 12], ['DESA '.Str::upper($i['desa']), 15]] as [$x, $u]) {
            $sel->addText($x, ['bold' => true, 'size' => $u], $t);
        }
        $sel->addText(implode(' | ', array_filter([$d['v']->address, $d['v']->phone, $d['v']->email])), ['size' => 9], $t);
        $b->addText('', [], ['borderBottomSize' => 12, 'borderBottomColor' => '000000', 'spaceAfter' => 200]);
        $b->addText(Str::upper($i['judul']), ['bold' => true, 'underline' => 'single', 'size' => 13], $t);
        $b->addText('Nomor: '.$s->nomor_surat, [], ['alignment' => 'center', 'spaceAfter' => 240]);
        foreach ($i['baris'] as $x) {
            if (isset($x['tabel'])) {
                $tb = $b->addTable();
                foreach ($x['tabel'] as $k => $n) {
                    $r = $tb->addRow();
                    $r->addCell(2800)->addText($k, [], ['spaceAfter' => 30]);
                    $r->addCell(300)->addText(':', [], ['spaceAfter' => 30]);
                    $r->addCell(6100)->addText($n, [], ['spaceAfter' => 30]);
                }
                $b->addTextBreak();
            } else {
                $b->addText($x['teks'], [], ['alignment' => 'both', 'spaceAfter' => 160, 'indentation' => ['firstLine' => 560]]);
            }
        }
        $s->berlaku_sampai && $b->addText('Surat ini berlaku sampai '.\App\Support\Format::tanggal($s->berlaku_sampai).'.', [], ['alignment' => 'both', 'spaceAfter' => 160, 'indentation' => ['firstLine' => 560]]);
        $r = $b->addTable()->addRow();
        $kiri = $r->addCell(4600);
        $tmp = null;
        if ($d['url']) {
            $tmp = tempnam(sys_get_temp_dir(), 'qr').'.png';
            file_put_contents($tmp, base64_decode(Str::after(Qr::png($d['url'], 4), 'base64,')));
            $kiri->addImage($tmp, ['width' => 80]);
            $kiri->addText('Pindai untuk memeriksa keaslian', ['size' => 8]);
        }
        $kanan = $r->addCell(4600);
        $kanan->addText($i['desa'].', '.$i['tanggal'], [], $t);
        $kanan->addText($i['jabatan'], [], $t);
        $d['ttd'] ? $kanan->addImage($d['ttd'], ['height' => 55, 'alignment' => 'center']) : $kanan->addTextBreak(3);
        $kanan->addText($i['penandatangan'], ['bold' => true, 'underline' => 'single'], $t);
        $i['nip'] && $kanan->addText('NIP '.$i['nip'], [], $t);
        $b->addText(self::CATATAN, ['size' => 8, 'color' => '555555'], ['spaceBefore' => 240]);
        $f = tempnam(sys_get_temp_dir(), 'srt');
        IOFactory::createWriter($w, 'Word2007')->save($f);
        $tmp && @unlink($tmp);

        return response()->download($f, $this->nama($s, 'docx'), ['Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])->deleteFileAfterSend();
    }
}
