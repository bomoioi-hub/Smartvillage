<?php

namespace Tests\Feature;

use App\Models\Webhook;
use App\Models\WebhookKiriman;
use App\Services\WebhookService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Modules\Farming\Models\KelompokTani;
use Modules\Gis\Models\ObjekPeta;
use Modules\Integrasi\Services\HttpAman;
use Tests\TestCase;

class PengelolaanApiTest extends TestCase
{
    protected function tearDown(): void
    {
        HttpAman::$dns = null;
        parent::tearDown();
    }

    public function test_openapi_sesuai_definisi_dan_tanpa_kolom_identitas(): void
    {
        $j = $this->getJson('/api/v1/openapi.json')->assertOk()->json();
        $this->assertSame('3.0.3', $j['openapi']);
        $this->assertArrayHasKey('/v1/data/farming/kelompok_tani', $j['paths']);
        $this->assertArrayNotHasKey('nik', $j['components']['schemas']['penduduk']['properties']);
        foreach ($j['paths'] as $p => $op) {
            foreach ($op as $m => $o) {
                preg_match_all('/\{(\w+)\}/', $p, $x);
                $this->assertSame($x[1], array_values(array_column(array_filter($o['parameters'] ?? [], fn ($q) => $q['in'] === 'path'), 'name')), "$m $p");
            }
        }
        preg_match_all('~#/components/schemas/(\w+)~', json_encode($j, JSON_UNESCAPED_SLASHES), $r);
        $this->assertSame([], array_values(array_diff(array_unique($r[1]), array_keys($j['components']['schemas']))));
        $this->getJson('/api/v1/kesehatan')->assertOk()->assertJson(['status' => 'sehat']);
    }

    public function test_idempotency_key_mencegah_data_ganda_dan_log_tercatat(): void
    {
        $u = $this->akun('operator_desa');
        $t = $u->createToken('uji')->plainTextToken;
        $h = ['Authorization' => "Bearer $t", 'Idempotency-Key' => 'kunci-uji-001'];
        $d = $this->di('a', fn () => array_diff_key(KelompokTani::factory()->raw(), ['village_id' => 1]));
        $a = $this->postJson('/api/v1/data/farming/kelompok_tani', $d, $h)->assertCreated()->json('data.id');
        $this->postJson('/api/v1/data/farming/kelompok_tani', $d, $h)->assertCreated()->assertHeader('Idempotency-Replayed', 'true')->assertJsonPath('data.id', $a);
        $this->assertSame(1, $this->di('a', fn () => KelompokTani::count()));
        $this->postJson('/api/v1/data/farming/kelompok_tani', ['lain' => 1] + $d, $h)->assertStatus(422);
        $this->assertSame([201, 201, 422], DB::table('log_api')->where('user_id', $u->id)->orderBy('id')->pluck('status')->all());
    }

    public function test_webhook_bertanda_tangan_diulang_dan_dibatasi_desa(): void
    {
        HttpAman::$dns = fn () => ['93.184.216.34'];
        $this->masuk('admin_desa');
        foreach (['http://contoh.id/x', 'https://127.0.0.1/x', 'https://localhost/x', 'https://169.254.169.254/latest'] as $x) {
            $this->post('/sistem/api/webhook', ['nama' => 'x', 'url' => $x, 'peristiwa' => ['farming.panen.*']])->assertSessionHasErrors('url');
        }
        $this->post('/sistem/api/webhook', ['nama' => 'x', 'url' => 'https://penerima.contoh.id/x', 'peristiwa' => ['mbg.tidak_ada.*']])->assertSessionHasErrors('peristiwa');
        $k = $this->post('/sistem/api/webhook', ['nama' => 'Uji', 'url' => 'https://penerima.contoh.id/x', 'peristiwa' => ['gis.objek_peta.*']])->assertSessionHasNoErrors()->getSession()->get('rahasia_baru');
        $this->assertSame(48, strlen($k));
        $this->assertStringNotContainsString($k, DB::table('webhook')->value('rahasia'));
        $this->get('/sistem/api')->assertOk()->assertSee('penerima.contoh.id');
        app()->forgetScopedInstances();
        $this->di('a', fn () => ObjekPeta::factory()->create(['nama' => 'Rahasia Nama']));
        $this->di('b', fn () => ObjekPeta::factory()->create());
        $this->assertSame(1, WebhookKiriman::count());
        Http::fakeSequence()->push('', 500)->push('', 200);
        $s = app(WebhookService::class);
        $s->kirimMenunggu();
        $x = WebhookKiriman::first();
        $this->assertSame(['menunggu', 1, 500], [$x->status, $x->percobaan, $x->kode_http]);
        $this->assertSame(0, $s->kirimMenunggu());
        $this->travel(2)->minutes();
        $s->kirimMenunggu();
        $this->assertSame('terkirim', $x->fresh()->status);
        Http::assertSent(fn ($r) => $r->header('X-SmartVillage-Signature')[0] === WebhookService::tanda($k, $r->body()) && ! str_contains($r->body(), 'Rahasia Nama'));
        // Nama host yang mengarah ke jaringan internal ditolak saat pengiriman.
        HttpAman::$dns = fn () => ['10.0.0.5'];
        $this->post('/sistem/api/webhook/'.Webhook::first()->id, ['aksi' => 'uji'])->assertSessionHas('peringatan');
        $this->masuk('admin_desa', 'b');
        $this->post('/sistem/api/webhook/'.Webhook::first()->id, ['aksi' => 'hapus'])->assertNotFound();
    }

