<?php

namespace Tests\Feature;

use Modules\Indeks\Models\VillageIndexVersions;
use Modules\Indeks\Services\IndeksService;
use Modules\Peringkat\Models\VillageRankings;
use Modules\Peringkat\Models\VillageRankingScopes;
use Modules\Peringkat\Services\PeringkatService as S;
use Tests\TestCase;

class PeringkatTest extends TestCase
{
    private function nilai(string $desa, int $tahun, float $n, string $jenis = 'resmi', string $status = 'terverifikasi'): void
    {
        $this->di($desa, function () use ($tahun, $n, $jenis, $status) {
            $a = app(IndeksService::class)->buat(VillageIndexVersions::where('kode', 'ID-2024')->first(), $tahun, 'resmi', 'Data uji', $n);
            $a->forceFill(['status' => $status, 'jenis' => $jenis])->save();
        });
    }

    private array $p = ['metodologi' => 'indeks:ID-2024', 'jenis' => 'resmi', 'tahun' => 2026, 'tingkat' => 'nasional'];

    public function test_seri_mendapat_peringkat_sama_dan_melompati_berikutnya(): void
    {
        $this->assertSame([7 => 1, 3 => 2, 4 => 2, 9 => 4], S::urut([3 => 70.1, 7 => 90, 4 => 70.1, 9 => 10]));
        $this->assertSame([], S::urut([]));
    }

    public function test_hanya_nilai_terverifikasi_tahun_dan_jenis_yang_sama(): void
    {
        $this->nilai('a', 2026, 80);
        $this->nilai('b', 2026, 80);
        $this->nilai('c', 2026, 90);
        $this->nilai('a', 2025, 60);
        $this->nilai('c', 2025, 85);
        $h = app(S::class)->hitung($this->p);
        $this->assertSame([1, 2, 2], array_column($h['baris'], 'peringkat'));
        $this->assertSame([$this->desa('c')->id, $this->desa('a')->id, $this->desa('b')->id], array_column($h['baris'], 'desa_id'));
        $this->assertSame([3, 0], [$h['populasi'], $h['baris'][1]['naik']]);
        $this->assertEquals(20, $h['baris'][1]['selisih']);
        $this->assertSame([$this->desa('a')->id], array_column(array_slice(app(S::class)->hitung(['papan' => 'kenaikan'] + $this->p)['baris'], 0, 1), 'desa_id'));
        $this->assertCount(1, collect(app(S::class)->hitung(['papan' => 'prioritas'] + $this->p)['baris'])->where('peringkat', 3));
        $this->assertSame(1, app(S::class)->hitung(['tingkat' => 'kabupaten', 'wilayah' => '99.02'] + $this->p)['populasi']);
        $g = VillageRankingScopes::create(['nama' => 'Kawasan uji', 'jenis' => 'kawasan', 'anggota' => "99.01.01.2001\n99.02.01.2001"]);
        $this->assertSame(2, app(S::class)->hitung(['tingkat' => 'kawasan', 'wilayah' => (string) $g->id] + $this->p)['populasi']);
        $this->assertSame([2, 3], [($x = app(S::class)->posisi($this->desa('a'), $this->p)['nasional'])['peringkat'], $x['populasi']]);
    }

    public function test_nilai_belum_terverifikasi_dan_internal_tidak_tercampur(): void
    {
        $this->nilai('a', 2026, 80);
        $this->nilai('b', 2026, 99, 'resmi', 'draf');
        $this->nilai('c', 2026, 95, 'internal');
        $this->assertSame([$this->desa('a')->id], array_column(app(S::class)->hitung($this->p)['baris'], 'desa_id'));
    }

    public function test_skor_internal_desa_lain_tidak_bocor_ke_desa_sebelum_diterbitkan(): void
    {
        $this->nilai('a', 2026, 61.11, 'internal');
        $this->nilai('b', 2026, 88.77, 'internal');
        $q = 'metodologi=indeks:ID-2024&jenis=internal&tahun=2026';
        $this->masuk('kepala_desa', 'a');
        $this->get("/peringkat?$q")->assertOk()->assertSee('2 dari 2')->assertSee('61,11')->assertDontSee('88,77');
        $this->post('/peringkat', ['metodologi' => 'indeks:ID-2024', 'jenis' => 'internal', 'tahun' => 2026, 'lingkup' => 'nasional'])->assertForbidden();
        $this->masuk('superadmin');
        $this->post('/peringkat', ['metodologi' => 'indeks:ID-2024', 'jenis' => 'internal', 'tahun' => 2026, 'lingkup' => 'nasional'])->assertRedirect();
        $id = VillageRankings::withoutGlobalScopes()->value('snapshot_id');
        $this->get("/peringkat?$q&format=csv")->assertOk();
        $this->get("/peringkat?$q&format=pdf")->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->masuk('kepala_desa', 'a');
        $this->get("/peringkat/hasil/$id")->assertOk()->assertDontSee('88,77');
        $this->masuk('superadmin');
        $this->post("/peringkat/hasil/$id/terbit")->assertRedirect();
        $this->masuk('kepala_desa', 'a');
        $this->get("/peringkat/hasil/$id")->assertOk()->assertSee('88,77');
        $this->get('/peringkat')->assertOk();
    }
}
