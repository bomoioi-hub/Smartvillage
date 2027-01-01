<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Modules\ModuleManager;
use Illuminate\Database\Seeder;

/** Aman dijalankan ulang: peran yang izinnya sudah diatur administrator tidak ditimpa. */
class PeranSeeder extends Seeder
{
    private const TINGKAT = ['l' => ['lihat'], 'r' => ['lihat', 'laporan', 'ekspor'], 'c' => ['lihat', 'laporan', 'ekspor', 'tambah', 'edit'], 'v' => ['lihat', 'laporan', 'ekspor', 'verifikasi'], 's' => ['lihat', 'laporan', 'ekspor', 'verifikasi', 'setujui'], 'f' => ModuleManager::AKSI,
        'w' => ['lihat', 'laporan', 'ekspor', 'tambah', 'edit', 'verifikasi'], 'k' => ['lihat', 'tambah', 'edit', 'hapus', 'verifikasi', 'laporan', 'ekspor']];

    public function run(ModuleManager $mm): void
    {
        $semua = $mm->permissions();
        // Izin yang baru muncul sejak versi sebelumnya; hanya ini yang ditambahkan ke peran yang sudah diatur administrator.
        $baru = array_values(array_diff($semua, Permission::pluck('name')->all()));
        Permission::insertOrIgnore(array_map(fn ($n) => ['name' => $n], $semua));
        $id = Permission::pluck('id', 'name');
        foreach (require database_path('data/peran.php') as $key => $p) {
            [$nama, $scope, $pola, $sistem] = $p + [3 => true];
            $r = Role::firstOrNew(['key' => $key]);
            if ($r->exists && ($key === 'superadmin' || $r->permissions()->exists())) {
                $r->permissions()->syncWithoutDetaching($key === 'superadmin' ? [] : $id->only(self::urai($pola, $baru))->values());
                continue;
            }
            $r->fill(['name' => $nama, 'scope' => $scope, 'is_system' => $sistem])->save();
            $r->permissions()->sync($id->only(self::urai($pola, $semua))->values());
        }
    }

    /** Pola yang lebih khusus (modul.resource) mengalahkan pola modul. */
    public static function urai(array $pola, array $semua): array
    {
        $out = array_values(array_intersect(array_map(fn ($a) => "sistem.$a", $pola['sistem'] ?? []), $semua));
        foreach ($semua as $n) {
            [$m, $r, $a] = explode('.', $n);
            $t = $m === 'sistem' ? null : ($pola["$m.$r"] ?? $pola[$m] ?? null);
            if ($t !== null && in_array($a, is_array($t) ? $t : self::TINGKAT[$t], true)) {
                $out[] = $n;
            }
        }

        return $out;
    }
}
