<?php

namespace Modules\Ai\Http;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Ai\Models\HasilAi;
use Modules\Ai\Services\AnalitikService;
use Modules\Ai\Services\AsistenService;

class AiController extends Controller
{
    public function __construct(private AnalitikService $a, private AsistenService $s) {}

    private function daftar(): array { return array_filter(AnalitikService::JENIS, fn ($j) => auth()->user()->punyaIzin($j[1].'.lihat')); }

    public function index(Request $r)
    {
        $this->izin('ai.hasil_ai.lihat');
        $jenis = $this->daftar();
        $akhir = [];
        foreach (array_keys($jenis) as $j) {
            $akhir[$j] = HasilAi::where('jenis', $j)->latest('id')->first();
        }

        return view('ai::index', ['jenis' => $jenis, 'akhir' => $akhir, 'aktif' => $this->a->aktif(), 'rekomendasi' => $this->a->rekomendasi(), 'ringkasan' => $this->s->ringkasan(), 'neraca' => auth()->user()->punyaIzin('food-security.kebutuhan_pangan.lihat') ? $this->a->neracaPangan() : null]);
    }

    public function jalankan(string $jenis)
    {
        $this->izin('ai.hasil_ai.lihat');
        abort_unless(isset($this->daftar()[$jenis]), 403);
        abort_unless(app(\App\Support\Tenancy::class)->activeId(), 422, 'Pilih satu desa untuk menjalankan analisis.');
        $h = $this->a->jalankan($jenis);

        return redirect(route('ai.index').'#'.$jenis)->with($h->status === 'berhasil' ? 'sukses' : 'peringatan', $h->status === 'berhasil' ? $h->judul.' selesai.' : $h->hasil['pesan']);
    }

    /** Kartu dan pemantauan model. */
    public function model()
    {
        $this->izin('ai.hasil_ai.lihat');
        $o = [];
        $satu = app(\App\Support\Tenancy::class)->activeId();
        foreach ($this->daftar() as $k => $j) {
            $r = HasilAi::where('jenis', $k)->where('status', 'berhasil')->latest('id')->limit(12)->get();
            $o[$k] = ['judul' => $j[0], 'sumber' => $j[3], 'kartu' => AnalitikService::kartu($k), 'riwayat' => $r, 'kenyataan' => $satu ? $r->map(fn ($h) => $this->a->kenyataan($h))->filter()->first() : null];
        }

        return view('ai::model', ['model' => $o]);
    }

    public function chat() { return view('ai::chat'); }

    public function tanya(Request $r)
    {
        return response()->json($this->s->jawab($r->validate(['tanya' => 'required|string|min:3|max:500'])['tanya']));
    }
}
