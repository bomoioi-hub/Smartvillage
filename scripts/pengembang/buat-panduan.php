<?php

// Menyusun docs/panduan/PANDUAN_PENGGUNA.md dari naskah di docs/panduan/naskah dan dari definisi modul serta peran,
// sehingga nama menu, isian, dan hak akses di buku selalu sama dengan aplikasinya. DOCX dan PDF dibuat oleh buat-panduan.sh.
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Role;
use App\Modules\ModuleManager;

$mm = app(ModuleManager::class);
$foto = json_decode(file_get_contents(__DIR__.'/tangkapan-layar.json'), true);
$no = 0;
$gambar = function (string $g) use ($foto, &$no): string {
    $o = '';
    foreach ($foto[$g]['halaman'] as [$n, , $ket]) {
        $f = base_path("screenshots/$g/$n.png");
        is_file($f) || throw new RuntimeException("Tangkapan layar tidak ada: $f");
        $o .= "\n![Gambar ".++$no.". $ket](../../screenshots/$g/$n.png)\n";
    }

    return $o;
};
$daftar = fn (array $x, $dan = 'dan') => count($x) < 2 ? implode('', $x) : (count($x) === 2 ? implode(" $dan ", $x) : implode(', ', array_slice($x, 0, -1)).", $dan ".end($x));

$peran = function (string $key) use ($mm, $daftar): string {
    $izin = Role::where('key', $key)->firstOrFail()->permissions->pluck('name')->flip();
    $o = "\n| Modul | Dapat mengelola | Hanya melihat |\n|---|---|---|\n";
    foreach ($mm->all() as $mk => $m) {
        $a = $b = [];
        foreach ($mm->resources($mk) as $r) {
            if ($r->hidden() || ! isset($izin["{$r->id}.lihat"])) {
                continue;
            }
            $x = $r->readonly() ? [] : array_values(array_filter(['tambah', 'edit', 'hapus', 'verifikasi', 'setujui'], fn ($k) => isset($izin["{$r->id}.$k"])));
            $x ? $a[] = $r->label().' ('.implode(', ', $x).')' : $b[] = $r->label();
        }
        if ($a || $b) {
            $o .= "| {$m['nama']} | ".(implode('; ', $a) ?: '-').' | '.(implode('; ', $b) ?: '-')." |\n";
        }
    }

    return $o;
};

$modul = function (string $mk) use ($mm, $daftar): string {
    $o = '';
    foreach ($mm->resources($mk) as $r) {
        if ($r->hidden()) {
            continue;
        }
        $o .= "\n#### {$r->label()}\n\n";
        $isi = array_filter($r->fields, fn ($f) => ! $f->system);
        $w = array_values(array_map(fn ($f) => $f->label, array_filter($isi, fn ($f) => $f->required && $f->type !== 'bool')));
        $p = array_values(array_map(fn ($f) => $f->label, array_filter($isi, fn ($f) => ! $f->required || $f->type === 'bool')));
        $bantu = array_values(array_filter(array_map(fn ($f) => $f->help ? "**{$f->label}.** {$f->help}" : null, $isi)));
        if ($r->mirror()) {
            $o .= "Buka menu {$r->label()} untuk melihat data yang disalin dari OpenSID. Data ini tidak ditambah atau diubah di sini. Perbaiki di OpenSID, lalu jalankan sinkronisasi.\n";
        } elseif ($r->readonly()) {
            $o .= "Halaman ini terisi otomatis dari transaksi, jadi tidak memiliki tombol Tambah. Pakai saringan di bagian atas untuk mencari, lalu tekan barisnya untuk membuka rincian.\n";
        } else {
            $o .= "Buka menu {$r->label()}, tekan Tambah, lalu isi ".$daftar(array_map(fn ($x) => mb_strtolower($x, 'UTF-8') === $x ? $x : $x, $w)).'.'.($p ? ' Isian '.$daftar($p).' boleh dikosongkan atau dibiarkan pada nilai awalnya.' : '')." Tekan Simpan. Untuk memperbaiki, buka barisnya lalu tekan Ubah.\n";
            $bantu && $o .= "\n".implode(' ', $bantu)."\n";
        }
        $r->sensitive() && $o .= "\nData ini dilindungi. Setiap pembukaannya tercatat di audit log beserta nama pengguna dan waktunya.\n";
    }

    return $o;
};

$isi = compact('gambar', 'peran', 'modul');
$s = '';
foreach (glob(base_path('docs/panduan/naskah/*.md')) as $f) {
    $s .= trim(preg_replace_callback('/^\{\{(gambar|peran|modul) ([a-z_-]+)\}\}$/m', fn ($m) => trim($isi[$m[1]]($m[2])), file_get_contents($f)))."\n\n";
}
file_put_contents(base_path('docs/panduan/PANDUAN_PENGGUNA.md'), "<!-- Dibuat oleh scripts/pengembang/buat-panduan.sh. Sunting naskahnya di docs/panduan/naskah. -->\n\n".$s);
echo preg_match_all('/^# /m', $s)." bab, $no gambar, ".str_word_count($s)." kata\n";
