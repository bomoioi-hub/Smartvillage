<?php

namespace Modules\Peringatan\Http;

use App\Http\Controllers\Controller;
use App\Modules\ModuleManager;
use App\Services\ResourceQuery;
use App\Support\Dokumen;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Peringatan\Services\InsidenService;
use Modules\Peringatan\Services\KomandoService;

class KomandoController extends Controller
{
    public function __construct(private KomandoService $s, private Tenancy $t) {}

    private function hari(Request $r): int { return (int) ($r->validate(['hari' => 'nullable|in:1,7,30,90,365'])['hari'] ?? 30); }

    public function index(Request $r)
    {
        $this->izin('peringatan.insiden.laporan');

        return view('peringatan::komando', ['hari' => $h = $this->hari($r), 'i' => $this->s->isi($h), 'judul' => $this->s->judul()]);
    }

    public function data(Request $r)
    {
        $this->izin('peringatan.insiden.laporan');

        return response()->json($this->s->isi($this->hari($r)))->header('Cache-Control', 'no-store');
    }

    public function ekspor(Request $r, string $format)
    {
        $this->izin('peringatan.insiden.ekspor');
        $h = $this->hari($r);
        $i = $this->s->isi($h);

        return Dokumen::kirim($format, 'Ringkasan Pusat Komando', ['Masa' => "$h hari terakhir", 'Cakupan' => $this->s->judul()], [
            ['judul' => 'Ukuran', 'kolom' => ['Ukuran', 'Nilai'], 'baris' => array_map(fn ($x) => [$x[0], $x[1]], $i['ukuran'])],
            ['judul' => 'Insiden belum selesai', 'kolom' => ['Insiden', 'Desa', 'Tingkat', 'Status', 'Mulai', 'Simulasi'], 'baris' => array_map(fn ($x) => [$x['judul'], $x['desa'] ?? '-', $x['tingkat'], $x['status'], $x['mulai'], $x['simulasi'] ? 'Ya' : 'Tidak'], $i['insiden'])],
            ['judul' => 'Perlu ditindaklanjuti', 'kolom' => ['Pekerjaan', 'Jumlah'], 'baris' => array_map(fn ($x) => [$x['label'], $x['jumlah']], $i['tindak'])],
            ['judul' => 'Keadaan objek pada peta', 'kolom' => ['Objek', 'Lapisan', 'Keadaan'], 'baris' => array_map(fn ($x) => [$x['properties']['nama'], $x['properties']['lapisan'], $x['properties']['keadaan']], $i['objek']['features'])],
        ], $this->t->active());
    }

    public function status(Request $r, int $id, InsidenService $s, ResourceQuery $rq, ModuleManager $mm)
    {
        $this->izin('peringatan.insiden.verifikasi');
        $d = $r->validate(['status' => 'required|in:diterima,ditangani,selesai', 'catatan' => 'required|string|min:3|max:2000']);
        $i = $rq->for($mm->resource('peringatan.insiden'))->findOrFail($id);
        $this->t->runAs($i->village_id, fn () => $s->ubah($i, $d['status'], $d['catatan']));

        return back()->with('sukses', 'Status insiden diperbarui.');
    }
}
