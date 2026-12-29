<?php

namespace Tests\Feature;

use Modules\Farming\Models\Petani;
use Tests\TestCase;

class ApiTest extends TestCase
{
    private function token($u): array { return ['Authorization' => 'Bearer '.$this->postJson('/api/v1/masuk', ['username' => $u->username, 'password' => 'password', 'perangkat' => 'uji'])->assertOk()->json('token')]; }

    public function test_masuk_token_dan_keluar(): void
    {
        $this->getJson('/api/v1/saya')->assertUnauthorized();
        $u = $this->akun('operator_desa');
        $h = $this->token($u);
        $this->getJson('/api/v1/saya', $h)->assertOk()->assertJson(['id' => $u->id])->assertJsonCount(1, 'desa');
        $this->postJson('/api/v1/keluar', [], $h)->assertNoContent();
        $this->assertSame(0, $u->tokens()->count());
    }

    public function test_akun_nonaktif_dan_sandi_awal_ditolak(): void
    {
        $u = $this->akun('operator_desa');
        $h = $this->token($u);
        $u->forceFill(['active' => false])->save();
        $this->getJson('/api/v1/saya', $h)->assertForbidden();
        $b = $this->akun('operator_desa', 'a', ['must_change_password' => true]);
        $this->postJson('/api/v1/masuk', ['username' => $b->username, 'password' => 'password', 'perangkat' => 'uji'])->assertForbidden();
    }

    public function test_crud_dan_nik_tidak_pernah_keluar(): void
    {
        $h = $this->token($this->akun('operator_desa'));
        $isi = $this->di('a', fn () => Petani::factory()->raw());
        $isi['nik'] = '1200000000000009';
        $id = $this->postJson('/api/v1/data/farming/petani', $isi, $h)->assertCreated()->assertDontSee('1200000000000009')->json('data.id');
        $this->getJson("/api/v1/data/farming/petani/$id", $h)->assertOk()->assertDontSee('1200000000000009');
        $this->patchJson("/api/v1/data/farming/petani/$id", ['nama' => 'Diubah'], $h)->assertOk()->assertJsonPath('data.nama', 'Diubah');
        $this->assertSame('1200000000000009', $this->di('a', fn () => Petani::find($id)->nik));
        $this->postJson('/api/v1/data/farming/petani', [], $h)->assertStatus(422);
        $this->deleteJson("/api/v1/data/farming/petani/$id", [], $h)->assertNoContent();
        $this->getJson("/api/v1/data/farming/petani/$id", $h)->assertNotFound();
    }

    public function test_paginasi_filter_dan_batas(): void
    {
        $this->di('a', fn () => Petani::factory()->count(12)->create());
        $h = $this->token($this->akun('operator_desa'));
        $this->getJson('/api/v1/data/farming/petani?per_halaman=5&page=3', $h)->assertOk()->assertJsonCount(2, 'data')->assertJsonPath('meta.total', 12);
        $this->getJson('/api/v1/data/farming/petani?per_halaman=5000', $h)->assertStatus(422);
        $this->getJson('/api/v1/data/tidak/ada', $h)->assertNotFound();
    }

    public function test_resource_sistem_hanya_baca_dan_izin_dipatuhi(): void
    {
        $h = $this->token($this->akun('pengelola_bumdes'));
        $this->getJson('/api/v1/data/pos/penjualan', $h)->assertOk();
        $this->postJson('/api/v1/data/pos/penjualan', [], $h)->assertStatus(405);
        $this->getJson('/api/v1/data/posyandu/balita', $h)->assertForbidden();
        $this->getJson('/api/v1/dasbor', $h)->assertOk()->assertJsonStructure(['cakupan', 'kartu', 'grafik']);
        $this->getJson('/api/v1/modul', $h)->assertOk();
    }

    public function test_api_publik_hanya_agregat(): void
    {
        $this->getJson('/api/v1/publik/desa')->assertOk()->assertJsonCount(3, 'data');
        $this->getJson('/api/v1/publik/desa/a/statistik')->assertOk()->assertJsonStructure(['desa', 'angka', 'penduduk']);
        $this->getJson('/api/v1/publik/desa/tidak-ada/statistik')->assertNotFound();
    }
}
