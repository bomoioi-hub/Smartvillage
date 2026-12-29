<?php

namespace Tests\Feature;

use Modules\Complaints\Models\KategoriPengaduan;
use Modules\Complaints\Models\Pengaduan;
use Tests\TestCase;

class PengaduanTest extends TestCase
{
    private int $kat;

    protected function setUp(): void
    {
        parent::setUp();
        $this->kat = $this->di('a', fn () => KategoriPengaduan::factory()->create(['nama' => 'Jalan', 'target_hari' => 7])->id);
    }

    private function adukan(array $d = []) { return $this->post('/desa/a/pengaduan', $d + ['kategori_pengaduan_id' => $this->kat, 'judul' => 'Jalan berlubang', 'deskripsi' => 'Lubang besar di depan balai desa sejak pekan lalu.', 'nama_pelapor' => 'Pelapor Rahasia', 'kontak_pelapor' => '0800-0000-1234']); }

    public function test_warga_mengadu_dan_melacak_tanpa_akun(): void
    {
        $t = $this->adukan()->assertSessionHasNoErrors()->getSession()->get('tiket');
        $this->assertMatchesRegularExpression('/^ADU-\d{6}-\d{4}$/', $t['nomor']);
        $this->post('/desa/a/lacak', $t)->assertOk()->assertSee('Jalan berlubang')->assertDontSee('Pelapor Rahasia');
        $this->post('/desa/a/lacak', ['nomor' => $t['nomor'], 'kode' => 'SALAH123'])->assertSessionHasErrors('nomor');
        $this->post('/desa/b/lacak', $t)->assertSessionHasErrors('nomor');
        $mentah = json_encode(\DB::connection('operations')->table('pengaduan')->where('nomor_tiket', $t['nomor'])->first());
        $this->assertStringNotContainsString('Pelapor Rahasia', $mentah);
        $this->assertStringNotContainsString($t['kode'], $mentah);
    }

    public function test_alur_status_dari_diterima_sampai_selesai(): void
    {
        $this->adukan();
        $p = $this->di('a', fn () => Pengaduan::latest('id')->first());
        $pj = $this->akun('kaur_perencanaan');
        $this->masuk('kasi_pelayanan');
        $u = "/pengaduan/{$p->id}/status";
        $this->post($u, ['status' => 'selesai', 'catatan' => 'Langsung selesai'])->assertSessionHasErrors('status');
        $this->post($u, ['status' => 'diverifikasi', 'catatan' => 'Sudah dicek', 'publik' => 1])->assertSessionHasNoErrors();
        $this->post($u, ['status' => 'didisposisikan', 'catatan' => 'Teruskan'])->assertSessionHasErrors('penanggung_jawab_id');
        $this->post($u, ['status' => 'didisposisikan', 'catatan' => 'Catatan internal', 'penanggung_jawab_id' => $pj->id])->assertSessionHasNoErrors();
        $this->assertTrue(\App\Models\Notifikasi::where('user_id', $pj->id)->exists());
        foreach (['diproses' => 'Sedang diaspal', 'selesai' => 'Sudah diaspal'] as $s => $c) {
            $this->post($u, ['status' => $s, 'catatan' => $c, 'publik' => 1])->assertSessionHasNoErrors();
        }
        $p = $this->di('a', fn () => Pengaduan::find($p->id));
        $this->assertSame('selesai', $p->status);
        $this->assertNotNull($p->selesai_pada);
        $this->assertSame(5, $p->daftarRiwayatPengaduan()->count());
    }

    public function test_warga_hanya_melihat_pengaduannya_sendiri(): void
    {
        $this->adukan();
        $p = $this->di('a', fn () => Pengaduan::latest('id')->first());
        $this->masuk('masyarakat');
        $this->get("/modul/complaints/pengaduan/{$p->id}")->assertNotFound();
        $this->post("/pengaduan/{$p->id}/status", ['status' => 'diverifikasi', 'catatan' => 'mencoba'])->assertForbidden();
        $this->post('/modul/complaints/pengaduan', ['kategori_pengaduan_id' => $this->kat, 'judul' => 'Lampu mati', 'deskripsi' => 'Lampu jalan padam.'])->assertSessionHasNoErrors();
        $m = Pengaduan::latest('id')->first();
        $this->get("/modul/complaints/pengaduan/{$m->id}")->assertOk()->assertSee('Lampu mati');
        $this->assertSame(1, $this->getJson('/modul/complaints/pengaduan/data')->json('recordsTotal'));
    }

    public function test_jebakan_robot_menolak_isian_otomatis(): void
    {
        $this->adukan(['situs' => 'http://spam.example']);
        $this->assertSame(0, $this->di('a', fn () => Pengaduan::count()));
    }
}
