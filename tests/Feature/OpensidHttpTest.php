<?php

namespace Tests\Feature;

use App\Models\OpensidKoneksi;
use Illuminate\Support\Facades\Http;
use Modules\Governance\Models\Aparatur;
use Modules\Governance\Models\StatistikPenduduk;
use Modules\Opensid\Services\SinkronService;
use Tests\TestCase;

/** Balasan tiruan berbentuk JSON:API seperti internal_api OpenSID. Uji terhadap server OpenSID hidup tidak termasuk di sini. */
class OpensidHttpTest extends TestCase
{
    private function k(): OpensidKoneksi { return OpensidKoneksi::create(['village_id' => $this->desa()->id, 'metode' => 'http', 'base_url' => 'http://opensid.uji', 'interval_menit' => 1440, 'aktif' => true, 'kebijakan_konflik' => 'opensid', 'status' => 'belum_diuji']); }
    private function isi(array $d): array { return ['data' => array_map(fn ($a, $i) => ['type' => 'x', 'id' => (string) ($i + 1), 'attributes' => $a], $d, array_keys($d)), 'meta' => ['pagination' => ['total_pages' => 1]]]; }

    public function test_data_http_dipetakan_dan_nik_dibuang(): void
    {
        Http::fake(['*wilayah/administratif*' => Http::response($this->isi([['dusun' => 'Satu', 'penduduk_pria_count' => 10, 'penduduk_wanita_count' => 12, 'keluarga_aktif_count' => 6]])), '*pemerintah*' => Http::response($this->isi([['nama' => 'Kades', 'nama_jabatan' => 'Kepala Desa', 'pamong_nik' => '9900000000000001']])), '*pembangunan*' => Http::response($this->isi([['judul' => 'Jembatan', 'sumber_dana' => ['Dana Desa', 'ADD'], 'anggaran' => 5, 'tahun_anggaran' => 2026]]))]);
        $l = app(SinkronService::class)->jalankan($this->k());
        $this->assertSame('berhasil', $l->status, json_encode($l->rincian));
        $this->assertSame('tidak didukung jalur ini', $l->rincian['layanan_surat']['status']);
        $this->assertEquals(22, $this->di('a', fn () => StatistikPenduduk::where('kelompok', 'ringkasan')->where('kunci', 'penduduk')->value('jumlah')));
        $this->assertStringNotContainsString('9900000000000001', json_encode($this->di('a', fn () => Aparatur::all())));
        $this->assertSame('Dana Desa, ADD', $this->di('a', fn () => \Modules\Infrastructure\Models\Proyek::value('sumber_dana')));
    }

    public function test_html_atau_pengalihan_dianggap_gagal(): void
    {
        Http::fake(['*' => Http::response('<html>Masuk</html>')]);
        $l = app(SinkronService::class)->jalankan($this->k());
        $this->assertSame('gagal', $l->status);
        $this->assertSame(0, $this->di('a', fn () => Aparatur::count()));
    }
}
