<?php

namespace Modules\Kualitas\Http;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Models\KasusData;
use Modules\Kualitas\Models\NilaiMutu;
use Modules\Kualitas\Models\TemuanMutu;
use Modules\Kualitas\Services\MutuService;

class MutuController extends Controller
{
    public function __construct(private Tenancy $t, private MutuService $s, private AuditService $audit) {}

    public function index(Request $r)
    {
        $this->izin('kualitas.nilai_mutu.lihat');
        $v = $this->t->active();
        $tingkat = in_array($r->input('tingkat'), ['dusun', 'rw', 'rt', 'keluarga'], true) ? $r->input('tingkat') : 'dusun';
        $n = fn ($c) => NilaiMutu::where('cakupan', $c);

        return view('kualitas::index', [
            'desa' => $v, 'tingkat' => $tingkat, 'bobot' => MutuService::bobot(), 'penduduk' => Penduduk::count(),
            'nilai' => $v ? $n('desa')->orderByDesc('periode')->first() : null,
            'tren' => $v ? $n('desa')->orderBy('periode')->limit(24)->get(['periode', 'skor']) : collect(),
            'rinci' => $v ? $n($tingkat)->orderBy('skor')->paginate(25)->withQueryString() : null,
            'kelas' => $n('individu')->selectRaw('kelas, count(*) n')->groupBy('kelas')->pluck('n', 'kelas'),
            'temuan' => TemuanMutu::selectRaw('jenis_kasus, tingkat, count(*) n')->groupBy('jenis_kasus', 'tingkat')->orderByDesc('n')->get(),
            'kasus' => KasusData::selectRaw('status, count(*) n')->groupBy('status')->pluck('n', 'status'),
            'lewat' => KasusData::whereNotIn('status', ['resolved', 'closed'])->where('tenggat', '<', now()->toDateString())->count(),
            'wilayah' => $v ? [] : $this->s->wilayah($this->t->ids()),
        ]);
    }

    public function hitung()
    {
        $this->izin('kualitas.nilai_mutu.edit');
        $id = $this->t->activeId();
        if (! $id) {
            return back()->with('peringatan', 'Pilih satu desa pada bilah atas sebelum menghitung.');
        }
        set_time_limit(300);
        $h = $this->s->hitung($id);
        $this->audit->catat('hitung_mutu', 'kualitas.nilai_mutu', null, $h, $id);

        return back()->with('sukses', "{$h['penduduk']} penduduk dinilai, {$h['temuan']} temuan, {$h['duplikat']} pasangan diduga duplikat.");
    }

    public function bobot(Request $r)
    {
        $this->izin('sistem.pengaturan.edit');
        $d = $r->validate(array_fill_keys(array_map(fn ($k) => "bobot.$k", array_keys(MutuService::BOBOT)), 'required|integer|between:0,100'))['bobot'];
        if (array_sum($d) !== 100) {
            return back()->withErrors(['bobot' => 'Jumlah bobot harus tepat 100. Saat ini '.array_sum($d).'.'])->withInput();
        }
        $b = array_map(intval(...), array_replace(MutuService::BOBOT, $d));
        Pengaturan::updateOrCreate(['kunci' => 'bobot_mutu'], ['nilai' => json_encode($b)]);
        $this->audit->catat('edit', 'pengaturan.bobot_mutu', null, $b);

        return back()->with('sukses', 'Bobot tersimpan dan berlaku mulai perhitungan berikutnya.');
    }
}
