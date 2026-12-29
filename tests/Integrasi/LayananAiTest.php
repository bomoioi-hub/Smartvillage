<?php

namespace Tests\Integrasi;

use Illuminate\Support\Facades\Http;
use Modules\Ai\Services\AnalitikService;
use Modules\Farming\Models\Panen;
use Modules\Farming\Models\Tanam;
use Tests\TestCase;

/** Memanggil layanan Python sungguhan. Isi AI_UJI_URL dan AI_UJI_TOKEN; tanpa itu tes dilewati. */
class LayananAiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (! getenv('AI_UJI_URL')) {
            $this->markTestSkipped('AI_UJI_URL belum diisi. Lihat docs/PENGUJIAN.md.');
        }
        config(['smartvillage.ai_url' => getenv('AI_UJI_URL'), 'smartvillage.ai_token' => getenv('AI_UJI_TOKEN')]);
        $this->masuk('operator_desa');
    }

    private function panen(int $bulan): void
    {
        $t = Tanam::factory()->create();
        for ($i = $bulan; $i >= 1; $i--) {
            Panen::factory()->create(['tanam_id' => $t->id, 'tanggal' => now()->subMonthsNoOverflow($i)->toDateString(), 'jumlah_kg' => 1000 + 300 * sin($i * M_PI / 6) + $i]);
        }
    }

    public function test_prediksi_panen_memuat_rentang_dan_kinerja(): void
    {
        $this->panen(24);
        $h = app(AnalitikService::class)->jalankan('panen');
        $this->assertSame('berhasil', $h->status, json_encode($h->hasil));
        $j = json_encode($h->hasil);
        $this->assertStringContainsString('mae', strtolower($j));
        $this->get('/ai')->assertOk()->assertSee($h->judul);
    }

    public function test_data_sedikit_dijawab_belum_cukup_bukan_dikarang(): void
    {
        $this->panen(3);
        $h = app(AnalitikService::class)->jalankan('panen');
        $this->assertNotSame('berhasil', $h->status);
        $this->assertNotEmpty($h->hasil['pesan']);
    }

    public function test_token_salah_dan_layanan_mati_ditangani(): void
    {
        $this->assertSame(401, Http::withHeaders(['X-AI-Token' => 'salah'])->post(getenv('AI_UJI_URL').'/ramal', [])->status());
        $this->panen(24);
        config(['smartvillage.ai_url' => 'http://127.0.0.1:1']);
        $h = app(AnalitikService::class)->jalankan('panen');
        $this->assertNotSame('berhasil', $h->status);
        $this->get('/ai')->assertOk()->assertSee('belum berjalan');
    }
}
