<?php

namespace Modules\Peringkat\Http;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Services\AuditService;
use App\Support\Dokumen;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Peringkat\Models\VillageRankings;
use Modules\Peringkat\Models\VillageRankingScopes;
use Modules\Peringkat\Models\VillageRankingSnapshots;
use Modules\Peringkat\Services\PeringkatService as S;

class PeringkatController extends Controller
{
    public function __construct(private Tenancy $t, private S $s) {}

    public function index(Request $r)
    {
        $this->izin('peringkat.village_rankings.lihat');
        [$p, $tahun] = $this->pilihan($r);
        $h = $p['tahun'] ? $this->s->hitung($p) : ['baris' => [], 'populasi' => 0, 'terdaftar' => null, 'rata' => null, 'wilayah' => null];
        $lihat = $this->batasi($h, $p['jenis']);
        if ($f = $r->input('format')) {
            $this->izin('peringkat.village_rankings.ekspor');

            return Dokumen::kirim($f, 'Pemeringkatan Desa', ['Wilayah' => $h['wilayah'] ?? 'Nasional', 'Tahun' => (string) $p['tahun'], 'Papan' => S::PAPAN[$p['papan']], 'Metodologi' => $this->s->metodologi()[$p['metodologi']].($p['bagian'] ? ', '.$this->s->bagian($p['metodologi'])[$p['bagian']] : ''), 'Jenis skor' => $p['jenis'] === 'resmi' ? 'Resmi' : 'Internal, bukan skor resmi pemerintah', 'Populasi pembanding' => $h['populasi'].' desa', 'Status verifikasi' => 'Hanya nilai terverifikasi', 'Sumber data' => 'Riwayat penilaian pada aplikasi'],
                [['kolom' => ['Peringkat', 'Kode', 'Desa', 'Skor', 'Status', 'Perubahan skor', 'Perubahan peringkat', 'Sumber'], 'baris' => array_map(fn ($b) => [$b['peringkat'], $b['kode'], $b['desa'], $b['skor'], $b['status'] ? \App\Modules\Field::optionLabel($b['status']) : null, $b['selisih'], $b['naik'], $b['sumber']], $lihat)]], $this->t->active(), count($lihat) < count($h['baris']) ? 'Skor internal desa di luar kewenangan tidak dicantumkan.' : null);
        }

        return view('peringkat::index', ['p' => $p, 'h' => $h, 'baris' => $lihat, 'tahun' => $tahun, 'metodologi' => $this->s->metodologi(), 'bagian' => $this->s->bagian($p['metodologi']), 'desa' => $d = $this->t->active(), 'posisi' => $d && $p['tahun'] ? $this->s->posisi($d, $p) : null, 'wilayah' => $this->wilayah(), 'kelompok' => VillageRankingScopes::orderBy('nama')->get(), 'hasil' => VillageRankingSnapshots::latest('id')->limit(10)->get()]);
    }

    public function simpan(Request $r)
    {
        $this->izin('peringkat.village_ranking_snapshots.tambah');
        [$p] = $this->pilihan($r);
        abort_unless($p['tahun'], 422);
        $m = $this->s->simpan($p);

        return redirect()->route('peringkat.hasil', $m->id)->with('sukses', 'Hasil pemeringkatan disimpan.');
    }

    public function hasil(int $id)
    {
        $this->izin('peringkat.village_rankings.lihat');
        $m = VillageRankingSnapshots::findOrFail($id);
        $buka = $m->jenis_skor === 'resmi' || $m->diterbitkan;
        $ids = $this->t->accessible();
        $q = fn () => VillageRankings::with('village:id,name')->where('snapshot_id', $id)->when(! $buka, fn ($x) => $x->whereIn('village_id', $ids))->orderBy('peringkat')->orderBy('village_id')->paginate(50);

        return view('peringkat::hasil', ['m' => $m, 'daftar' => $this->t->system($q), 'buka' => $buka]);
    }

    public function terbit(int $id, AuditService $audit)
    {
        $this->izin('peringkat.village_ranking_snapshots.setujui');
        $m = VillageRankingSnapshots::findOrFail($id);
        $m->update(['diterbitkan' => ! $m->diterbitkan]);
        $audit->catat($m->diterbitkan ? 'terbitkan' : 'tarik', 'peringkat.village_ranking_snapshots', $id, ['nama' => $m->nama]);

        return back()->with('sukses', $m->diterbitkan ? 'Hasil diterbitkan kepada seluruh pengguna.' : 'Penerbitan ditarik.');
    }

    /** Skor internal desa di luar kewenangan tidak pernah dikirim ke peramban. */
    private function batasi(array $h, string $jenis): array
    {
        if ($jenis === 'resmi') {
            return $h['baris'];
        }
        $ids = array_flip($this->t->accessible());

        return array_values(array_filter($h['baris'], fn ($b) => isset($ids[$b['desa_id']])));
    }

    private function pilihan(Request $r): array
    {
        $met = $this->s->metodologi();
        $d = $r->validate(['metodologi' => 'nullable|string|in:'.implode(',', array_keys($met)), 'jenis' => 'nullable|in:resmi,internal', 'tahun' => 'nullable|integer|between:2016,2100', 'lingkup' => ['nullable', 'string', 'regex:/^(nasional|(provinsi|kabupaten|kecamatan|kawasan|kelompok):[0-9.]{1,13})$/'], 'papan' => 'nullable|in:'.implode(',', array_keys(S::PAPAN)), 'bagian' => 'nullable|integer', 'semester' => 'nullable|in:1,2', 'format' => 'nullable|in:'.implode(',', Dokumen::FORMAT)]);
        $m = $d['metodologi'] ?? array_key_first($met);
        $jenis = str_starts_with($m, 'mutu') ? 'internal' : ($d['jenis'] ?? null);
        $jenis ??= $this->s->tahun($m, 'resmi') ? 'resmi' : 'internal';
        $tahun = $this->s->tahun($m, $jenis);
        $l = explode(':', $d['lingkup'] ?? 'nasional');
        $b = isset($d['bagian']) && isset($this->s->bagian($m)[$d['bagian']]) ? (int) $d['bagian'] : null;

        return [['metodologi' => $m, 'jenis' => $jenis, 'tahun' => (int) ($d['tahun'] ?? $tahun[0] ?? 0), 'tingkat' => $l[0], 'wilayah' => $l[1] ?? null, 'papan' => $d['papan'] ?? 'skor', 'bagian' => $b, 'semester' => $d['semester'] ?? null], $tahun];
    }

    /** Wilayah yang memiliki desa terdaftar pada aplikasi, untuk pilihan lingkup. */
    private function wilayah(): array
    {
        $id = \Illuminate\Support\Facades\DB::table('villages')->join('regions', 'regions.id', '=', 'villages.region_id')->where('villages.active', true)->pluck('regions.path')->flatMap(fn ($p) => array_filter(explode('/', $p)))->unique();

        return Region::whereIn('id', $id)->whereIn('level', ['provinsi', 'kabupaten', 'kecamatan'])->orderBy('code')->get()->groupBy('level')->map(fn ($g) => $g->mapWithKeys(fn ($x) => [$x->level.':'.$x->code => $x->sebutan()]))->all();
    }
}
