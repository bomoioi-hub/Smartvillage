<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Sdgs\Models\SdgsAssessments as Nilai;
use Modules\Sdgs\Models\SdgsGoals;
use Modules\Sdgs\Models\SdgsIndicators;
use Modules\Sdgs\Models\SdgsIndicatorVersions as Versi;
use Modules\Sdgs\Services\SdgsService as S;
use Tests\TestCase;

class SdgsTest extends TestCase
{
    public function test_rumus_skor_indikator(): void
    {
        $this->assertEquals(50, S::skor('naik', 50, 100));
        $this->assertEquals(100, S::skor('naik', 150, 100));
        $this->assertEquals(75, S::skor('turun', 25, 0, 100));
        $this->assertEquals(100, S::skor('turun', 0, 0, 100));
        $this->assertNull(S::skor('turun', 12, 0, null));
        $this->assertNull(S::skor('naik', null, 100));
        $this->assertEquals(100, S::skor('ada', 1, 1));
        $this->assertEquals(0, S::skor('ada', 0, 1));
    }

    public function test_instrumen_18_tujuan_lama_dan_17_tujuan_terbaru_tersedia(): void
    {
        $n = fn ($k) => SdgsGoals::where('versi_id', Versi::where('kode', $k)->value('id'))->count();
        $this->assertSame([18, 17], [$n('SDGS-2020'), $n('SDGS-2025')]);
    }

    public function test_alur_penilaian_data_kosong_bukan_nol_bukti_dan_verifikasi(): void
    {
        Storage::fake('local');
        $v = Versi::where('kode', 'SDGS-2020')->firstOrFail();
        $this->superadminDi();
        $this->post('/sdgs/penilaian', ['versi_id' => $v->id, 'tahun' => 2026, 'jenis' => 'internal', 'sumber' => 'Uji'])->assertSessionHasNoErrors()->assertRedirect();
        $id = $this->di('a', fn () => Nilai::firstOrFail()->id);
        $g = SdgsGoals::where(['versi_id' => $v->id, 'nomor' => 1])->firstOrFail();
        $i = SdgsIndicators::where('goal_id', $g->id)->get();
        $naik = $i->first(fn ($x) => $x->arah === 'naik') ?? SdgsIndicators::where('arah', 'naik')->first();
        $this->post("/sdgs/penilaian/$id", ['i' => [$naik->id => ['nilai' => (float) $naik->target / 2, 'sumber' => 'Uji']]])->assertSessionHasNoErrors();
        $a = $this->di('a', fn () => Nilai::find($id));
        // Satu indikator terisi: skor 50, bukan terseret nol oleh indikator kosong, dan cakupannya kecil.
        $this->assertEqualsWithDelta(50, (float) $a->skor, 0.01);
        $this->assertLessThan(5, (float) $a->cakupan);
        $this->assertFalse((bool) $a->final);
        $this->post("/sdgs/penilaian/$id/bukti", ['indicator_id' => $naik->id, 'nama' => 'Berita acara', 'berkas' => UploadedFile::fake()->create('ba.pdf', 10, 'application/pdf')])->assertSessionHasNoErrors();
        $this->post("/sdgs/penilaian/$id/bukti", ['indicator_id' => $naik->id, 'nama' => 'x', 'berkas' => UploadedFile::fake()->create('x.php', 1, 'text/x-php')])->assertSessionHasErrors('berkas');
        foreach (['/sdgs', "/sdgs/penilaian/$id", '/sdgs/penilaian', '/sdgs/pemetaan'] as $u) {
            $this->get($u)->assertOk();
        }
        $b = $this->di('a', fn () => \Modules\Sdgs\Models\SdgsEvidence::firstOrFail()->id);
        $this->get("/sdgs/bukti/$b")->assertOk();
        $this->post("/sdgs/penilaian/$id/otomatis")->assertSessionHas('peringatan');
        $this->masuk('kepala_desa', 'b');
        $this->get("/sdgs/penilaian/$id")->assertNotFound();
        $this->get("/sdgs/bukti/$b")->assertNotFound();
    }

    public function test_versi_tanpa_indikator_tidak_dapat_dihitung_dan_salinan_ditandai(): void
    {
        [$l, $b] = [Versi::where('kode', 'SDGS-2020')->firstOrFail(), Versi::where('kode', 'SDGS-2025')->firstOrFail()];
        $this->superadminDi();
        $this->post('/sdgs/penilaian', ['versi_id' => $b->id, 'tahun' => 2026, 'jenis' => 'internal', 'sumber' => 'Uji'])->assertSessionHasErrors('versi_id');
        $this->post('/sdgs/salin-indikator', ['dari' => $l->id, 'ke' => $b->id])->assertSessionHasNoErrors();
        $x = SdgsIndicators::whereIn('goal_id', SdgsGoals::where('versi_id', $b->id)->select('id'))->get();
        $this->assertGreaterThan(50, $x->count());
        $this->assertStringContainsStringIgnoringCase('belum dicocokkan', (string) $x->first()->sumber_target);
    }
}
