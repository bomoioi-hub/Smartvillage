<?php

namespace App\Modules;

use App\Models\Modul;
use App\Support\Tenancy;
use Illuminate\Support\Facades\Schema;

/** Memuat definisi modul dari folder modules/ dan mengetahui modul mana yang aktif. */
class ModuleManager
{
    public const AKSI = ['lihat', 'tambah', 'edit', 'hapus', 'verifikasi', 'setujui', 'laporan', 'ekspor'];

    /** Izin di luar resource modul: kunci => [label, aksi]. */
    public const SISTEM = [
        'pengguna' => ['Pengguna', ['lihat', 'tambah', 'edit', 'hapus']], 'peran' => ['Peran', ['lihat', 'tambah', 'edit', 'hapus']],
        'wilayah' => ['Wilayah dan identitas desa', ['lihat', 'tambah', 'edit', 'hapus', 'setujui', 'ekspor']], 'registrasi' => ['Registrasi desa', ['lihat', 'tambah', 'edit', 'verifikasi', 'setujui']],
        'modul' => ['Modul', ['lihat', 'tambah', 'edit', 'hapus']], 'pengaturan' => ['Pengaturan', ['lihat', 'tambah', 'edit', 'hapus']], 'opensid' => ['Integrasi OpenSID', ['lihat', 'tambah', 'edit', 'hapus']],
        'api' => ['API dan webhook', ['lihat', 'edit']],
        'backup' => ['Cadangan', ['lihat', 'tambah', 'edit', 'hapus', 'setujui']], 'audit' => ['Audit log', ['lihat']],
    ];

    /** @var array<string, array> */
    private array $modules = [];
    /** @var array<string, Resource> */
    private array $resources = [];
    private ?array $status = null;

    public function __construct()
    {
        foreach (glob(base_path('modules/*/module.php')) as $file) {
            $m = require $file;
            $m['path'] = dirname($file);
            $this->modules[$m['key']] = $m;
        }
        uasort($this->modules, fn ($a, $b) => $a['urutan'] <=> $b['urutan']);
        foreach ($this->modules as $key => $m) {
            foreach ($m['resources'] as $r => $def) {
                $this->resources["$key.$r"] = new Resource($key, $r, $def);
            }
        }
    }

    public function all(): array { return $this->modules; }
    public function get(string $key): ?array { return $this->modules[$key] ?? null; }
    /** @return array<string, Resource> */
    public function resources(?string $module = null): array
    {
        return $module ? array_filter($this->resources, fn ($r) => $r->module === $module) : $this->resources;
    }

    public function resource(string $id): Resource
    {
        return $this->resources[$id] ?? abort(404);
    }

    public function forModel(object|string $model): ?Resource
    {
        $class = is_object($model) ? $model::class : $model;
        foreach ($this->resources as $r) {
            if ($r->model === $class) {
                return $r;
            }
        }

        return null;
    }

    /** Aktif bila tidak dimatikan secara global maupun untuk desa yang sedang dibuka. */
    public function enabled(string $key, ?int $villageId = null): bool
    {
        if (! isset($this->modules[$key])) {
            return false;
        }
        if ($this->modules[$key]['inti'] ?? false) {
            return true;
        }
        $this->status ??= Schema::hasTable('modul')
            ? ['global' => Modul::pluck('aktif', 'kunci')->all(), 'desa' => \DB::table('modul_desa')->get()->groupBy('village_id')->map(fn ($g) => $g->pluck('aktif', 'modul_kunci')->all())->all()]
            : ['global' => [], 'desa' => []];
        if (! ($this->status['global'][$key] ?? true)) {
            return false;
        }
        $villageId ??= app(Tenancy::class)->activeId();

        return (bool) ($villageId ? ($this->status['desa'][$villageId][$key] ?? true) : true);
    }

    /** Data jenis ini dapat dipulihkan oleh pengguna sekarang setelah dihapus. */
    public function pulih(Resource $r): bool { return ! $r->hidden() && ! $r->readonly() && ! $r->light() && $r->can('hapus') && $this->enabled($r->module); }

    public function bisaMemulihkan(): bool
    {
        foreach ($this->resources() as $r) {
            if ($this->pulih($r)) {
                return true;
            }
        }

        return false;
    }

    public function forget(): void { $this->status = null; }

    /** Seluruh nama izin yang dikenal sistem. */
    public function permissions(): array
    {
        $out = [];
        foreach ($this->resources as $r) {
            if ($r->hidden()) {
                continue;
            }
            foreach (self::AKSI as $a) {
                $out[] = "{$r->id}.$a";
            }
        }
        foreach (self::SISTEM as $s => [, $aksi]) {
            foreach ($aksi as $a) {
                $out[] = "sistem.$s.$a";
            }
        }

        return $out;
    }
}
