<?php

namespace App\Http\Controllers;

use App\Models\Village;
use App\Modules\Field;
use App\Modules\ModuleManager;
use App\Services\AuditService;
use App\Services\ResourceQuery;
use App\Support\Format;
use App\Support\Tenancy;
use App\Support\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    private const MAKS = 5000;
    private const MAKS_PDF = 1000;

    public function __construct(private ModuleManager $mm, private ResourceQuery $rq, private Tenancy $t) {}

    public function index()
    {
        $daftar = [];
        foreach ($this->mm->resources() as $r) {
            if (! $r->hidden() && $r->can('laporan') && $this->mm->enabled($r->module)) {
                $daftar[$r->module][] = $r;
            }
        }

        return view('laporan.index', ['daftar' => $daftar, 'mm' => $this->mm]);
    }

    public function show(Request $req, string $modul, string $res)
    {
        $r = $this->mm->resource("$modul.$res");
        abort_if($r->hidden(), 404);
        abort_unless($r->can('laporan'), 403);
        $req->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date|after_or_equal:dari', 'format' => 'nullable|in:pdf,xlsx,csv,cetak', 'periode' => 'nullable|in:bulan,tahun']);
        if ($req->periode) {
            $req->merge(['dari' => now()->{'startOf'.($req->periode === 'bulan' ? 'Month' : 'Year')}()->toDateString(), 'sampai' => now()->toDateString()]);
        }
        $fmt = $req->input('format');
        abort_if($fmt && $fmt !== 'cetak' && ! $r->can('ekspor'), 403, 'Anda tidak memiliki izin ekspor.');
        $q = $this->rq->filter($this->rq->for($r), $r, $req);
        $jumlah = (clone $q)->count();
        $batas = $fmt === 'pdf' ? self::MAKS_PDF : self::MAKS;
        $kolom = $r->exportFields();
        $lintas = $r->tenant() && ! $this->t->activeId();
        $rekap = $this->rekap(clone $q, $r);
        $data = $q->with(array_map(fn ($f) => $f->relation(), array_values($r->foreign())))->orderBy($r->key.'.'.($r->dateField() ?? 'id'))->limit($fmt ? $batas : 200)->get();
        $sel = fn ($m, Field $f, bool $mentah = false) => $f->is('fk') ? ($m->{$f->relation()}?->judul() ?? '-')
            : ($mentah && $f->is('int', 'dec', 'dec4', 'qty', 'money') && $m->{$f->name} !== null ? $m->{$f->name} + 0 : $f->display($m->{$f->name}));
        $info = $this->kepala($r, $req) + ['jumlah' => $jumlah, 'terpotong' => $jumlah > $data->count(), 'batas' => $fmt ? $batas : 200];
        if ($fmt) {
            app(AuditService::class)->catat('ekspor', $r->id, null, ['format' => $fmt, 'baris' => $data->count()], $this->t->activeId());
        }
        $nama = Str::slug('laporan-'.$r->label().'-'.now()->format('Ymd-Hi'));
        if ($fmt === 'xlsx' || $fmt === 'csv') {
            $baris = array_map(fn ($k, $v) => [$k, $v], array_keys($info['meta']), array_values($info['meta']));
            if ($info['terpotong']) {
                $baris[] = ['Catatan', "Hanya $batas baris pertama dari $jumlah. Persempit filter untuk data lengkap."];
            }
            $baris[] = [];
            $judul = count($baris);
            $baris[] = array_merge($lintas ? ['Desa'] : [], array_map(fn ($f) => $f->label, array_values($kolom)));
            foreach ($data as $m) {
                $baris[] = array_merge($lintas ? [$m->village?->name] : [], array_map(fn ($f) => $sel($m, $f, true), array_values($kolom)));
            }
            $tmp = tempnam(sys_get_temp_dir(), 'lap');
            if ($fmt === 'xlsx') {
                Xlsx::tulis($tmp, $r->label(), $baris, [0, $judul]);
            } else {
                $h = fopen($tmp, 'w');
                fwrite($h, "\xEF\xBB\xBF");
                foreach ($baris as $b) {
                    fputcsv($h, array_map(Xlsx::amanCsv(...), $b), ';', '"', '');
                }
                fclose($h);
            }

            return response()->download($tmp, "$nama.$fmt", ['Content-Type' => $fmt === 'csv' ? 'text/csv; charset=UTF-8' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])->deleteFileAfterSend();
        }
        $v = compact('r', 'kolom', 'data', 'info', 'rekap', 'sel', 'lintas');
        if ($fmt === 'pdf') {
            return Pdf::loadView('laporan.dokumen', $v + ['pdf' => true])->setPaper('a4', count($kolom) > 6 ? 'landscape' : 'portrait')->download("$nama.pdf");
        }
        if ($fmt === 'cetak') {
            return view('laporan.dokumen', $v + ['pdf' => false]);
        }

        return view('laporan.show', $v + ['opsi' => array_map(fn ($f) => $f->is('fk') ? $this->rq->options($f) : [], $r->filterFields())]);
    }

    private function rekap($q, $r): array
    {
        $q = $q->toBase();
        $total = [];
        foreach ($r->exportFields() as $n => $f) {
            if ($f->is('qty', 'money') || ($f->is('int') && preg_match('/jumlah|porsi|siswa|penerima|laki|perempuan/', $n))) {
                if (! str_contains($n, 'harga') && $n !== 'saldo') {
                    $total[$f->label] = $f->display((clone $q)->sum($r->key.'.'.$n));
                }
            }
        }
        $kel = null;
        foreach ($r->filterFields() as $n => $f) {
            if ($f->is('enum')) {
                $kel = ['label' => $f->label, 'data' => (clone $q)->selectRaw("{$r->key}.$n k, count(*) n")->groupBy('k')->pluck('n', 'k')->mapWithKeys(fn ($v, $k) => [Field::optionLabel($k) => $v])->all()];
                break;
            }
        }
        $bulan = null;
        if ($d = $r->dateField()) {
            $bulan = (clone $q)->selectRaw("date_format({$r->key}.$d, '%Y-%m') k, count(*) n")->groupBy('k')->orderBy('k')->pluck('n', 'k')->filter(fn ($v, $k) => $k)->take(-24)->all();
        }

        return ['total' => $total, 'kelompok' => $kel, 'bulan' => $bulan];
    }

    private function kepala($r, Request $req): array
    {
        $v = $this->t->active();
        $sil = $v ? $v->region->silsilah() : (auth()->user()->region?->silsilah() ?? []);
        $periode = $req->filled('dari') || $req->filled('sampai') ? Format::tanggal($req->dari).' s.d. '.($req->sampai ? Format::tanggal($req->sampai) : 'sekarang') : 'Seluruh periode';
        $filter = collect($r->filterFields())->filter(fn ($f, $n) => $req->filled($n))->map(fn ($f, $n) => $f->label.': '.($f->is('fk') ? '#'.$req->input($n) : Field::optionLabel((string) $req->input($n))))->implode(', ');

        return ['desa' => $v, 'meta' => array_filter([
            'Judul' => 'Laporan '.$r->label(), 'Desa' => $v?->name ?? 'Konsolidasi '.count($this->t->ids()).' desa', 'Kode Kemendagri' => $v?->region->code, 'Kecamatan' => $sil['kecamatan'] ?? null, 'Kabupaten' => $sil['kabupaten'] ?? null, 'Provinsi' => $sil['provinsi'] ?? null,
            'Periode' => $periode, 'Filter' => $filter, 'Tanggal cetak' => Format::waktu(now()), 'Dicetak oleh' => auth()->user()->name, 'Sumber data' => $r->mirror() ? 'OpenSID, disalin melalui sinkronisasi Smart Village AI' : 'Basis data Smart Village AI, modul '.$this->mm->get($r->module)['nama'],
        ])];
    }
}
