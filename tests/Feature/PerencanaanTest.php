<?php

namespace Tests\Feature;

use Modules\Indeks\Models\VillageIndexAssessments;
use Modules\Indeks\Models\VillageIndexDimensions;
use Modules\Indeks\Models\VillageIndexIndicators;
use Modules\Indeks\Models\VillageIndexVersions;
use Modules\Indeks\Services\IndeksService;
use Modules\Perencanaan\Models\VillageRecommendations;
use Modules\Perencanaan\Models\VillageScenarios;
use Modules\Perencanaan\Services\RekomendasiService;
use Modules\Perencanaan\Services\SimulasiService;
use Modules\Sdgs\Models\SdgsIndicators;
use Modules\Sdgs\Models\SdgsIndicatorVersions;
use Modules\Sdgs\Services\SdgsService;
use Tests\TestCase;

class PerencanaanTest extends TestCase
{
    private function indeks(int $skor): VillageIndexAssessments
    {
        return $this->di('a', function () use ($skor) {
            $v = VillageIndexVersions::where('kode', 'ID-2024')->first();
            $s = app(IndeksService::class);
            $a = $s->buat($v, 2026, 'internal', 'Data uji');
            $s->isi($a, VillageIndexIndicators::whereIn('dimension_id', VillageIndexDimensions::where('version_id', $v->id)->pluck('id'))->get()->mapWithKeys(fn ($b) => [$b->id => collect(array_keys($b->opsi))->sortBy(fn ($k) => abs($k - $skor))->first()])->all());

            return $a->fresh();
        });
    }

    public function test_simulasi_mencapai_status_sasaran_tanpa_mengubah_penilaian(): void
    {
        $a = $this->indeks(3);
        $this->superadminDi('a');
        $this->post('/perencanaan/simulasi', ['nama' => 'Menuju maju', 'acuan' => "indeks_desa:$a->id", 'jangka_tahun' => 3, 'status_target' => 'maju'])->assertSessionHasNoErrors()->assertRedirect();
        $s = $this->di('a', fn () => VillageScenarios::firstOrFail());
        $this->assertSame(['maju', $a->status_desa], [$s->status_akhir, $s->status_awal]);
        $this->assertGreaterThanOrEqual(69.35, (float) $s->nilai_akhir);
        $this->assertLessThan(69.35 + 4 * 100 / 635, (float) $s->nilai_akhir);
        $l = $this->di('a', fn () => app(SimulasiService::class)->lintasan($s));
        $this->assertSame([2026, 2027, 2028, 2029], array_column($l, 'tahun'));
        $this->assertEquals((float) $s->nilai_akhir, $l[3]['nilai']);
        $this->assertSame(array_column($l, 'nilai'), collect($l)->pluck('nilai')->sort()->values()->all());
        $this->get("/perencanaan/simulasi/$s->id")->assertOk()->assertSee('bukan perkiraan resmi');
        $this->get('/perencanaan/simulasi')->assertOk();
        $this->assertEquals($a->nilai, $this->di('a', fn () => VillageIndexAssessments::find($a->id)->nilai));
        $this->post('/perencanaan/simulasi', ['nama' => 'x', 'acuan' => "indeks_desa:$a->id", 'jangka_tahun' => 3, 'status_target' => $a->status_desa])->assertSessionHasErrors('status_target');
        $b = $this->di('a', fn () => array_key_first(app(SimulasiService::class)->butir($s)));
        $this->post("/perencanaan/simulasi/$s->id", ['tambah' => $b, 'tambah_nilai' => 7])->assertSessionHasErrors('nilai_target');
        $this->post("/perencanaan/simulasi/$s->id", ['b' => [$b => ['nilai_target' => 5, 'anggaran' => 1000000]]])->assertSessionHasNoErrors();
        $this->assertEquals(1000000, $this->di('a', fn () => VillageScenarios::find($s->id)->anggaran));
        $this->masuk('kepala_desa', 'b');
        $this->get("/perencanaan/simulasi/$s->id")->assertNotFound();
    }

    public function test_simulasi_idm_dan_sdgs(): void
    {
        [$i, $g, $n] = $this->di('a', function () {
            $v = VillageIndexVersions::where('kode', 'IDM-2016')->first();
            $a = app(IndeksService::class)->buat($v, 2024, 'internal', 'Uji');
            app(IndeksService::class)->isi($a, VillageIndexDimensions::where('version_id', $v->id)->pluck('id')->mapWithKeys(fn ($x, $k) => [$x => [0.7, 0.6, 0.65][$k]])->all());
            $p = SdgsIndicatorVersions::where('kode', 'SDGS-2020')->first();
            $s = app(SdgsService::class)->buat($p, 2026, 'internal', 'Uji');
            $x = SdgsIndicators::where('arah', 'naik')->first();
            app(SdgsService::class)->isi($s, [$x->id => ['nilai' => (float) $x->target / 4]]);
            $sim = app(SimulasiService::class);
            $i = $sim->buat('idm', $a->id, 'IDM', 5, 'maju');
            $g = $sim->buat('sdgs', $s->id, 'SDGs', 1, null);
            $sim->ubah($g, [$x->id => ['nilai_target' => (float) $x->target / 2]]);

            return [$i->fresh(), $g->fresh(), $sim->lintasan($i)];
        });
        $this->assertSame(['berkembang', 'maju'], [$i->status_awal, $i->status_akhir]);
        $this->assertCount(6, $n);
        $this->assertEqualsWithDelta(25, (float) $g->nilai_awal, 0.01);
        $this->assertEqualsWithDelta(50, (float) $g->nilai_akhir, 0.01);
    }

    public function test_rekomendasi_menyebut_dasar_dan_mempertahankan_keputusan(): void
    {
        $this->superadminDi('a');
        $this->post('/perencanaan/rekomendasi')->assertSessionHas('peringatan');
        $this->indeks(1);
        $this->post('/perencanaan/rekomendasi')->assertSessionHas('sukses');
        $r = $this->di('a', fn () => VillageRecommendations::orderBy('id')->get());
        $this->assertGreaterThan(5, $r->count());
        foreach (['alasan', 'sumber', 'nilai_kini', 'target', 'keyakinan', 'metode', 'perlu_verifikasi'] as $k) {
            $this->assertNotEmpty($r[0]->$k, $k);
        }
        $this->post("/perencanaan/rekomendasi/{$r[0]->id}", ['status' => 'ditolak'])->assertSessionHasErrors('tanggapan');
        $this->post("/perencanaan/rekomendasi/{$r[0]->id}", ['status' => 'diterima', 'tanggapan' => 'Masuk RKP'])->assertSessionHasNoErrors();
        $this->post('/perencanaan/rekomendasi');
        $this->assertSame([$r->count(), 'diterima'], $this->di('a', fn () => [VillageRecommendations::count(), VillageRecommendations::find($r[0]->id)->status]));
        $this->get('/perencanaan/rekomendasi')->assertOk()->assertSee('Masuk RKP');
        $this->assertStringContainsString('posyandu', RekomendasiService::program('Prevalensi stunting'));
        $this->masuk('masyarakat', 'a');
        $this->get('/perencanaan/rekomendasi')->assertForbidden();
    }
}
