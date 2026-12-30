<?php

namespace Modules\Kualitas\Http;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Models\DugaanDuplikat;
use Modules\Kualitas\Models\KasusData;
use Modules\Kualitas\Services\KasusService;

class DuplikatController extends Controller
{
    public function __construct(private Tenancy $t, private AuditService $audit) {}

    public function index(Request $r)
    {
        $this->izin('kualitas.dugaan_duplikat.lihat');
        $q = DugaanDuplikat::with('pendudukA', 'pendudukB', 'village:id,name');
        foreach (['kategori', 'status'] as $k) {
            $r->filled($k) && is_string($r->$k) && $q->where($k, $r->$k);
        }
        $this->audit->catat('lihat_daftar', 'kualitas.dugaan_duplikat', null, null, $this->t->activeId());

        return view('kualitas::duplikat', ['daftar' => $q->orderByDesc('skor')->orderBy('id')->paginate(25)->withQueryString(), 'jumlah' => DugaanDuplikat::selectRaw('kategori, count(*) n')->groupBy('kategori')->pluck('n', 'kategori')]);
    }

    public function banding(int $id)
    {
        $this->izin('kualitas.dugaan_duplikat.lihat');
        $d = DugaanDuplikat::with('pendudukA.keluarga', 'pendudukB.keluarga')->findOrFail($id);
        $this->audit->catat('lihat', 'kualitas.dugaan_duplikat', $id, null, $d->village_id);

        return view('kualitas::banding', ['d' => $d, 'kasus' => KasusData::where('duplikat_id', $id)->get()]);
    }

    public function putuskan(Request $r, int $id, KasusService $s)
    {
        $this->izin('kualitas.dugaan_duplikat.verifikasi');
        $d = DugaanDuplikat::findOrFail($id);
        $v = $r->validate(['keputusan' => 'required|in:diperiksa,bukan_duplikat,koreksi_diajukan', 'catatan' => 'required|string|min:5|max:2000'], ['catatan.required' => 'Isi catatan pemeriksaan.']);
        abort_if($d->status === 'disetujui', 422, 'Dugaan ini sudah diputuskan.');
        $kasus = $this->t->runAs($d->village_id, function () use ($d, $v, $s) {
            $d->update(['status' => $v['keputusan'], 'catatan' => $v['catatan'], 'diperiksa_oleh' => auth()->user()->name, 'diperiksa_pada' => now()]);
            if ($v['keputusan'] === 'koreksi_diajukan' && ! KasusData::where('duplikat_id', $d->id)->where('status', '<>', 'closed')->exists()) {
                return $s->buat(['jenis' => 'nik_duplikat', 'prioritas' => $d->kategori === 'identik' ? 'mendesak' : 'tinggi', 'uraian' => $v['catatan'], 'penduduk_id' => $d->penduduk_b_id, 'duplikat_id' => $d->id]);
            }
        });

        return $kasus ? redirect()->route('resource.show', ['kualitas', 'kasus_data', $kasus->id])->with('sukses', "Kasus {$kasus->nomor} dibuka untuk koreksi.") : back()->with('sukses', 'Keputusan tersimpan.');
    }
}
