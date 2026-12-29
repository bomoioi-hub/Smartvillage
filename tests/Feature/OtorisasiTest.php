<?php

namespace Tests\Feature;

use App\Models\Modul;
use App\Models\Role;
use App\Models\User;
use App\Modules\ModuleManager;
use Tests\TestCase;

class OtorisasiTest extends TestCase
{
    public function test_24_peran_dan_setiap_resource_mengikuti_matriks_izin(): void
    {
        $this->assertSame(24, Role::where('is_system', true)->count());
        $sampel = [];
        foreach (app(ModuleManager::class)->resources() as $r) {
            $r->hidden() || $sampel[] = $r;
        }
        $n = 0;
        foreach (Role::where('scope', 'desa')->with('permissions')->get() as $role) {
            $this->masuk($role->key);
            $izin = $role->permissions->pluck('name')->flip();
            foreach ($sampel as $r) {
                $harap = $izin->has("{$r->id}.lihat") ? 200 : 403;
                $this->assertSame($harap, $this->getJson("/modul/{$r->module}/{$r->key}/data")->status(), "{$role->key} {$r->id} lihat");
                if (! $r->readonly()) {
                    $harap = $izin->has("{$r->id}.tambah") ? 422 : 403;
                    $this->assertSame($harap, $this->postJson("/modul/{$r->module}/{$r->key}", [])->status(), "{$role->key} {$r->id} tambah");
                }
                $n++;
            }
        }
        $this->assertGreaterThan(1200, $n);
    }

    public function test_data_kesehatan_hanya_untuk_petugas_kesehatan(): void
    {
        foreach (['kepala_desa', 'sekretaris_desa', 'operator_desa', 'pengelola_bumdes', 'admin_sekolah', 'pengelola_dapur', 'masyarakat'] as $p) {
            $this->masuk($p);
            foreach (['posyandu/balita', 'posyandu/pemeriksaan_balita', 'health/ibu', 'health/rujukan'] as $x) {
                $this->assertSame(403, $this->get("/modul/$x")->status(), "$p $x");
            }
            $this->assertSame(403, $this->get('/posyandu/pantauan')->status(), $p);
        }
        $this->masuk('admin_kabupaten', '99.01');
        $this->get('/modul/posyandu/balita')->assertForbidden();
        $this->masuk('tenaga_kesehatan');
        $this->get('/posyandu/pantauan')->assertOk();
    }

    public function test_pembukaan_data_kesehatan_tercatat_di_audit(): void
    {
        $b = $this->di('a', fn () => \Modules\Posyandu\Models\Balita::factory()->create());
        $u = $this->masuk('tenaga_kesehatan');
        $this->get("/posyandu/anak/{$b->id}")->assertOk();
        $this->assertTrue(\App\Models\AuditLog::where(['user_id' => $u->id, 'aksi' => 'lihat', 'objek' => 'posyandu.balita', 'objek_id' => $b->id])->exists());
    }

    public function test_menu_sistem_tertutup_bagi_peran_operasional(): void
    {
        foreach (['kasir_bumdes', 'masyarakat', 'petugas_posyandu', 'pelaku_umkm'] as $p) {
            $this->masuk($p);
            foreach (['pengguna', 'peran', 'pengaturan', 'modul', 'audit', 'backup', 'opensid'] as $m) {
                $this->assertSame(403, $this->get("/sistem/$m")->status(), "$p $m");
            }
        }
    }

    public function test_operator_desa_tidak_dapat_mematikan_modul_seluruh_desa(): void
    {
        $this->masuk('operator_desa');
        $this->post('/sistem/modul', ['aktif' => []])->assertForbidden();
        $this->assertSame(0, Modul::where('aktif', false)->count());
        $this->post('/sistem/desa/'.$this->desa('b')->id, ['modul_form' => 1])->assertForbidden();
        $this->post('/sistem/desa/'.$this->desa('a')->id, ['modul_form' => 1, 'modul' => ['farming']])->assertSessionHasNoErrors();
        $this->get('/modul/umkm/umkm')->assertNotFound();
        $this->get('/modul/farming/petani')->assertOk();
        $this->masuk('operator_desa', 'b');
        $this->get('/modul/umkm/umkm')->assertOk();
    }

    public function test_superadmin_membuat_peran_dan_mengatur_izin(): void
    {
        $this->masuk('superadmin');
        $this->post('/sistem/peran', ['name' => 'Penyuluh', 'scope' => 'desa'])->assertRedirect();
        $r = Role::where('key', 'penyuluh')->firstOrFail();
        $this->post("/sistem/peran/{$r->id}", ['izin' => ['farming.petani.lihat', 'tidak.ada.izin']])->assertSessionHasNoErrors();
        $this->assertSame(['farming.petani.lihat'], $r->permissions()->pluck('name')->all());
        $this->masuk('penyuluh');
        $this->get('/modul/farming/petani')->assertOk();
        $this->get('/modul/farming/lahan')->assertForbidden();
        $this->post('/sistem/peran', ['name' => 'X', 'scope' => 'nasional'])->assertForbidden();
    }

    public function test_pengelola_pengguna_tidak_dapat_memberi_kewenangan_lebih_tinggi(): void
    {
        $id = fn ($k) => Role::where('key', $k)->value('id');
        $isi = fn ($peran, $lain = []) => $lain + ['name' => 'Baru', 'username' => 'baru.'.$peran, 'password' => 'SandiBaru2026', 'role_id' => $id($peran), 'village_id' => $this->desa()->id, 'active' => 1];
        $this->masuk('operator_desa');
        foreach (['superadmin', 'admin_kabupaten', 'admin_provinsi'] as $p) {
            $this->post('/sistem/pengguna', $isi($p))->assertSessionHasErrors('role_id');
        }
        $this->post('/sistem/pengguna', $isi('kasir_bumdes', ['village_id' => $this->desa('b')->id]))->assertSessionHasErrors('village_id');
        $this->post('/sistem/pengguna', $isi('kasir_bumdes'))->assertSessionHasNoErrors();
        $this->assertTrue(User::where('username', 'baru.kasir_bumdes')->first()->must_change_password);
        $lain = $this->akun('operator_desa', 'b');
        $this->get("/sistem/pengguna/form/{$lain->id}")->assertNotFound();
        $this->post("/sistem/pengguna/{$lain->id}", $isi('kasir_bumdes'))->assertNotFound();
        $this->masuk('admin_kecamatan', '99.01.01');
        $atas = $this->akun('admin_kabupaten', '99.01');
        $this->get("/sistem/pengguna/form/{$atas->id}")->assertNotFound();
    }
}
