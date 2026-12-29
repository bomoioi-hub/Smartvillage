<?php

namespace App\Modules;

use Illuminate\Support\Str;

class Resource
{
    /** @var array<string, Field> */
    public array $fields = [];
    public string $id;
    public string $model;

    public function __construct(public string $module, public string $key, public array $def)
    {
        $this->id = "$module.$key";
        $this->model = 'Modules\\'.Str::studly($module).'\\Models\\'.Str::studly($key);
        foreach ($def['fields'] as $name => $spec) {
            $this->fields[$name] = new Field($name, $spec);
        }
    }

    public function label(): string { return $this->def['label']; }
    public function icon(): string { return $this->def['ikon'] ?? 'circle'; }
    public function title(): string { return $this->def['judul'] ?? 'id'; }
    public function tenant(): bool { return $this->def['tenant'] ?? true; }
    public function dateField(): ?string { return $this->def['tanggal'] ?? null; }
    public function mirror(): bool { return $this->def['cermin'] ?? false; }
    public function hidden(): bool { return $this->def['sembunyi'] ?? false; }
    public function light(): bool { return $this->def['ringan'] ?? false; }
    public function sensitive(): bool { return $this->def['sensitif'] ?? false; }
    public function hasMap(): bool { return $this->def['peta'] ?? false; }
    /** Hanya dibuat oleh sistem (transaksi) atau disalin dari OpenSID: tidak ada formulir tambah/ubah umum. */
    public function readonly(): bool { return $this->mirror() || ($this->def['sistem'] ?? false); }

    /** @return array<string, Field> */
    public function formFields(): array { return array_filter($this->fields, fn ($f) => ! $f->system); }
    public function listFields(): array { return array_filter($this->fields, fn ($f) => $f->inList && ! $f->is('hash', 'json')); }
    public function exportFields(): array { return array_filter($this->fields, fn ($f) => ! $f->secret() && ! $f->is('geo', 'image', 'video', 'file', 'json')); }
    public function filterFields(): array { return array_filter($this->fields, fn ($f) => $f->filter); }
    public function foreign(): array { return array_filter($this->fields, fn ($f) => $f->is('fk')); }

    public function can(string $action): bool
    {
        return (bool) auth()->user()?->punyaIzin("{$this->id}.$action");
    }
}
