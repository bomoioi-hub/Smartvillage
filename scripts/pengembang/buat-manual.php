<?php

// Menyusun tiga buku peran: USER_MANUAL.md, ADMIN_MANUAL.md, dan SUPERADMIN_MANUAL.md.
// Naskah ada di docs/panduan, sedangkan hak akses diambil dari peran bawaan supaya selalu sama dengan aplikasinya.
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Role;
use App\Modules\ModuleManager;

$mm = app(ModuleManager::class);
$naskah = require base_path('docs/panduan/peran.php');
$foto = json_decode(file_get_contents(__DIR__.'/tangkapan-layar.json'), true);
$baca = fn (string $f) => trim(file_get_contents(base_path("docs/panduan/$f.md")));
$admin = ['admin_desa', 'admin_kecamatan', 'admin_kabupaten', 'admin_provinsi', 'admin_nasional', 'auditor', 'supervisor_data', 'petugas_verifikasi', 'operator_desa'];
$izin = function (Role $r) use ($mm): string {
    $n = $r->permissions->pluck('name')->flip();
    $o = "| Modul | Dapat mengelola | Hanya melihat |\n|---|---|---|\n";
    $ada = false;
    foreach ($mm->all() as $k => $m) {
        $a = $b = [];
        foreach ($mm->resources($k) as $x) {
            if ($x->hidden() || ! isset($n["{$x->id}.lihat"])) {
                continue;
            }
            $t = $x->readonly() ? [] : array_filter(['tambah', 'edit', 'hapus', 'verifikasi', 'setujui'], fn ($y) => isset($n["{$x->id}.$y"]));
            $t ? $a[] = $x->label().' ('.implode(', ', $t).')' : $b[] = $x->label();
        }
        if ($a || $b) {
            $ada = true;
            $o .= "| {$m['nama']} | ".(implode('; ', $a) ?: '-').' | '.(implode('; ', $b) ?: '-')." |\n";
        }
    }
    $s = $n->keys()->filter(fn ($x) => str_starts_with($x, 'sistem.'))->map(fn ($x) => str_replace('_', ' ', explode('.', $x, 2)[1]))->groupBy(fn ($x) => explode('.', $x)[0])->map(fn ($v, $k) => $k.' ('.$v->map(fn ($x) => explode('.', $x)[1] ?? '')->implode(', ').')')->implode('; ');

    return ($ada ? $o : '').($s ? "\nPada menu Sistem, peran ini memegang izin $s.\n" : '');
};
$peran = function (string $k) use ($naskah, $foto, $izin): string {
    [$arti, $langkah, $contoh, $masalah] = $naskah[$k];
    $r = Role::where('key', $k)->firstOrFail();
    $o = "# {$r->name}\n\n$arti\n\n## Langkah kerja\n\n$langkah\n\n";
    foreach ($foto[$k]['halaman'] as [$f, , $ket]) {
        is_file(base_path("screenshots/$k/$f.png")) || throw new RuntimeException("Gambar $k/$f tidak ada.");
        $o .= "![$ket](../../screenshots/$k/$f.png)\n\n";
    }

    return $o."## Contoh kasus\n\n$contoh\n\n## Bila ada masalah\n\n$masalah\n\n## Hak akses bawaan\n\n".$izin($r)."\n";
};
$kepala = fn (string $j, string $isi) => "---\ntitle: \"$j\"\nsubtitle: \"SmartVillage AI ".config('smartvillage.versi')." - ".config('smartvillage.nama_rilis')."\"\nlang: id\n---\n\n<!-- Dibuat oleh scripts/pengembang/buat-panduan.sh dari docs/panduan. Jangan disunting langsung. -->\n\n# Tentang buku ini\n\n$isi\n\nSeluruh gambar diambil dari aplikasi yang berjalan dengan data rekaan. Administrator dapat mengubah izin, sehingga tabel hak akses pada buku ini menggambarkan keadaan bawaan. SmartVillage AI digagas di Universitas Sumatera Utara oleh Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs., Prof. Dr. Syahril Efendi, S.Si., M.I.T., dan Prof. Dr. Tamrin, M.Sc. Pencantuman nama ini bukan pernyataan pengesahan resmi universitas atau pemerintah.\n\n";
$buku = [
    'user-manual/USER_MANUAL' => $kepala('Panduan Pengguna', 'Buku ini ditujukan bagi perangkat desa, petugas layanan, pengelola usaha, peneliti, dan warga. Baca bab masuk dan mengenal layar, lalu langsung ke bab peran Anda. Rincian setiap isian ada pada buku panduan lengkap di [PANDUAN_PENGGUNA.md](../panduan/PANDUAN_PENGGUNA.md).').$baca('umum')."\n\n".implode("\n", array_map($peran, array_diff(array_keys($naskah), $admin))).$baca('masalah')."\n",
    'admin-manual/ADMIN_MANUAL' => $kepala('Panduan Administrator', 'Buku ini ditujukan bagi administrator desa sampai nasional, operator, serta petugas yang mengawasi dan memverifikasi data. Pengaturan server dan cadangan dibahas pada [SUPERADMIN_MANUAL.md](../superadmin-manual/SUPERADMIN_MANUAL.md).').$baca('umum')."\n\n".implode("\n", array_map($peran, $admin)).$baca('masalah')."\n",
    'superadmin-manual/SUPERADMIN_MANUAL' => $kepala('Panduan Super Administrator', 'Buku ini ditujukan bagi orang yang memasang dan menjaga sistem. Langkah pemasangannya ada pada [INSTALLATION_XAMPP.md](../installation/INSTALLATION_XAMPP.md) untuk Windows dan [INSTALLATION_VPS.md](../deployment/INSTALLATION_VPS.md) untuk server.').$baca('umum')."\n\n".$baca('superadmin')."\n\n".$baca('masalah')."\n",
];
foreach ($buku as $f => $isi) {
    @mkdir(dirname(base_path("docs/$f.md")), 0755, true);
    file_put_contents(base_path("docs/$f.md"), $isi);
    echo basename($f).' '.preg_match_all('/^# /m', $isi).' bab, '.preg_match_all('/!\[/', $isi)." gambar\n";
}
