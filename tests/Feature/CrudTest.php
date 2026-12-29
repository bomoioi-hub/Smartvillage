<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Modules\ModuleManager;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CrudTest extends TestCase
{
    private static function galat(): string { $e = session('errors'); return json_encode(is_object($e) ? $e->getMessages() : $e); }

    private function isian($r): array
    {
        $d = $r->model::factory()->raw();
        $o = [];
        foreach ($r->formFields() as $n => $f) {
            $v = $d[$n] ?? null;
            $o[$n] = match (true) {
                $f->is('image') && $f->required => UploadedFile::fake()->image('a.jpg', 40, 40),
                $f->is('file') && $f->required => UploadedFile::fake()->create('a.pdf', 5, 'application/pdf'),
                $f->is('enc') && $n === 'nik' => '1200000000000001',
                $f->is('fk') => is_callable($v) ? $v() : $v,
                $v instanceof \DateTimeInterface => $v->format('Y-m-d H:i:s'),
                is_bool($v) => (int) $v,
                default => $v,
            };
        }

        return array_filter($o, fn ($v) => $v !== null);
    }

    public function test_tambah_lihat_ubah_hapus_semua_resource_lewat_layar(): void
    {
        Storage::fake('local');
        $this->masuk('superadmin');
        $this->withSession(['village_id' => $this->desa()->id]);
        $n = 0;
        foreach (app(ModuleManager::class)->resources() as $r) {
            if ($r->readonly() || $r->hidden()) {
                continue;
            }
            $u = "/modul/{$r->module}/{$r->key}";
            $isi = $this->di('a', fn () => $this->isian($r));
            $this->get($u)->assertOk();
            $this->get("$u/tambah")->assertOk();
            $h = $this->post($u, $isi);
            $this->assertNull($h->exception, $r->id.': '.$h->exception?->getMessage().' '.self::galat());
            $id = (int) basename((string) $h->headers->get('Location'));
            $this->assertGreaterThan(0, $id, "{$r->id} ".self::galat());
            $this->get("$u/$id")->assertOk();
            $this->get("$u/$id/ubah")->assertOk();
            $isi = array_filter($isi, fn ($v) => ! $v instanceof UploadedFile);
            $h = $this->put("$u/$id", $isi);
            $this->assertStringEndsWith("$u/$id", (string) $h->headers->get('Location'), "{$r->id} ".$h->exception?->getMessage());
            $h = $this->delete("$u/$id");
            $this->assertStringEndsWith($u, (string) $h->headers->get('Location'), "hapus {$r->id}: ".session('peringatan').$h->exception?->getMessage());
            $this->assertNull($r->model::find($id), $r->id);
            $n++;
        }
        $this->assertGreaterThan(50, $n);
    }

    public function test_kolom_wajib_ditolak_bila_kosong(): void
    {
        $this->masuk('superadmin');
        $this->withSession(['village_id' => $this->desa()->id]);
        foreach (app(ModuleManager::class)->resources() as $r) {
            if ($r->readonly() || $r->hidden()) {
                continue;
            }
            $wajib = array_keys(array_filter($r->formFields(), fn ($f) => $f->required && ! $f->is('bool')));
            $this->postJson("/modul/{$r->module}/{$r->key}", [])->assertStatus(422)->assertJsonValidationErrors($wajib);
        }
    }

    public function test_data_yang_masih_dipakai_tidak_terhapus(): void
    {
        $this->masuk('superadmin');
        $this->withSession(['village_id' => $this->desa()->id]);
        $l = $this->di('a', fn () => \Modules\Farming\Models\Lahan::factory()->create());
        $this->from('/dasbor')->delete("/modul/farming/petani/{$l->petani_id}")->assertSessionHas('peringatan');
        $this->assertNotNull($this->di('a', fn () => \Modules\Farming\Models\Petani::find($l->petani_id)));
    }

    public function test_perubahan_tercatat_pada_audit_tanpa_membocorkan_nik(): void
    {
        $this->masuk('operator_desa');
        $r = app(ModuleManager::class)->resource('farming.petani');
        $isi = $this->di('a', fn () => $this->isian($r)) + ['nik' => '1200000000000001'];
        $this->post('/modul/farming/petani', $isi)->assertSessionHasNoErrors();
        $a = AuditLog::where(['objek' => 'farming.petani', 'aksi' => 'tambah'])->latest('id')->first();
        $this->assertNotNull($a);
        $this->assertStringNotContainsString('1200000000000001', json_encode($a->toArray()));
        $mentah = \DB::connection('operations')->table('petani')->where('id', $a->objek_id)->first();
        $this->assertStringNotContainsString('1200000000000001', json_encode($mentah));
    }
}
