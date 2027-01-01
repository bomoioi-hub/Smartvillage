<?php

namespace App\Console\Commands;

use App\Modules\ModuleManager;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/** Menulis berkas migration, model, dan factory dari modules/<modul>/module.php. Berkas yang sudah ada tidak ditimpa. */
class Scaffold extends Command
{
    protected $signature = 'sv:scaffold {modul?} {--timpa : Tulis ulang berkas yang sudah ada} {--awalan=2026_01_01 : Tanggal pada nama migration baru}';
    protected $description = 'Membuat migration, model, dan factory untuk resource modul';

    public function handle(ModuleManager $mm): int
    {
        $urut = 0;
        // Urutan mengikuti ketergantungan foreign key antarmodul.
        $order = ['referensi', 'governance', 'farming', 'food-security', 'food-storage', 'bumdes', 'pos', 'posyandu', 'health', 'education', 'mbg', 'umkm', 'gis', 'infrastructure', 'complaints', 'iot', 'ai', 'opensid', 'kependudukan', 'kualitas', 'sdgs', 'indeks', 'peringkat', 'perencanaan', 'integrasi', 'administrasi', 'hukum', 'peringatan', 'literasi', 'partisipasi'];
        $keys = array_values(array_unique(array_merge($order, array_keys($mm->all()))));
        foreach ($keys as $mod) {
            $urut++;
            if ($this->argument('modul') && $this->argument('modul') !== $mod) {
                continue;
            }
            $res = $mm->resources($mod);
            if (! $res) {
                continue;
            }
            $ns = 'Modules\\'.Str::studly($mod);
            $dir = base_path("modules/$mod");
            $up = $down = '';
            foreach ($res as $r) {
                $up .= $this->skema($r, $mm);
                $down = "        Schema::connection('operations')->dropIfExists('{$r->key}');\n".$down;
                $this->tulis("$dir/Models/".class_basename($r->model).'.php', $this->model($r, $ns, $mm));
                $this->tulis("$dir/Factories/".class_basename($r->model).'Factory.php', $this->factory($r, $ns));
            }
            $this->tulis(sprintf('%s/Migrations/%s_%06d_create_%s_tables.php', $dir, $this->option('awalan'), $urut * 100, str_replace('-', '_', $mod)),
                "<?php\n\nuse Illuminate\\Database\\Migrations\\Migration;\nuse Illuminate\\Database\\Schema\\Blueprint;\nuse Illuminate\\Support\\Facades\\Schema;\n\nreturn new class extends Migration\n{\n    public function up(): void\n    {\n        \$master = config('database.connections.mysql.database');\n$up    }\n\n    public function down(): void\n    {\n$down    }\n};\n");
        }
        $this->info('Selesai.');

        return 0;
    }

    private function tulis(string $f, string $isi): void
    {
        if (is_file($f) && ! $this->option('timpa')) {
            return;
        }
        @mkdir(dirname($f), 0755, true);
        file_put_contents($f, $isi);
    }

