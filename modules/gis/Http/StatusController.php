<?php

namespace Modules\Gis\Http;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\Village;
use App\Modules\Field;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Indeks\Services\IndeksService;
use Modules\Peringkat\Services\PeringkatService;

/** Peta tematik status dan skor desa. Titik yang tampil adalah kantor desa, bukan rumah penduduk. */
class StatusController extends Controller
{
    public function __construct(private Tenancy $t, private PeringkatService $p) {}

    public function __invoke(Request $r)
    {
        $this->izin('gis.objek_peta.lihat');
        $this->izin('peringkat.village_rankings.lihat');
        $met = $this->p->metodologi();
        $d = $r->validate(['metodologi' => 'nullable|in:'.implode(',', array_keys($met)), 'jenis' => 'nullable|in:resmi,internal', 'tahun' => 'nullable|integer|between:2016,2100', 'wilayah' => ['nullable', 'regex:/^\d{2}(\.\d{2}(\.\d{2}(\.\d{4})?)?)?$/'], 'status' => 'nullable|in:'.implode(',', IndeksService::STATUS).',tanpa_data', 'bagian' => 'nullable|integer', 'min' => 'nullable|numeric|min:0', 'maks' => 'nullable|numeric|min:0']);
        $m = $d['metodologi'] ?? array_key_first($met);
        $j = str_starts_with($m, 'mutu') ? 'internal' : ($d['jenis'] ?? ($this->p->tahun($m, 'resmi') ? 'resmi' : 'internal'));
        $tahun = $this->p->tahun($m, $j);
        $th = (int) ($d['tahun'] ?? $tahun[0] ?? now()->year);
        $bagian = $this->p->bagian($m);
        $bg = isset($d['bagian'], $bagian[$d['bagian']]) ? (int) $d['bagian'] : null;
        $n = collect($this->p->hitung(['metodologi' => $m, 'jenis' => $j, 'tahun' => $th, 'tingkat' => 'nasional', 'bagian' => $bg])['baris'])->keyBy('desa_id');
        $desa = Village::with('region')->whereIn('id', $this->t->accessible())->where('active', true)->orderBy('name')->get();
        $skala = str_contains($m, 'IDM') ? 1 : 100;
        $w = $d['wilayah'] ?? null;
        $hasil = $desa->filter(fn ($v) => ! $w || $v->region->code === $w || str_starts_with($v->region->code, "$w."))->map(fn ($v) => ['id' => $v->id, 'nama' => $v->name, 'kode' => $v->region->code, 'lat' => $v->lat, 'lng' => $v->lng, 'skor' => $n[$v->id]['skor'] ?? null, 'status' => $n[$v->id]['status'] ?? null])
            ->map(fn ($x) => $x + ['kelas' => self::kelas($x['skor'], $x['status'], $skala)])
            ->filter(fn ($x) => (! isset($d['min']) || ($x['skor'] !== null && $x['skor'] >= $d['min'])) && (! isset($d['maks']) || ($x['skor'] !== null && $x['skor'] <= $d['maks'])) && (! isset($d['status']) || ($d['status'] === 'tanpa_data' ? $x['skor'] === null : $x['status'] === $d['status'])))->values();
        $jalur = $desa->flatMap(fn ($v) => array_filter(explode('/', $v->region->path)))->unique();

        return view('gis::status', ['hasil' => $hasil, 'f' => ['metodologi' => $m, 'jenis' => $j, 'tahun' => $th, 'bagian' => $bg] + $d, 'metodologi' => $met, 'bagian' => $bagian, 'tahun' => array_unique([...$tahun, $th]), 'wilayah' => Region::whereIn('id', $jalur)->whereIn('level', ['provinsi', 'kabupaten', 'kecamatan', 'desa'])->orderBy('code')->get(), 'label' => fn ($s) => Field::optionLabel($s)]);
    }

    /** Lima kelas warna: menurut status bila ada, selain itu menurut skor. */
    private static function kelas(?float $s, ?string $status, int $skala): int
    {
        if ($s === null) {
            return 0;
        }
        $i = array_search($status, IndeksService::STATUS, true);

        return $i !== false ? 5 - $i : max(1, min(5, (int) floor($s / $skala * 5) + 1));
    }
}
