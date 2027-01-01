<?php

namespace Tests\Integrasi;

use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Support\Facades\DB;
use Modules\Farming\Models\Petani;
use Tests\TestCase;

/** Menjalankan mysqldump dan mysql sungguhan pada basis data _test, jadi tidak memakai transaksi. */
class CadanganTest extends TestCase
{
    private string $dir;

    public function beginDatabaseTransaction(): void {}

    protected function setUp(): void
    {
        parent::setUp();
        $this->dir = sys_get_temp_dir().'/sv-uji-'.bin2hex(random_bytes(4));
        foreach (['app/backup', 'app/private/modul/uji', 'app/public', 'framework/views', 'logs'] as $d) {
            mkdir("{$this->dir}/$d", 0755, true);
        }
        app()->useStoragePath($this->dir);
        $this->bersihkan();
    }

    protected function tearDown(): void
    {
        $this->bersihkan();
        \Illuminate\Support\Facades\File::deleteDirectory($this->dir);
        parent::tearDown();
    }

    private function bersihkan(): void
    {
        DB::table('backup')->delete();
        DB::connection('operations')->table('petani')->delete();
        DB::table('audit_log')->delete();
        DB::table('users')->where('username', 'uji.cadangan')->delete();
    }

    private function s(): BackupService { return app(BackupService::class); }

    public function test_cadangan_terenkripsi_dan_pemulihan_mengembalikan_data(): void
    {
        $p = $this->di('a', fn () => Petani::factory()->create(['nama' => 'Sebelum Cadangan', 'nik' => '1200000000000007']));
        file_put_contents("{$this->dir}/app/private/modul/uji/foto.txt", 'isi asli');
        $b = $this->s()->buat();
        $this->assertSame('berhasil', $b->status);
        $z = new \ZipArchive;
        $z->open($this->s()->path($b));
        $this->assertFalse(@$z->getFromName('db/operations.sql'));
        $z->close();

        $this->di('a', function () use ($p) {
            $p->update(['nama' => 'Sesudah Cadangan']);
            Petani::factory()->create(['nama' => 'Data Baru']);
        });
        file_put_contents("{$this->dir}/app/private/modul/uji/foto.txt", 'rusak');
        $this->s()->pulihkan($this->s()->path($b));

        $this->di('a', function () use ($p) {
            $this->assertSame(['Sebelum Cadangan'], Petani::pluck('nama')->all());
            $this->assertSame('1200000000000007', Petani::find($p->id)->nik);
        });
        $this->assertSame('isi asli', file_get_contents("{$this->dir}/app/private/modul/uji/foto.txt"));
        $pra = Backup::where('pemicu', 'pra_restore')->firstOrFail();
        $this->s()->pulihkan($this->s()->path($pra));
        $this->assertSame(2, $this->di('a', fn () => Petani::count()));
    }

    public function test_uji_pulih_memakai_basis_data_sementara_dan_membersihkannya(): void
    {
        $this->di('a', fn () => Petani::factory()->count(2)->create());
        $b = $this->s()->buat();
        $this->di('a', fn () => Petani::factory()->create());
        $h = $this->s()->ujiPulih($b);
        $this->assertSame(['cadangan' => 2, 'kini' => 3], $h['operations']['petani']);
        $this->assertSame($h['master']['villages']['kini'], $h['master']['villages']['cadangan']);
        $this->assertSame([], DB::select("show databases like '%\\_pulih\\_%'"));
        $this->assertSame(3, $this->di('a', fn () => Petani::count()));
    }

    public function test_berkas_berubah_dan_sandi_salah_ditolak(): void
    {
        $b = $this->s()->buat();
        config(['smartvillage.backup_password' => 'sandi-lain']);
        try {
            $this->s()->periksaZip($this->s()->path($b));
            $this->fail('Sandi salah seharusnya ditolak.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('BACKUP_PASSWORD', $e->getMessage());
        }
        config(['smartvillage.backup_password' => 'sandi-khusus-pengujian']);
        file_put_contents($this->s()->path($b), 'x', FILE_APPEND);
        $this->expectExceptionMessage('berubah');
        $this->s()->verifikasi($b);
    }

    public function test_tanpa_sandi_cadangan_tidak_dibuat(): void
    {
        config(['smartvillage.backup_password' => null]);
        try {
            $this->s()->buat();
            $this->fail();
        } catch (\RuntimeException) {
            $this->assertSame('gagal', Backup::latest('id')->value('status'));
            $this->assertSame([], glob("{$this->dir}/app/backup/*.zip"));
        }
    }

    public function test_pemulihan_lewat_layar_perlu_konfirmasi_dan_kata_sandi(): void
    {
        $b = $this->s()->buat();
        $u = $this->masuk('superadmin', null, ['username' => 'uji.cadangan']);
        $this->post("/sistem/backup/{$b->id}/pulihkan", ['konfirmasi' => 'ya', 'password' => 'password'])->assertSessionHasErrors('konfirmasi');
        $this->post("/sistem/backup/{$b->id}/pulihkan", ['konfirmasi' => 'PULIHKAN', 'password' => 'salah'])->assertSessionHasErrors('password');
        $this->assertSame(0, Backup::where('pemicu', 'pra_restore')->count());
        $this->actingAs($this->akunDesa());
        $this->post("/sistem/backup/{$b->id}/pulihkan", ['konfirmasi' => 'PULIHKAN', 'password' => 'password'])->assertForbidden();
        $this->artisan('sv:pulihkan', ['berkas' => $b->berkas])->expectsQuestion('Ketik PULIHKAN untuk melanjutkan', 'tidak')->expectsOutputToContain('Dibatalkan');
    }

    private function akunDesa(): \App\Models\User
    {
        DB::table('users')->where('username', 'uji.cadangan')->delete();

        return $this->akun('operator_desa', 'a', ['username' => 'uji.cadangan']);
    }
}
