<?php

namespace Tests\Integrasi;

use Illuminate\Support\Facades\DB;
use Modules\Bumdes\Models\JurnalDetail;
use Modules\Bumdes\Models\Produk;
use Modules\Bumdes\Models\UnitUsaha;
use Modules\FoodStorage\Models\BatchStok;
use Modules\Pos\Models\Penjualan;
use Modules\Pos\Services\KasirService;
use Symfony\Component\Process\Process;
use Tests\TestCase;

/** Empat proses PHP berebut stok yang sama. Data disimpan permanen, lalu dibersihkan. */
class SerentakTest extends TestCase
{
    public function beginDatabaseTransaction(): void {}

    protected function tearDown(): void
    {
        $o = DB::connection('operations');
        $o->statement('SET FOREIGN_KEY_CHECKS=0');
        foreach ($o->getSchemaBuilder()->getTableListing($o->getDatabaseName(), false) as $t) {
            if ($o->getSchemaBuilder()->hasColumn($t, 'village_id')) {
                $o->table($t)->delete();
            }
        }
        $o->table('penjualan_item')->delete();
        $o->table('jurnal_detail')->delete();
        $o->statement('SET FOREIGN_KEY_CHECKS=1');
        DB::table('audit_log')->delete();
        DB::table('users')->where('username', 'like', 'uji.serentak%')->delete();
        parent::tearDown();
    }

    private function jalankan(array $argumen): array
    {
        $env = ['APP_ENV' => 'testing', 'DB_DATABASE' => config('database.connections.mysql.database'), 'DB_OPERATIONS_DATABASE' => config('database.connections.operations.database'), 'CACHE_STORE' => 'array', 'SESSION_DRIVER' => 'array'];
        $p = array_map(function ($a) use ($env) { $x = new Process([PHP_BINARY, __DIR__.'/pekerja.php', ...array_map('strval', $a)], base_path(), $env, null, 60); $x->start(); return $x; }, $argumen);
        $h = [];
        foreach ($p as $x) {
            $x->wait();
            $j = json_decode($x->getOutput(), true);
            $this->assertIsArray($j, $x->getOutput().$x->getErrorOutput());
            $h[] = $j;
        }
        $this->assertSame([], array_merge(...array_column($h, 'galat')));

        return $h;
    }

    public function test_empat_kasir_serentak_tidak_menjual_melebihi_stok(): void
    {
        [$u, $p] = $this->di('a', function () {
            $u = UnitUsaha::factory()->create(['aktif' => true]);
            $p = Produk::factory()->create(['unit_usaha_id' => $u->id, 'harga_beli' => 8000, 'harga_jual' => 10000]);
            app(\Modules\Bumdes\Services\PersediaanService::class)->mutasi($p->id, 30 - $p->stok, 'opname', 'AWAL');

            return [$u, $p];
        });
        $arg = [];
        foreach (range(1, 4) as $i) {
            $k = $this->masuk('kasir_bumdes', 'a', ['username' => "uji.serentak$i"]);
            $this->di('a', fn () => app(KasirService::class)->buka($u->id, 0));
            $arg[] = [$k->id, $this->desa()->id, 'jual', $p->id, 10];
        }
        $h = $this->jalankan($arg);
        $this->assertSame([30, 10], [array_sum(array_column($h, 'ok')), array_sum(array_column($h, 'tolak'))]);
        $this->di('a', function () use ($p) {
            $this->assertEquals(0, $p->fresh()->stok);
            $this->assertSame(30, Penjualan::distinct()->count('nomor'));
            $this->assertEquals(JurnalDetail::sum('debit'), JurnalDetail::sum('kredit'));
        });
    }

    public function test_pengeluaran_lumbung_serentak_tidak_membuat_stok_negatif(): void
    {
        $b = $this->di('a', fn () => BatchStok::factory()->create(['jumlah_awal' => 200, 'sisa' => 200, 'kedaluwarsa' => today()->addYear()->toDateString()]));
        $k = $this->akun('pengelola_lumbung', 'a', ['username' => 'uji.serentak']);
        $h = $this->jalankan(array_fill(0, 4, [$k->id, $this->desa()->id, 'keluar', "{$b->gudang_id}-{$b->komoditas_id}", 8]));
        $this->assertSame([20, 12], [array_sum(array_column($h, 'ok')), array_sum(array_column($h, 'tolak'))]);
        $this->assertEquals(0, $this->di('a', fn () => $b->fresh()->sisa));
    }
}
