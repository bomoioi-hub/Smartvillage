<?php

namespace Tests\Feature;

use Modules\Education\Models\Sekolah;
use Modules\Mbg\Models\MenuMbg;
use Modules\Mbg\Models\Produksi;
use Modules\Mbg\Models\SuratJalan;
use Modules\Mbg\Services\MbgService;
use Tests\TestCase;

class MbgTest extends TestCase
{
    private function produksi(array $d = [], string $jenis = 'matang_panas'): Produksi
    {
        return $this->di('a', fn () => Produksi::factory()->create($d + ['menu_mbg_id' => MenuMbg::factory()->create(['jenis_pangan' => $jenis])->id, 'jumlah_porsi' => 100, 'jam_mulai' => now()->subHours(3), 'jam_siap' => now()->subHour(), 'suhu_simpan' => 65, 'status_periksa' => 'lulus']));
    }

    private function aman(Produksi $p): array { return $this->di('a', fn () => app(MbgService::class)->keamanan($p)); }

    public function test_batas_waktu_mengikuti_jenis_pangan_dan_suhu(): void
    {
        $batas = fn ($p) => (int) round($p->jam_siap->diffInMinutes($this->aman($p)['batas']));
        $this->assertSame(240, $batas($this->produksi()));
        $this->assertSame(120, $batas($this->produksi(['suhu_simpan' => 45])));
        $this->assertSame(120, $batas($this->produksi(['suhu_simpan' => null])));
        $this->assertSame(120, $batas($this->produksi(['suhu_simpan' => 20], 'matang_dingin')));
        $this->assertSame(240, $batas($this->produksi(['suhu_simpan' => null], 'kering')));
    }

    public function test_pesan_tidak_pernah_menyatakan_makanan_pasti_aman(): void
    {
        foreach ([65, 45, null] as $s) {
            $this->assertDoesNotMatchRegularExpression('/\baman\b/i', $this->aman($this->produksi(['suhu_simpan' => $s]))['pesan']);
        }
    }

    public function test_makanan_lewat_batas_tidak_dapat_dikirim_atau_diterima(): void
    {
        $p = $this->produksi(['jam_mulai' => now()->subHours(7), 'jam_siap' => now()->subHours(5)]);
        $this->assertSame('bahaya', $this->aman($p)['tingkat']);
        $s = $this->di('a', fn () => SuratJalan::factory()->create(['produksi_id' => $p->id, 'status' => 'disiapkan', 'jumlah_porsi' => 10]));
        $this->masuk('petugas_distribusi');
        $this->post("/mbg/surat/{$s->id}/berangkat")->assertSessionHasErrors('status');
        $this->di('a', fn () => $s->update(['status' => 'dikirim']));
        $this->masuk('admin_sekolah', 'a', ['ref_type' => 'sekolah', 'ref_id' => $s->sekolah_id]);
        $isi = ['nama_penerima' => 'Guru', 'porsi_diterima' => 10];
        $this->post("/mbg/surat/{$s->id}/terima", $isi + ['status' => 'diterima'])->assertSessionHasErrors('status');
        $this->post("/mbg/surat/{$s->id}/terima", $isi + ['status' => 'ditolak', 'catatan' => 'Lewat waktu'])->assertSessionHasNoErrors();
    }

    public function test_porsi_dan_mutu_batch_dijaga(): void
    {
        $this->masuk('pengelola_dapur');
        $sk = $this->di('a', fn () => Sekolah::factory()->create());
        $p = $this->produksi();
        $isi = ['produksi_id' => $p->id, 'sekolah_id' => $sk->id, 'pengantar' => 'Pengantar', 'target_tiba' => now()->addHour()->format('Y-m-d H:i')];
        $this->post('/mbg/surat', $isi + ['jumlah_porsi' => 70])->assertSessionHasNoErrors();
        $this->post('/mbg/surat', $isi + ['jumlah_porsi' => 31])->assertSessionHasErrors('jumlah_porsi');
        $b = $this->produksi(['status_periksa' => 'belum']);
        $this->post('/mbg/surat', ['produksi_id' => $b->id, 'jumlah_porsi' => 1] + $isi)->assertSessionHasErrors('produksi_id');
    }

    public function test_sekolah_hanya_melihat_kirimannya_sendiri(): void
    {
        [$x, $y] = $this->di('a', fn () => [SuratJalan::factory()->create(), SuratJalan::factory()->create()]);
        $this->masuk('admin_sekolah', 'a', ['ref_type' => 'sekolah', 'ref_id' => $x->sekolah_id]);
        $this->get("/mbg/surat/{$x->id}/cetak")->assertOk();
        $this->get("/mbg/surat/{$y->id}/cetak")->assertNotFound();
        $this->get("/modul/mbg/surat_jalan/{$y->id}")->assertNotFound();
    }

    public function test_gizi_menyebut_bahan_tanpa_data(): void
    {
        $g = $this->di('a', function () {
            $m = MenuMbg::factory()->create();
            foreach (['BRS' => 100, 'AYM' => 50] as $k => $gr) {
                \Modules\Mbg\Models\MenuBahan::factory()->create(['menu_mbg_id' => $m->id, 'komoditas_id' => \Modules\Referensi\Models\Komoditas::where('kode', $k)->value('id'), 'gram_per_porsi' => $gr]);
            }

            return app(MbgService::class)->gizi($m);
        });
        $this->assertEquals(357, $g['nilai']['energi_kkal']);
        $this->assertSame(['Daging ayam'], $g['tanpa_data']);
    }
}