    private function skema($r, $mm): string
    {
        $s = "\n        Schema::connection('operations')->create('{$r->key}', function (Blueprint \$t) use (\$master) {\n            \$t->id();\n";
        if ($r->tenant()) {
            $s .= "            \$t->foreignId('village_id')->constrained(\"\$master.villages\", 'id', '{$r->key}_desa_fk')->restrictOnDelete();\n";
        }
        foreach ($r->fields as $n => $f) {
            if ($f->is('fk')) {
                $tabel = $mm->resource($f->target)->key;
                $del = $f->cascade ? 'cascadeOnDelete' : 'restrictOnDelete';
                $s .= "            \$t->foreignId('$n')".($f->required ? '' : '->nullable()')."->constrained('$tabel', 'id', '".substr("{$r->key}_$n", 0, 60)."_fk')->$del();\n";
                continue;
            }
            $c = match ($f->type) {
                'str' => "string('$n', 190)", 'hash' => "string('$n', 64)", 'enc', 'text' => "text('$n')", 'rahasia' => "longText('$n')", 'int' => "integer('$n')",
                'dec' => "decimal('$n', 14, 2)", 'dec4' => "decimal('$n', 14, 4)", 'qty' => "decimal('$n', 16, 3)", 'money' => "decimal('$n', 18, 2)",
                'date' => "date('$n')", 'datetime' => "dateTime('$n')", 'time' => "time('$n')", 'bool' => "boolean('$n')",
                'enum' => "enum('$n', ['".implode("', '", $f->options)."'])", 'lat', 'lng' => "decimal('$n', 10, 7)",
                'geo' => "json('$n')", 'json' => "json('$n')", 'image', 'file', 'video' => "string('$n', 190)",
            };
            $c .= $f->default !== null ? '->default('.(is_numeric($f->default) ? $f->default : "'{$f->default}'").')' : ($f->required ? '' : '->nullable()');
            $s .= "            \$t->$c;\n";
        }
        if ($r->light()) {
            $s .= "            \$t->foreignId('created_by')->nullable();\n            \$t->foreignId('updated_by')->nullable();\n            \$t->timestamps();\n            \$t->softDeletes();\n";
        } else {
            $s .= "            \$t->foreignId('created_by')->nullable()->index();\n            \$t->foreignId('updated_by')->nullable();\n            \$t->timestamps();\n            \$t->softDeletes();\n";
        }
        $v = $r->tenant() ? "'village_id', " : '';
        foreach ($r->fields as $n => $f) {
            if ($f->unique) {
                $s .= "            \$t->unique([$v'$n'], '".substr("{$r->key}_$n", 0, 58)."_unik');\n";
            }
        }
        if (isset($r->fields['external_id'])) {
            $s .= "            \$t->unique([$v'external_id'], '{$r->key}_ext_unik');\n";
        }
        if ($r->dateField() && isset($r->fields[$r->dateField()])) {
            $s .= "            \$t->index([$v'{$r->dateField()}'], '{$r->key}_tanggal_idx');\n";
        }
        if (isset($r->fields['status'])) {
            $s .= "            \$t->index([$v'status'], '{$r->key}_status_idx');\n";
        }

        return $s."        });\n";
    }

    private function model($r, string $ns, $mm): string
    {
        $casts = $rel = '';
        foreach ($r->fields as $n => $f) {
            $c = match ($f->type) {
                'date' => 'date:Y-m-d', 'datetime' => 'datetime', 'bool' => 'boolean', 'enc' => 'encrypted', 'rahasia' => 'encrypted:array', 'json' => 'array', 'int' => 'integer',
                'dec', 'dec4', 'qty', 'money', 'lat', 'lng' => 'float', default => null,
            };
            if ($c) {
                $casts .= "        '$n' => '$c',\n";
            }
            if ($f->is('fk')) {
                $rel .= "\n    public function {$f->relation()}() { return \$this->belongsTo(\\{$mm->resource($f->target)->model}::class, '$n')->withTrashed(); }\n";
            }
        }
        foreach ($mm->resources() as $o) {
            foreach ($o->foreign() as $n => $f) {
                if ($f->target === $r->id && $o->module === $r->module) {
                    $nama = 'daftar'.Str::studly($o->key);
                    if (! str_contains($rel, "function $nama(")) {
                        $rel .= "\n    public function $nama() { return \$this->hasMany(\\{$o->model}::class, '$n'); }\n";
                    }
                }
            }
        }
        $hidden = collect($r->fields)->filter->is('hash')->keys()->map(fn ($k) => "'$k'")->implode(', ');
        $kelas = class_basename($r->model);

        return "<?php\n\nnamespace $ns\\Models;\n\nuse App\\Modules\\ModuleModel;\n\nclass $kelas extends ModuleModel\n{\n    protected \$table = '{$r->key}';\n"
            .($r->tenant() ? '' : "    protected static bool \$tenant = false;\n").($hidden ? "    protected \$hidden = [$hidden];\n" : '')
            ."    protected \$casts = [\n$casts    ];\n$rel}\n";
    }

    private function factory($r, string $ns): string
    {
        $k = class_basename($r->model);

        return "<?php\n\nnamespace $ns\\Factories;\n\nuse App\\Modules\\ModuleFactory;\n\n/** Kolom diisi otomatis dari module.php; tambahkan state khusus di sini. */\nclass {$k}Factory extends ModuleFactory\n{\n    protected \$model = \\{$r->model}::class;\n}\n";
    }
}
