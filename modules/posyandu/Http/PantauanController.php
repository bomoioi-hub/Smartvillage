<?php

namespace Modules\Posyandu\Http;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Posyandu\Models\Balita;
use Modules\Posyandu\Models\PemeriksaanBalita;
use Modules\Posyandu\Services\AntropometriService;

class PantauanController extends Controller
{
    public function index(AuditService $audit, Tenancy $t)
    {
        $this->izin('posyandu.pemeriksaan_balita.lihat');
        // Hanya pemeriksaan terakhir setiap anak yang dihitung.
        $akhir = PemeriksaanBalita::whereRaw('not exists (select 1 from pemeriksaan_balita x where x.balita_id = pemeriksaan_balita.balita_id and x.deleted_at is null and (x.tanggal > pemeriksaan_balita.tanggal or (x.tanggal = pemeriksaan_balita.tanggal and x.id > pemeriksaan_balita.id)))')->get();
        $tinjau = PemeriksaanBalita::with('balita.posyandu')->where('perlu_tinjauan', true)->whereNull('ditinjau_oleh')->latest('tanggal')->limit(100)->get();
        $audit->catat('lihat_daftar', 'posyandu.pantauan', null, ['jumlah' => $tinjau->count()], $t->activeId());

        return view('posyandu::pantauan', ['tbu' => $akhir->whereNotNull('indikasi_tbu')->countBy('indikasi_tbu'), 'bbtb' => $akhir->whereNotNull('indikasi_bbtb')->countBy('indikasi_bbtb'), 'total' => $akhir->count(), 'balita' => Balita::count(), 'tinjau' => $tinjau]);
    }

    public function anak(int $id, AntropometriService $s, AuditService $audit)
    {
        $this->izin('posyandu.pemeriksaan_balita.lihat');
        $b = Balita::with('posyandu', 'daftarImunisasi')->findOrFail($id);
        $audit->catat('lihat', 'posyandu.balita', $id, null, $b->village_id);

        return view('posyandu::anak', ['b' => $b, 'p' => $b->daftarPemeriksaanBalita()->orderBy('tanggal')->get(), 'tbu' => $s->kurva('tbu', $b->jenis_kelamin), 'bbu' => $s->kurva('bbu', $b->jenis_kelamin)]);
    }

    public function tinjau(Request $r, int $id)
    {
        $this->izin('posyandu.pemeriksaan_balita.verifikasi');
        $d = $r->validate(['catatan_tinjauan' => 'required|string|max:2000']);
        $p = PemeriksaanBalita::findOrFail($id);
        app(Tenancy::class)->runAs($p->village_id, fn () => $p->forceFill($d + ['ditinjau_oleh' => auth()->id()])->save());

        return back()->with('sukses', 'Tinjauan tenaga kesehatan tersimpan.');
    }
}
