<?php

namespace Tests\Feature;

use Illuminate\Validation\ValidationException;
use Modules\Indeks\Models\VillageIndexAssessments as Nilai;
use Modules\Indeks\Models\VillageIndexDimensions;
use Modules\Indeks\Models\VillageIndexIndicators;
use Modules\Indeks\Models\VillageIndexVersions as Versi;
use Modules\Indeks\Services\IndeksService as S;
use Tests\TestCase;

class IndeksTest extends TestCase
{
    public function test_batas_idm_tepat_pada_ambang(): void
    {
        $v = Versi::where('kode', 'IDM-2016')->firstOrFail();
        foreach ([[0.8156, 'mandiri'], [0.8155, 'maju'], [0.7073, 'maju'], [0.7072, 'berkembang'], [0.5990, 'berkembang'], [0.5989, 'tertinggal'], [0.4908, 'tertinggal'], [0.4907, 'sangat_tertinggal'], [0, 'sangat_tertinggal'], [1, 'mandiri']] as [$n, $s]) {
            $this->assertSame($s, S::idm($n, $n, $n, $v->ambang)['status'], (string) $n);
            $this->assertSame($s, S::statusDari($n, $v->ambang), (string) $n);
        }
        // Rata-rata 0,81553 dibulatkan menjadi 0,8155 tetapi tetap di atas ambang.
        $this->assertSame(['nilai' => 0.8155, 'status' => 'mandiri'], S::idm(0.8155, 0.8155, 0.8156, $v->ambang));
        $this->expectException(ValidationException::class);
        S::idm(1.2, 0.5, 0.5, $v->ambang);
    }

    public function test_batas_indeks_desa_dan_instrumen_lengkap(): void
    {
        $v = Versi::where('kode', 'ID-2024')->firstOrFail();
        foreach ([[79.63, 'mandiri'], [79.62, 'maju'], [69.35, 'maju'], [69.34, 'berkembang'], [57.39, 'berkembang'], [57.38, 'tertinggal'], [49.49, 'tertinggal'], [49.48, 'sangat_tertinggal']] as [$n, $s]) {
            $this->assertSame($s, S::statusDari($n, $v->ambang), (string) $n);
        }
        $this->assertSame(['nilai' => 100.0, 'status' => 'mandiri'], array_replace(S::indeksDesa(635, 635, $v->ambang), ['nilai' => (float) S::indeksDesa(635, 635, $v->ambang)['nilai']]));
        $this->assertEquals(20, S::indeksDesa(127, 635, $v->ambang)['nilai']);
        $d = VillageIndexDimensions::where('version_id', $v->id)->get();
        $this->assertEquals([6, 635], [$d->count(), $d->sum('skor_maks')]);
        $b = VillageIndexIndicators::whereIn('dimension_id', $d->pluck('id'))->get();
        $this->assertSame([127, 48], [$b->count(), $b->pluck('indikator')->unique()->count()]);
        foreach ($d as $x) {
            $this->assertEquals($x->skor_maks, $b->where('dimension_id', $x->id)->count() * 5);
        }
    }

    public function test_penilaian_lengkap_lewat_layar_diverifikasi_orang_lain_dan_data_kurang_tidak_diberi_status(): void
    {
        $v = Versi::where('kode', 'ID-2024')->firstOrFail();
        $this->superadminDi();
        $this->post('/indeks/penilaian', ['version_id' => $v->id, 'tahun' => 2026, 'jenis' => 'internal', 'sumber' => 'Uji'])->assertRedirect();
        $id = $this->di('a', fn () => Nilai::firstOrFail()->id);
        $b = VillageIndexIndicators::whereIn('dimension_id', VillageIndexDimensions::where('version_id', $v->id)->pluck('id'))->orderBy('urutan')->get();
        $semua = $b->mapWithKeys(fn ($x) => [$x->id => array_key_last($x->opsi)])->all();
        $this->post("/indeks/penilaian/$id", ['s' => array_slice($semua, 0, 100, true)])->assertSessionHasNoErrors();
        $a = $this->di('a', fn () => Nilai::find($id));
        $this->assertNull($a->nilai);
        $this->assertSame('belum_dihitung', $a->status_desa);
        $this->post("/indeks/penilaian/$id/status", ['status' => 'menunggu_verifikasi'])->assertSessionHasErrors('status');
        $this->post("/indeks/penilaian/$id", ['s' => $semua])->assertSessionHasNoErrors();
        $a = $this->di('a', fn () => Nilai::find($id));
        $this->assertEqualsWithDelta(array_sum($semua) / 635 * 100, (float) $a->nilai, 0.0051);
        $this->assertSame('mandiri', $a->status_desa);
        $this->get("/indeks/penilaian/$id")->assertOk()->assertSee('bukan skor resmi');
        $this->get('/indeks/desa')->assertOk();
        $this->get('/indeks/idm')->assertOk()->assertSee('data historis');
        $this->post("/indeks/penilaian/$id/status", ['status' => 'menunggu_verifikasi'])->assertSessionHasNoErrors();
        $this->post("/indeks/penilaian/$id", ['s' => $semua])->assertSessionHasErrors('status');
        $this->post("/indeks/penilaian/$id/status", ['status' => 'terverifikasi', 'catatan' => 'ok'])->assertSessionHasErrors('status');
        $this->superadminDi();
        $this->post("/indeks/penilaian/$id/status", ['status' => 'terverifikasi', 'catatan' => 'Sesuai bukti'])->assertSessionHasNoErrors();
        $this->assertSame('terverifikasi', $this->di('a', fn () => Nilai::find($id)->status));
        $this->masuk('kepala_desa', 'b');
        $this->get("/indeks/penilaian/$id")->assertNotFound();
    }

    public function test_metodologi_lama_tidak_berubah_dan_tahun_di_luar_masa_berlaku_ditolak(): void
    {
        $v = Versi::where('kode', 'IDM-2016')->firstOrFail();
        $a = $this->di('a', fn () => app(S::class)->buat($v, 2023, 'resmi', 'Keputusan uji', 0.7100));
        $this->assertSame('maju', $a->status_desa);
        try {
            $v->refresh()->update(['ambang' => ['faktor' => 10000, 'op' => '>', 'batas' => ['mandiri' => 1]]]);
            $this->fail('Metodologi terkunci dapat diubah.');
        } catch (ValidationException) {
        }
        $this->assertSame(['maju', 7072], $this->di('a', fn () => [($x = Nilai::find($a->id))->status_desa, $x->salinan_metode['ambang']['batas']['maju']]));
        $this->expectException(ValidationException::class);
        $this->di('a', fn () => app(S::class)->buat($v, 2025, 'resmi', 'Uji', 0.7));
    }
}
