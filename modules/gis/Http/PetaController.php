<?php

namespace Modules\Gis\Http;

use App\Http\Controllers\Controller;
use App\Modules\Field;
use App\Modules\ModuleManager;
use App\Services\ResourceQuery;
use App\Support\GeoJsonRule;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Gis\Models\ObjekPeta;
use Modules\Gis\Services\FormatPeta;

class PetaController extends Controller
{
    public function __construct(private ModuleManager $mm, private ResourceQuery $rq, private Tenancy $t) {}

    public function peta()
    {
        $this->izin('gis.objek_peta.lihat');

        return view('gis::peta', ['desa' => $this->t->active()]);
    }

    /** Mengumpulkan objek peta dan titik lokasi dari semua modul yang boleh dilihat pengguna. */
    private function koleksi(): array
    {
        $f = [];
        foreach ($this->mm->resources() as $r) {
            if (! $r->hasMap() || ! $r->can('lihat') || ! $this->mm->enabled($r->module)) {
                continue;
            }
            foreach ($this->rq->for($r)->limit(3000)->get() as $m) {
                $g = $m->geometri ?? $m->batas ?? null;
                $g = $g ? json_decode($g, true) : ($m->lat !== null && $m->lng !== null ? ['type' => 'Point', 'coordinates' => [$m->lng, $m->lat]] : null);
                if ($g) {
                    $f[] = ['type' => 'Feature', 'geometry' => $g, 'properties' => ['nama' => $m->judul(), 'lapisan' => $r->id === 'gis.objek_peta' ? Field::optionLabel($m->lapisan) : $r->label(), 'warna' => $m->warna ?? null, 'luas_m2' => $m->luas_m2 ?? null, 'panjang_m' => $m->panjang_m ?? null, 'url' => route('resource.show', [$r->module, $r->key, $m->id])]];
                }
            }
        }

        return ['type' => 'FeatureCollection', 'features' => $f];
    }

    public function data()
    {
        $this->izin('gis.objek_peta.lihat');

        return response()->json($this->koleksi());
    }

    public function ekspor(Request $q)
    {
        $this->izin('gis.objek_peta.ekspor');
        $f = $q->validate(['format' => 'nullable|in:geojson,kml,csv'])['format'] ?? 'geojson';
        if ($f !== 'geojson') {
            return response($f === 'kml' ? FormatPeta::keKml($this->koleksi()) : FormatPeta::keCsv($this->koleksi()), 200, ['Content-Disposition' => "attachment; filename=\"peta-desa.$f\"", 'Content-Type' => $f === 'kml' ? 'application/vnd.google-earth.kml+xml' : 'text/csv; charset=utf-8']);
        }

        return response()->json($this->koleksi(), 200, ['Content-Disposition' => 'attachment; filename="peta-desa.geojson"', 'Content-Type' => 'application/geo+json'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    public function simpan(Request $r)
    {
        $this->izin('gis.objek_peta.tambah');
        $lap = $this->mm->resource('gis.objek_peta')->fields['lapisan']->options;
        $d = $r->validate(['nama' => 'required|string|max:190', 'lapisan' => 'required|in:'.implode(',', $lap), 'geometri' => ['required', new GeoJsonRule], 'warna' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'], 'keterangan' => 'nullable|string|max:2000']);

        return response()->json(['id' => ObjekPeta::create($d + ['warna' => '#0f766e'])->id], 201);
    }

    public function impor(Request $r)
    {
        $this->izin('gis.objek_peta.tambah');
        $lap = $this->mm->resource('gis.objek_peta')->fields['lapisan']->options;
        $r->validate(['berkas' => 'required|file|max:5120|extensions:json,geojson,kml,csv', 'lapisan' => 'required|in:'.implode(',', $lap)]);
        $ext = strtolower($r->file('berkas')->getClientOriginalExtension());
        try {
            $j = match ($ext) { 'kml' => ['type' => 'FeatureCollection', 'features' => FormatPeta::dariKml($r->file('berkas')->get())], 'csv' => ['type' => 'FeatureCollection', 'features' => FormatPeta::dariCsv($r->file('berkas')->get())], default => json_decode($r->file('berkas')->get(), true) };
        } catch (\RuntimeException $e) {
            throw ValidationException::withMessages(['berkas' => $e->getMessage()]);
        }
        $fitur = ($j['type'] ?? '') === 'FeatureCollection' ? ($j['features'] ?? []) : (($j['type'] ?? '') === 'Feature' ? [$j] : null);
        if (! is_array($fitur) || ! $fitur || count($fitur) > 2000) {
            throw ValidationException::withMessages(['berkas' => 'Berkas harus berupa GeoJSON, KML, atau CSV berisi 1 sampai 2.000 objek.']);
        }
        $n = DB::connection('operations')->transaction(function () use ($fitur, $r, $lap) {
            foreach ($fitur as $i => $f) {
                $geo = json_encode($f['geometry'] ?? null);
                validator(['berkas' => $geo], ['berkas' => new GeoJsonRule], [], ['berkas' => 'objek ke-'.($i + 1)])->validate();
                $p = $f['properties'] ?? [];
                $nama = $p['nama'] ?? $p['name'] ?? $p['NAMOBJ'] ?? 'Objek '.($i + 1);
                ObjekPeta::create(['nama' => mb_substr((string) $nama, 0, 190), 'lapisan' => $r->lapisan, 'geometri' => $geo, 'warna' => '#0f766e']);
            }

            return count($fitur);
        });

        return back()->with('sukses', "$n objek diimpor.");
    }
}
