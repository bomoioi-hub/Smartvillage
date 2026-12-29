<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Modules\ModuleManager;
use App\Support\Tenancy;
use Tests\TestCase;

/** Menguji seluruh resource sekaligus, sehingga modul baru otomatis ikut diperiksa. */
class IsolasiDesaTest extends TestCase
{
    /** Operator berhak penuh atas semua resource, agar penolakan yang diuji murni karena batas desa. */
    private function operatorPenuh(string $desa = 'a'): User
    {
        $u = $this->akun('operator_desa', $desa);
        $role = Role::create(['key' => 'uji_penuh', 'name' => 'Uji Penuh', 'scope' => 'desa']);
        $role->permissions()->sync(Permission::pluck('id'));
        $u->forceFill(['role_id' => $role->id])->save();

        return $u->fresh();
    }

    private function resource(bool $tulis = false): array { return array_filter(app(ModuleManager::class)->resources(), fn ($r) => $r->tenant() && ! $r->hidden() && (! $tulis || ! $r->readonly())); }

    public function test_layar_semua_resource_menolak_data_desa_lain(): void
    {
        $this->actingAs($this->operatorPenuh());
        $n = 0;
        foreach ($this->resource() as $r) {
            $b = $this->di('b', fn () => $r->model::factory()->create());
            $u = "/modul/{$r->module}/{$r->key}";
            $this->assertSame(404, $this->get("$u/{$b->id}")->status(), "lihat {$r->id}");
            $this->assertSame(0, $this->getJson("$u/data")->assertOk()->json('recordsTotal'), "daftar {$r->id}");
            if (! $r->readonly()) {
                $this->assertSame(404, $this->get("$u/{$b->id}/ubah")->status(), "ubah {$r->id}");
                $this->assertSame(404, $this->put("$u/{$b->id}", [])->status(), "simpan {$r->id}");
                $this->assertSame(404, $this->delete("$u/{$b->id}")->status(), "hapus {$r->id}");
            }
            $n++;
        }
        $this->assertGreaterThan(60, $n);
    }

    public function test_api_semua_resource_menolak_data_desa_lain(): void
    {
        $this->actingAs($this->operatorPenuh(), 'sanctum');
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
        foreach ($this->resource() as $r) {
            $b = $this->di('b', fn () => $r->model::factory()->create());
            $u = "/api/v1/data/{$r->module}/{$r->key}";
            $this->assertSame(0, $this->getJson($u)->assertOk()->json('meta.total'), $r->id);
            $this->assertSame(404, $this->getJson("$u/{$b->id}")->status(), $r->id);
            $this->assertContains($this->patchJson("$u/{$b->id}", [])->status(), [404, 405], $r->id);
            $this->assertContains($this->deleteJson("$u/{$b->id}")->status(), [404, 405], $r->id);
        }
    }

    public function test_laporan_dan_ekspor_tidak_memuat_data_desa_lain(): void
    {
        $this->actingAs($this->operatorPenuh());
        $this->di('b', fn () => \Modules\Farming\Models\Petani::factory()->create(['nama' => 'PetaniBetaRahasia']));
        $this->di('a', fn () => \Modules\Farming\Models\Petani::factory()->create(['nama' => 'PetaniAlfa']));
        $this->get('/laporan/farming/petani')->assertOk()->assertSee('PetaniAlfa')->assertDontSee('PetaniBetaRahasia');
        $csv = file_get_contents($this->get('/laporan/farming/petani?format=csv')->assertOk()->baseResponse->getFile()->getPathname());
        $this->assertStringContainsString('PetaniAlfa', $csv);
        $this->assertStringNotContainsString('PetaniBetaRahasia', $csv);
    }

    public function test_relasi_ke_data_desa_lain_ditolak(): void
    {
        $this->actingAs($this->operatorPenuh());
        $diuji = 0;
        foreach ($this->resource(true) as $r) {
            foreach ($r->formFields() as $n => $f) {
                $t = $f->is('fk') ? app(ModuleManager::class)->resource($f->target) : null;
                if (! $t?->tenant()) {
                    continue;
                }
                $asing = $this->di('b', fn () => $t->model::factory()->create()->id);
                $this->postJson("/modul/{$r->module}/{$r->key}", [$n => $asing])->assertJsonValidationErrors($n);
                $diuji++;
            }
        }
        $this->assertGreaterThan(20, $diuji);
    }

    public function test_village_id_dari_peramban_diabaikan(): void
    {
        $this->actingAs($this->operatorPenuh());
        $d = $this->di('a', fn () => \Modules\FoodStorage\Models\Gudang::factory()->raw());
        $this->post('/modul/food-storage/gudang', $d + ['village_id' => $this->desa('b')->id])->assertRedirect();
        $this->assertSame(0, $this->di('b', fn () => \Modules\FoodStorage\Models\Gudang::count()));
        $this->assertSame(1, $this->di('a', fn () => \Modules\FoodStorage\Models\Gudang::count()));
    }

    public function test_cakupan_wilayah(): void
    {
        $t = app(Tenancy::class);
        $id = fn (...$s) => array_map(fn ($x) => $this->desa($x)->id, $s);
        $this->assertEqualsCanonicalizing($id('a', 'b', 'c'), $t->accessible($this->akun('admin_provinsi', '99')));
        $this->assertEqualsCanonicalizing($id('a', 'b'), $t->accessible($this->akun('admin_kabupaten', '99.01')));
        $this->assertEqualsCanonicalizing($id('c'), $t->accessible($this->akun('admin_kecamatan', '99.02.01')));
        $this->assertSame($id('b'), $t->accessible($this->akun('operator_desa', 'b')));
        $this->assertSame([], $t->accessible($this->akun('operator_desa', 'a', [])->forceFill(['id' => 999999, 'village_id' => null])));
    }

    public function test_admin_kabupaten_tidak_dapat_memilih_desa_kabupaten_lain(): void
    {
        $this->masuk('admin_kabupaten', '99.01');
        $this->post('/pilih-desa', ['village_id' => $this->desa('c')->id])->assertForbidden();
        $this->post('/pilih-desa', ['village_id' => $this->desa('b')->id])->assertRedirect()->assertSessionHas('village_id', $this->desa('b')->id);
    }

    public function test_header_desa_api_di_luar_kewenangan_ditolak(): void
    {
        $this->actingAs($this->akun('admin_kabupaten', '99.01'), 'sanctum');
        $this->getJson('/api/v1/data/farming/petani', ['X-Village-Id' => $this->desa('c')->id])->assertForbidden();
        $this->getJson('/api/v1/data/farming/petani', ['X-Village-Id' => $this->desa('a')->id])->assertOk();
    }
}
