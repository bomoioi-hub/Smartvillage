<?php

namespace Tests\Feature;

use App\Modules\ModuleManager;
use Modules\Farming\Models\Petani;
use Tests\TestCase;
use ZipArchive;

class LaporanTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->di('a', fn () => Petani::factory()->create(['nama' => '=HYPERLINK("http://jahat")', 'nik' => '1200000000000003']));
        $this->di('a', fn () => Petani::factory()->create(['nama' => 'Petani <b>Uji</b> & Rekan']));
        $this->masuk('operator_desa');
    }

    private function berkas(string $f): string { return file_get_contents($this->get("/laporan/farming/petani?format=$f")->assertOk()->baseResponse->getFile()->getPathname()); }

    public function test_layar_laporan_semua_resource_terbuka(): void
    {
        $this->masuk('superadmin');
        $this->withSession(['village_id' => $this->desa()->id]);
        foreach (app(ModuleManager::class)->resources() as $r) {
            if (! $r->hidden()) {
                $this->di('a', fn () => $r->model::factory()->create());
                $this->assertSame(200, $this->get("/laporan/{$r->module}/{$r->key}?periode=tahun")->status(), $r->id);
            }
        }
    }

    public function test_pdf_sah_dan_memuat_kepala_laporan(): void
    {
        $r = $this->get('/laporan/farming/petani?format=pdf')->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $r->getContent());
        $h = $this->get('/laporan/farming/petani?format=cetak')->assertOk();
        foreach (['Alfa', 'Sumber data', 'Dicetak oleh', auth()->user()->name] as $t) {
            $h->assertSee($t);
        }
        $h->assertSee('Petani <b>Uji</b> & Rekan')->assertDontSee('<b>Uji</b>', false)->assertDontSee('1200000000000003');
    }

    public function test_xlsx_sah_dan_angka_tetap_angka(): void
    {
        $t = tempnam(sys_get_temp_dir(), 'x');
        file_put_contents($t, $this->berkas('xlsx'));
        $z = new ZipArchive;
        $this->assertTrue($z->open($t));
        $x = $z->getFromName('xl/worksheets/sheet1.xml');
        $this->assertNotFalse(simplexml_load_string($x));
        $this->assertStringContainsString('Petani &lt;b&gt;Uji', $x);
        $this->assertStringNotContainsString('<f>', $x);
        $this->assertStringNotContainsString('1200000000000003', $x);
        unlink($t);
    }

    public function test_csv_menetralkan_rumus(): void
    {
        $c = $this->berkas('csv');
        $this->assertStringStartsWith("\xEF\xBB\xBF", $c);
        $this->assertDoesNotMatchRegularExpression('/(^|;)"?=HYPERLINK/m', $c);
        $this->assertStringNotContainsString('1200000000000003', $c);
    }

    public function test_filter_periode_dan_izin_ekspor(): void
    {
        $this->get('/laporan/farming/petani?dari=2026-02-01&sampai=2026-01-01')->assertSessionHasErrors('sampai');
        $this->masuk('kasir_bumdes');
        $this->get('/laporan/pos/penjualan')->assertOk();
        $this->get('/laporan/pos/penjualan?format=xlsx')->assertForbidden();
        $this->get('/laporan/farming/petani')->assertForbidden();
    }
}