    public function test_token_dibuat_dengan_sandi_diputar_dan_dicabut(): void
    {
        $u = $this->akun('admin_desa');
        $u->forceFill(['password' => 'Sandi-Uji-2027'])->save();
        $this->actingAs($u->fresh())->post('/sistem/api/token', ['nama' => 'Aplikasi', 'hari' => 30, 'password' => 'salah'])->assertSessionHasErrors('password');
        $a = $this->post('/sistem/api/token', ['nama' => 'Aplikasi', 'hari' => 30, 'password' => 'Sandi-Uji-2027'])->assertSessionHasNoErrors()->assertSessionHas('token_baru')->getSession()->get('token_baru');
        $id = $u->tokens()->value('id');
        $b = $this->post("/sistem/api/token/$id/putar")->getSession()->get('token_baru');
        $this->assertNotSame($a, $b);
        $this->assertSame(1, $u->tokens()->count());
        $this->delete('/sistem/api/token/'.$u->tokens()->value('id'));
        $this->assertSame(0, $u->tokens()->count());
        $this->flushSession();
        $this->masuk('kasir_bumdes');
        $this->get('/sistem/api')->assertForbidden();
    }

    public function test_pencarian_umum_dan_pemulihan_data_terhapus_mengikuti_desa(): void
    {
        $a = $this->di('a', fn () => ObjekPeta::factory()->create(['nama' => 'Jembatan Kenanga']));
        $this->di('b', fn () => ObjekPeta::factory()->create(['nama' => 'Jembatan Melati']));
        $this->masuk('operator_desa');
        $this->get('/cari?q=jembatan')->assertOk()->assertSee('Jembatan Kenanga')->assertDontSee('Jembatan Melati');
        $this->di('a', fn () => $a->delete());
        $this->get('/sistem/sampah?jenis=gis.objek_peta')->assertOk()->assertSee('Jembatan Kenanga');
        $this->masuk('operator_desa', 'b');
        $this->post('/sistem/sampah', ['jenis' => 'gis.objek_peta', 'id' => $a->id])->assertNotFound();
        $this->masuk('operator_desa');
        $this->post('/sistem/sampah', ['jenis' => 'gis.objek_peta', 'id' => $a->id])->assertSessionHas('sukses');
        $this->assertFalse($a->fresh()->trashed());
        $this->masuk('bpd');
        $this->post('/sistem/sampah', ['jenis' => 'gis.objek_peta', 'id' => $a->id])->assertForbidden();
    }

    public function test_impor_dan_ekspor_kml_csv(): void
    {
        $this->masuk('operator_desa');
        $kml = '<?xml version="1.0"?><kml xmlns="http://www.opengis.net/kml/2.2"><Document><Placemark><name>Batas &amp; Uji</name><Polygon><outerBoundaryIs><LinearRing><coordinates>98.1,3.1,0 98.2,3.1,0 98.2,3.2,0 98.1,3.1,0</coordinates></LinearRing></outerBoundaryIs></Polygon></Placemark></Document></kml>';
        $up = fn ($n, $i) => $this->post('/gis/impor', ['lapisan' => 'lainnya', 'berkas' => \Illuminate\Http\UploadedFile::fake()->createWithContent($n, $i)]);
        $up('a.kml', $kml)->assertSessionHasNoErrors();
        $up('b.csv', "nama;lat;lng\n=1+1;3,5;98,6\n")->assertSessionHasNoErrors();
        $up('c.csv', "nama,lat,lng\nX,abc,98\n")->assertSessionHasErrors('berkas');
        $up('d.kml', '<!DOCTYPE x [<!ENTITY a SYSTEM "file:///etc/passwd">]><kml>&a;</kml>')->assertSessionHasErrors('berkas');
        $this->di('a', fn () => $this->assertSame(['Batas & Uji', '=1+1'], ObjekPeta::orderBy('id')->pluck('nama')->all()));
        $x = $this->get('/gis/ekspor?format=kml')->assertOk()->getContent();
        $this->assertStringContainsString('98.1,3.1 98.2,3.1', $x);
        $this->assertStringContainsString('Batas &amp; Uji', $x);
        $this->assertStringContainsString("'=1+1", $this->get('/gis/ekspor?format=csv')->getContent());
    }

    public function test_pwa_hanya_menandai_halaman_umum(): void
    {
        $this->get('/manifest.webmanifest')->assertOk()->assertJsonPath('display', 'standalone');
        $this->get('/sw.js')->assertOk()->assertHeader('Service-Worker-Allowed', '/')->assertDontSee('__VERSI__');
        $this->get('/luring')->assertOk();
        $this->get('/desa/a')->assertHeader('X-Portal-Umum', '1');
        $this->masuk('operator_desa');
        $this->get('/desa/a')->assertHeaderMissing('X-Portal-Umum');
        $this->get('/dasbor')->assertHeaderMissing('X-Portal-Umum');
    }
}
