<?php

namespace Tests\Integrasi;

use Illuminate\Support\Facades\Http;
use Modules\Ai\Services\AnalitikService;
use Modules\Complaints\Models\KategoriPengaduan;
use Modules\Complaints\Models\Pengaduan;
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
            $this->markTestSkipped('AI_UJI_URL belum diisi. Lihat docs/testing/PENGUJIAN.md.');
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

    public function test_saran_kategori_aduan_dan_kartu_model(): void
    {
        $k = collect(['Jalan' => 'Jalan berlubang dan aspal rusak', 'Sampah' => 'Sampah menumpuk dan bau', 'Air' => 'Pipa air bersih bocor'])->map(fn ($t, $n) => [KategoriPengaduan::factory()->create(['nama' => $n])->id, $t]);
        for ($i = 0; $i < 90; $i++) {
            [$id, $t] = $k->values()[$i % 3];
            $p = Pengaduan::factory()->create(['kategori_pengaduan_id' => $id, 'judul' => $t, 'deskripsi' => "$t di dusun $i, hubungi 081234567890"]);
            $p->forceFill(['status' => 'selesai'])->save();
        }
        $baru = Pengaduan::factory()->create(['kategori_pengaduan_id' => $k['Air'][0], 'judul' => 'Aspal jalan berlubang', 'deskripsi' => 'Jalan rusak dekat balai desa']);
        $baru->forceFill(['status' => 'diterima'])->save();
        $h = app(AnalitikService::class)->jalankan('kategori_aduan');
        $this->assertSame('berhasil', $h->status, json_encode($h->hasil));
        $this->assertSame([$baru->id, 'Jalan'], [$h->hasil['saran'][0]['id'], $h->hasil['saran'][0]['label']]);
        $this->assertStringNotContainsString('081234567890', json_encode($h->hasil));
        $this->assertNotEmpty($h->hasil['kartu']['layanan']['scikit-learn']);
        $this->assertSame($k['Air'][0], $baru->fresh()->kategori_pengaduan_id);
        $this->get('/ai')->assertOk()->assertSee('Saran kategori');
        $this->get('/ai/model')->assertOk()->assertSee($h->hasil['kartu']['sidik_data']);
    }

    public function test_ramalan_lama_dibandingkan_dengan_kenyataan(): void
    {
        $this->panen(24);
        $h = app(AnalitikService::class)->jalankan('panen');
        $this->assertNull(app(AnalitikService::class)->kenyataan($h));
        $this->travelTo(now()->startOfMonth()->addMonths(2)->addDay());
        Panen::factory()->create(['tanam_id' => Tanam::first()->id, 'tanggal' => now()->subMonthNoOverflow()->toDateString(), 'jumlah_kg' => 1100]);
        $x = app(AnalitikService::class)->kenyataan($h);
        $this->assertSame(2, $x['n']);
        $this->assertGreaterThan(0, $x['galat']);
    }
}
