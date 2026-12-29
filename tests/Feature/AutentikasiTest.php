<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    public function test_masuk_keluar_dan_tercatat(): void
    {
        $u = $this->akun('operator_desa');
        $this->get('/dasbor')->assertRedirect('/masuk');
        $this->post('/masuk', ['username' => $u->username, 'password' => 'password'])->assertRedirect('/dasbor');
        $this->assertAuthenticatedAs($u);
        $this->assertTrue(AuditLog::where(['aksi' => 'masuk', 'objek_id' => $u->id])->exists());
        $this->post('/keluar')->assertRedirect('/masuk');
        $this->assertGuest();
    }

    public function test_akun_salah_dan_akun_tidak_ada_memberi_pesan_yang_sama(): void
    {
        $u = $this->akun('operator_desa');
        $a = $this->postJson('/masuk', ['username' => $u->username, 'password' => 'salah'])->assertStatus(422)->json('errors');
        $b = $this->postJson('/masuk', ['username' => 'tidak-ada', 'password' => 'salah'])->assertStatus(422)->json('errors');
        $this->assertSame($a, $b);
        $this->assertGuest();
    }

    public function test_percobaan_berulang_dibatasi(): void
    {
        $u = $this->akun('operator_desa');
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/masuk', ['username' => $u->username, 'password' => 'salah'])->assertStatus(422);
        }
        $this->postJson('/masuk', ['username' => $u->username, 'password' => 'password'])->assertStatus(429);
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_dapat_masuk(): void
    {
        $u = $this->akun('operator_desa', 'a', ['active' => false]);
        $this->postJson('/masuk', ['username' => $u->username, 'password' => 'password'])->assertStatus(422);
        $this->actingAs($u)->get('/dasbor')->assertRedirect('/masuk');
    }

    public function test_kata_sandi_awal_wajib_diganti(): void
    {
        $u = $this->akun('operator_desa', 'a', ['must_change_password' => true]);
        $this->actingAs($u)->get('/dasbor')->assertRedirect('/profil');
        $this->post('/profil/sandi', ['current_password' => 'password', 'password' => 'pendek1', 'password_confirmation' => 'pendek1'])->assertSessionHasErrors('password');
        $this->post('/profil/sandi', ['current_password' => 'password', 'password' => 'SandiBaru2026', 'password_confirmation' => 'SandiBaru2026'])->assertRedirect('/dasbor');
        $this->assertFalse($u->fresh()->must_change_password);
        $this->assertStringStartsWith('$2y$', $u->fresh()->getRawOriginal('password'));
    }

    public function test_pengguna_tidak_dapat_menaikkan_peran_lewat_profil(): void
    {
        $u = $this->masuk('masyarakat');
        $this->post('/profil', ['name' => 'Nama Baru', 'role_id' => 1, 'village_id' => $this->desa('b')->id])->assertSessionHasNoErrors();
        $this->assertSame([$u->role_id, $u->village_id, 'Nama Baru'], [$u->fresh()->role_id, $u->fresh()->village_id, $u->fresh()->name]);
    }
}
