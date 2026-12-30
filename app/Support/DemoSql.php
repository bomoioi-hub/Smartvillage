<?php

namespace App\Support;

use App\Models\Pengaturan;
use App\Modules\ModuleManager;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Modules\Kualitas\Services\ValidasiService;

/**
 * Kolom terenkripsi memakai APP_KEY yang berbeda di setiap pemasangan. Karena itu database/sql/demo.sql memuat data rekaan
 * dalam teks biasa dengan penanda "demo_polos", lalu dienkripsi dengan kunci setempat setelah diimpor.
 */
class DemoSql
{
    /** @return array<string,array<string>> tabel => kolom terenkripsi */
    private static function kolom(): array
    {
        $o = [];
        foreach (app(ModuleManager::class)->resources() as $r) {
            foreach ($r->fields as $k => $f) {
                $f->type === 'enc' && $o[(new $r->model)->getTable()][] = $k;
            }
        }

        return $o;
    }

    private static function setiap(string $koneksi, callable $f): int
    {
        $n = 0;
        foreach (self::kolom() as $t => $kol) {
            DB::connection($koneksi)->table($t)->orderBy('id')->select(['id', ...$kol])->chunkById(500, function ($b) use ($koneksi, $t, $kol, $f, &$n) {
                foreach ($b as $x) {
                    $u = array_filter(array_map(fn ($k) => $x->$k === null ? null : $f($x->$k), array_combine($kol, $kol)), fn ($v) => $v !== null);
                    $u && DB::connection($koneksi)->table($t)->where('id', $x->id)->update($u);
                    $n += count($u);
                }
            });
        }

        return $n;
    }

    /** Hanya untuk salinan yang akan diekspor. */
    public static function polos(): int { return self::setiap('operations', fn ($v) => Crypt::decryptString($v)); }

    /** Dipanggil saat pemasangan. Nilai yang sudah terenkripsi tidak disentuh. */
    public static function enkripsi(): int
    {
        if (! Pengaturan::where(['kunci' => 'demo_polos', 'nilai' => '1'])->exists()) {
            return 0;
        }
        $n = DB::connection('operations')->transaction(fn () => self::setiap('operations', function ($v) {
            try {
                Crypt::decryptString($v);

                return null;
            } catch (DecryptException) {
                return Crypt::encryptString($v);
            }
        }));
        self::sidik();
        Pengaturan::where('kunci', 'demo_polos')->delete();

        return $n;
    }

    /** Sidik NIK dan KK dihitung dengan APP_KEY, sehingga harus dibuat ulang setelah data berpindah pemasangan. */
    private static function sidik(): void
    {
        foreach (['penduduk' => 'nik', 'keluarga' => 'no_kk'] as $t => $k) {
            DB::connection('operations')->table($t)->whereNotNull($k)->select('id', $k)->chunkById(500, function ($b) use ($t, $k) {
                foreach ($b as $x) {
                    DB::connection('operations')->table($t)->where('id', $x->id)->update([$k.'_hash' => ValidasiService::sidik(Crypt::decryptString($x->$k))]);
                }
            });
        }
    }
}
