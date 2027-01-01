<?php

namespace Tests\Feature;

use App\Models\Pengaturan;
use App\Services\MfaService;
use App\Support\Totp;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class KeamananAkunTest extends TestCase
{
    private const SANDI = 'password';

    private function bermfa(string $peran = 'kepala_desa'): array
    {
        $u = $this->akun($peran, 'a', ['password' => self::SANDI]);
        $r = Totp::rahasia();

        return [$u, $r, app(MfaService::class)->aktifkan($u, $r, 0)];
    }

    /** Vektor uji RFC 6238 lampiran B (SHA1, 8 angka). */
    public function test_totp_sesuai_rfc_6238(): void
    {
        $k = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';
        foreach ([59 => '94287082', 1111111109 => '07081804', 1111111111 => '14050471', 1234567890 => '89005924', 2000000000 => '69279037', 20000000000 => '65353130'] as $t => $kode) {
            $this->assertSame($kode, Totp::kode($k, intdiv($t, 30), 8));
        }
        $this->assertMatchesRegularExpression('/^[A-Z2-7]{32}$/', Totp::rahasia());
    }

    public function test_kata_sandi_saja_tidak_cukup_bila_mfa_aktif(): void
    {
        [$u, $r] = $this->bermfa();
        $this->post('/masuk', ['username' => $u->username, 'password' => self::SANDI])->assertRedirect('/masuk/kode');
        $this->assertGuest();
        $this->get('/dasbor')->assertRedirect('/masuk');
        $this->post('/masuk/kode', ['kode' => '000000'])->assertSessionHasErrors('kode');
        $this->assertGuest();
        $kode = Totp::kode($r, intdiv(time(), 30));
        $this->post('/masuk/kode', ['kode' => $kode])->assertRedirect('/dasbor');
        $this->assertAuthenticatedAs($u);
        $this->assertFalse(app(MfaService::class)->periksa($u, $kode), 'Kode yang sama tidak boleh berlaku dua kali.');
    }

    public function test_kode_cadangan_hanya_sekali_dan_rahasia_terenkripsi(): void
    {
        [$u, $r, $c] = $this->bermfa();
        $m = app(MfaService::class);
        $this->assertTrue($m->periksa($u, strtoupper($c[0])));
        $this->assertFalse($m->periksa($u, $c[0]));
        $mentah = \DB::table('users')->find($u->id);
        $this->assertStringNotContainsString($r, $mentah->mfa_rahasia);
        $this->assertStringNotContainsString($c[1], $mentah->mfa_cadangan);
        $this->assertArrayNotHasKey('mfa_rahasia', $u->fresh()->toArray());
    }

    public function test_percobaan_kode_dibatasi(): void
    {
        [$u] = $this->bermfa();
        $this->post('/masuk', ['username' => $u->username, 'password' => self::SANDI]);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/masuk/kode', ['kode' => '111111']);
        }
        $this->assertTrue(RateLimiter::tooManyAttempts('mfa:'.$u->id, 5));
        $this->postJson('/masuk/kode', ['kode' => '111111'])->assertStatus(429);
    }

    public function test_api_meminta_kode(): void
    {
        [$u, $r] = $this->bermfa();
        $d = ['username' => $u->username, 'password' => self::SANDI, 'perangkat' => 'uji'];
        $this->postJson('/api/v1/masuk', $d)->assertStatus(422)->assertJsonValidationErrors('kode');
        $this->postJson('/api/v1/masuk', $d + ['kode' => Totp::kode($r, intdiv(time(), 30))])->assertOk()->assertJsonStructure(['token']);
    }

    public function test_kewajiban_mfa_untuk_peran_penting(): void
    {
        Pengaturan::updateOrCreate(['kunci' => 'mfa_wajib'], ['nilai' => '1']);
        $this->app->forgetInstance('pengaturan');
        $this->masuk('kepala_desa');
        $this->get('/dasbor')->assertRedirect('/keamanan');
        $this->get('/keamanan')->assertOk()->assertSee('wajib memakai');
        $this->masuk('kasir_bumdes');
        $this->get('/dasbor')->assertOk();
    }

    public function test_pengaktifan_lewat_layar(): void
    {
        $u = $this->masuk('sekretaris_desa', 'a', ['password' => self::SANDI]);
        $this->get('/keamanan')->assertOk()->assertSee('data:image/png;base64', false);
        $r = session('mfa_baru');
        $this->post('/keamanan/mfa', ['kode' => '123', 'current_password' => self::SANDI])->assertSessionHasErrors('kode');
        $this->post('/keamanan/mfa', ['kode' => Totp::kode($r, intdiv(time(), 30)), 'current_password' => self::SANDI])->assertSessionHas('kode_cadangan');
        $this->assertNotNull($u->fresh()->mfa_aktif_pada);
    }

    public function test_operator_tidak_dapat_mengambil_alih_akun_kepala_desa(): void
    {
        $k = $this->akun('kepala_desa');
        $this->masuk('operator_desa');
        $d = ['name' => $k->name, 'username' => $k->username, 'role_id' => $k->role_id, 'village_id' => $k->village_id, 'active' => 1, 'password' => 'SandiBaru12345'];
        $this->post("/sistem/pengguna/{$k->id}", $d)->assertForbidden();
        $this->post('/sistem/pengguna', ['username' => 'kades.palsu'] + $d)->assertForbidden();
        $this->assertSame($k->password, $k->fresh()->password);
        $this->masuk('admin_kecamatan', '99.01.01');
        $this->post("/sistem/pengguna/{$k->id}", $d)->assertRedirect('/sistem/pengguna');
    }

    public function test_reset_sandi_oleh_admin_mencabut_token_api(): void
    {
        $k = $this->akun('kasir_bumdes');
        $k->createToken('lama');
        $this->superadminDi();
        $this->post("/sistem/pengguna/{$k->id}", ['name' => $k->name, 'username' => $k->username, 'role_id' => $k->role_id, 'village_id' => $k->village_id, 'active' => 1, 'password' => 'SandiBaru12345'])->assertRedirect();
        $this->assertSame(0, $k->tokens()->count());
    }

    public function test_api_menyamarkan_kontak_untuk_peran_yang_hanya_melihat(): void
    {
        $p = $this->di('a', fn () => \Modules\Complaints\Models\Pengaduan::factory()->create(['kontak_pelapor' => '081234567890', 'nama_pelapor' => 'Pelapor Rahasia']));
        $this->actingAs($this->akun('pengelola_bumdes'), 'sanctum')->getJson("/api/v1/data/complaints/pengaduan/{$p->id}")->assertForbidden();
        $this->actingAs($this->akun('kaur_pemerintahan'), 'sanctum')->getJson("/api/v1/data/complaints/pengaduan/{$p->id}")->assertOk()->assertJsonMissing(['kontak_pelapor' => '081234567890'])->assertJsonPath('data.kontak_pelapor', '••••••••7890');
    }

    public function test_token_milik_orang_lain_tidak_dapat_dicabut(): void
    {
        $t = $this->akun('kasir_bumdes')->createToken('x')->accessToken;
        $this->masuk('kepala_desa');
        $this->delete('/keamanan/token/'.$t->id)->assertNotFound();
    }
}
