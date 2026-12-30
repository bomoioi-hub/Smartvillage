<?php

namespace Tests;

use App\Models\Region;
use App\Models\Role;
use App\Models\User;
use App\Models\Village;
use App\Support\Tenancy;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Skema dan tiga desa dasar disiapkan sekali, lalu setiap tes berjalan dalam transaksi yang selalu dibatalkan.
 * Desa harus sudah tersimpan permanen karena foreign key dari basis data operasional diperiksa lewat koneksi lain.
 */
abstract class TestCase extends BaseTestCase
{
    use DatabaseTransactions;

    protected array $connectionsToTransact = ['mysql', 'operations'];
    private static bool $siap = false;

    protected function refreshApplication(): void
    {
        parent::refreshApplication();
        self::$siap = self::$siap || $this->siapkan();
    }

    private function siapkan(): bool
    {
        foreach (['mysql', 'operations'] as $k) {
            if (! str_ends_with((string) config("database.connections.$k.database"), '_test')) {
                throw new RuntimeException('Pengujian hanya boleh berjalan pada basis data berakhiran _test.');
            }
        }
        $berkas = [...glob(base_path('database/migrations/*.php')), ...glob(base_path('modules/*/Migrations/*.php')), base_path('database/seeders/PeranSeeder.php'), base_path('database/seeders/ReferensiSeeder.php'), base_path('database/seeders/MetodologiSeeder.php'), base_path('database/data/peran.php'), ...glob(base_path('database/data/referensi/*.php')), __FILE__];
        $sidik = md5(implode('', array_map('md5_file', $berkas)));
        try {
            if (DB::table('pengaturan')->where(['kunci' => 'sidik_uji', 'nilai' => json_encode($sidik)])->exists() || DB::table('pengaturan')->where(['kunci' => 'sidik_uji', 'nilai' => $sidik])->exists()) {
                return true;
            }
        } catch (\Throwable) {
            // Basis data masih kosong.
        }
        foreach (['operations', 'mysql'] as $k) {
            DB::connection($k)->getSchemaBuilder()->dropAllTables();
        }
        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('db:seed', ['--force' => true]);
        $prov = Region::create(['code' => '99', 'level' => 'provinsi', 'name' => 'Uji']);
        foreach ([['99.01', 'Utara', ['a' => 'Alfa', 'b' => 'Beta']], ['99.02', 'Selatan', ['c' => 'Gama']]] as [$kode, $nama, $desa]) {
            $kab = Region::create(['code' => $kode, 'level' => 'kabupaten', 'name' => $nama, 'parent_id' => $prov->id]);
            $kec = Region::create(['code' => "$kode.01", 'level' => 'kecamatan', 'name' => "Kota $nama", 'parent_id' => $kab->id]);
            $n = 0;
            foreach ($desa as $slug => $d) {
                $r = Region::create(['code' => "$kode.01.200".(++$n), 'level' => 'desa', 'name' => $d, 'parent_id' => $kec->id]);
                Village::create(['region_id' => $r->id, 'name' => $d, 'slug' => $slug, 'lat' => 3.5, 'lng' => 98.6]);
            }
        }
        DB::table('pengaturan')->insert(['kunci' => 'sidik_uji', 'nilai' => json_encode($sidik)]);

        return true;
    }

    protected function setUp(): void
    {
        parent::setUp();
        app(Tenancy::class)->forget();
    }

    protected function desa(string $slug = 'a'): Village { return Village::where('slug', $slug)->firstOrFail(); }

    /** Akun baru dengan peran tertentu; cakupan menunjuk slug desa atau kode wilayah. */
    protected function akun(string $peran, ?string $cakupan = 'a', array $lain = []): User
    {
        $role = Role::where('key', $peran)->firstOrFail();
        $u = User::factory()->make();
        $u->forceFill($lain + ['active' => true, 'role_id' => $role->id, 'village_id' => $role->scope === 'desa' ? $this->desa($cakupan)->id : null, 'region_id' => in_array($role->scope, ['desa', 'nasional']) ? null : Region::where('code', $cakupan)->value('id')])->save();

        return $u->fresh();
    }

    protected function masuk(string $peran, ?string $cakupan = 'a', array $lain = []): User
    {
        $u = $this->akun($peran, $cakupan, $lain);
        app(Tenancy::class)->forget();
        $this->actingAs($u);

        return $u;
    }

    /** Superadmin yang sedang memilih satu desa pada bilah atas. */
    protected function superadminDi(string $slug = 'a'): User
    {
        $u = $this->masuk('superadmin');
        $this->withSession(['village_id' => $this->desa($slug)->id]);

        return $u;
    }

    protected function di(string $slug, callable $f): mixed { return app(Tenancy::class)->runAs($this->desa($slug)->id, $f); }
}
