<?php

namespace Tests\Unit;

use App\Modules\ModuleManager;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SkemaTest extends TestCase
{
    private function tabel(): array { return DB::select('select table_schema s, table_name t, engine e, table_collation c from information_schema.tables where table_type = "BASE TABLE" and table_schema in (?, ?)', [config('database.connections.mysql.database'), config('database.connections.operations.database')]); }

    public function test_semua_tabel_innodb_dan_utf8mb4(): void
    {
        $this->assertGreaterThan(90, count($this->tabel()));
        foreach ($this->tabel() as $t) {
            $this->assertSame('InnoDB', $t->e, $t->t);
            $this->assertStringStartsWith('utf8mb4', $t->c, $t->t);
        }
    }

    public function test_server_mysql_8_dan_akun_bukan_root(): void
    {
        $v = DB::selectOne('select version() v, current_user() u');
        $this->assertStringStartsWith('8.', $v->v);
        $this->assertStringNotContainsStringIgnoringCase('maria', $v->v);
        $this->assertStringStartsNotWith('root@', $v->u);
    }

    public function test_setiap_tabel_desa_punya_foreign_key_dan_indeks_desa(): void
    {
        $fk = collect(DB::select('select table_name t from information_schema.key_column_usage where table_schema = ? and column_name = "village_id" and referenced_table_name = "villages"', [config('database.connections.operations.database')]))->pluck('t')->flip();
        foreach (app(ModuleManager::class)->resources() as $r) {
            if ($r->tenant()) {
                $this->assertTrue($fk->has($r->key), "{$r->key} tanpa foreign key desa");
            }
        }
    }

    public function test_kolom_definisi_modul_sama_dengan_kolom_tabel(): void
    {
        foreach (app(ModuleManager::class)->resources() as $r) {
            $ada = DB::connection('operations')->getSchemaBuilder()->getColumnListing($r->key);
            $this->assertSame([], array_values(array_diff(array_keys($r->fields), $ada)), $r->id);
        }
    }

    public function test_factory_setiap_resource_menghasilkan_baris_sah(): void
    {
        foreach (app(ModuleManager::class)->resources() as $r) {
            $m = $this->di('a', fn () => $r->model::factory()->create());
            $this->assertTrue($m->exists, $r->id);
            $r->tenant() && $this->assertSame($this->desa()->id, $m->village_id, $r->id);
        }
    }

    public function test_tanpa_konteks_desa_tidak_ada_baris_terbaca(): void
    {
        $k = \Modules\Farming\Models\Petani::class;
        $this->di('a', fn () => $k::factory()->create());
        $this->assertSame(0, $k::count());
        $this->assertSame(1, app(Tenancy::class)->system(fn () => $k::count()));
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $k::factory()->create();
    }
}
