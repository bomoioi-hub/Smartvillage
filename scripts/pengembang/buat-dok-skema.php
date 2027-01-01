<?php

// Menulis docs/architecture/DATABASE_SCHEMA.md dan docs/architecture/ERD.md dari basis data yang sedang dipakai, sehingga dokumen selalu sama dengan tabelnya.
require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Modules\ModuleManager;
use Illuminate\Support\Facades\DB;

$mm = app(ModuleManager::class);
$db = ['master' => config('database.connections.mysql.database'), 'operations' => config('database.connections.operations.database')];
$nama = ['master' => 'smart_village_master', 'operations' => 'smart_village_operations'];
$kolom = $fk = $idx = [];
foreach ($db as $k => $d) {
    foreach (DB::select('select table_name t, column_name c, column_type y, is_nullable n, column_key i from information_schema.columns where table_schema = ? order by table_name, ordinal_position', [$d]) as $r) {
        $kolom[$k][$r->t][$r->c] = $r;
    }
    foreach (DB::select('select table_name t, column_name c, referenced_table_schema s, referenced_table_name rt, referenced_column_name rc from information_schema.key_column_usage where table_schema = ? and referenced_table_name is not null', [$d]) as $r) {
        $fk[$k][$r->t][$r->c] = [$r->s === $db['master'] ? 'master' : 'operations', $r->rt, $r->rc];
    }
    foreach (DB::select('select table_name t, index_name i, non_unique u, group_concat(column_name order by seq_in_index) c from information_schema.statistics where table_schema = ? group by 1, 2, 3', [$d]) as $r) {
        $idx[$k][$r->t][] = ($r->i === 'PRIMARY' ? 'PRIMARY' : ($r->u ? 'INDEX' : 'UNIQUE')).' ('.str_replace(',', ', ', $r->c).')';
    }
}
$grup = ['Platform' => ['master', array_keys($kolom['master'])]];
$ket = [];
foreach ($mm->all() as $mk => $m) {
    $t = [];
    foreach ($mm->resources($mk) as $r) {
        $x = (new $r->model)->getTable();
        if (isset($kolom['operations'][$x])) {
            $t[] = $x;
            $ket[$x] = $r->label();
        }
    }
    $t && $grup[$m['nama']] = ['operations', $t];
}
$sisa = array_diff(array_keys($kolom['operations']), ...array_column(array_slice($grup, 1), 1));
$sisa && $grup['Tabel pendukung'] = ['operations', array_values($sisa)];

$jT = count($kolom['master']) + count($kolom['operations']);
$jF = array_sum(array_map('count', $fk['master'])) + array_sum(array_map('count', $fk['operations']));
$s = "# Skema Basis Data\n\nDokumen ini dibuat otomatis oleh `scripts/pengembang/buat-dok-skema.php` dari basis data yang berjalan. Seluruhnya ada $jT tabel InnoDB berkarakter utf8mb4 dengan $jF relasi foreign key. `smart_village_master` menyimpan wilayah, akun, peran, dan pengaturan bersama, sedangkan `smart_village_operations` menyimpan data operasional desa. Kolom `village_id` pada tabel operasional menunjuk ke `smart_village_master.villages`, sehingga kedua basis data harus berada pada satu server MySQL 8.\n\nKolom bertipe text yang diberi tanda enkripsi berisi teks AES-256 dan tidak dapat dibaca langsung lewat phpMyAdmin. Diagram relasinya ada di [docs/architecture/ERD.md](docs/architecture/ERD.md).\n";
$e = "# Diagram Relasi\n\nDiagram dibuat otomatis dari foreign key yang ada. GitHub menampilkannya sebagai gambar. Relasi `village_id`, `created_by`, dan `updated_by` tidak digambar pada setiap modul karena hampir semua tabel memilikinya.\n";
foreach ($grup as $g => [$k, $tt]) {
    $s .= "\n## $g\n\nBasis data `{$nama[$k]}`.\n";
    $m = $def = '';
    foreach ($tt as $t) {
        $enc = [];
        foreach ($mm->resources() as $r) {
            if ((new $r->model)->getTable() === $t) {
                $enc = array_keys(array_filter($r->fields, fn ($f) => $f->type === 'enc'));
            }
        }
        $s .= "\n### $t\n\n".(isset($ket[$t]) ? "{$ket[$t]}.\n\n" : '')."| Kolom | Tipe | Kosong | Relasi |\n|---|---|---|---|\n";
        $isi = '';
        foreach ($kolom[$k][$t] as $c => $r) {
            $f = $fk[$k][$t][$c] ?? null;
            $s .= "| $c | {$r->y}".(in_array($c, $enc) ? ', terenkripsi' : '').' | '.($r->n === 'YES' ? 'ya' : 'tidak').' | '.($f ? ($f[0] !== $k ? $nama[$f[0]].'.' : '')."{$f[1]}.{$f[2]}" : '')." |\n";
            if (in_array($c, ['created_at', 'updated_at', 'deleted_at', 'created_by', 'updated_by', 'village_id'])) {
                continue;
            }
            $isi .= '    '.preg_replace('/\W.*/', '', $r->y)." $c".($r->i === 'PRI' && $f ? ' PK,FK' : ($r->i === 'PRI' ? ' PK' : ($f ? ' FK' : '')))."\n";
            $f && $m .= "  {$f[1]} ||--o{ $t : \"$c\"\n";
        }
        $s .= "\nIndeks: ".implode(', ', $idx[$k][$t]).".\n";
        $def .= "  $t {\n$isi  }\n";
    }
    $e .= "\n## $g\n\n```mermaid\nerDiagram\n$m$def```\n";
}
file_put_contents(base_path('docs/architecture/DATABASE_SCHEMA.md'), $s);
file_put_contents(base_path('docs/architecture/ERD.md'), $e);
echo "$jT tabel, $jF relasi\n";
