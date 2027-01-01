<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    public const LEVEL = ['provinsi', 'kabupaten', 'kecamatan', 'desa', 'dusun', 'rw', 'rt'];

    protected $fillable = ['parent_id', 'level', 'kind', 'code', 'bps_code', 'kemendesa_code', 'name', 'active', 'version_id'];
    protected $casts = ['active' => 'boolean'];

    /** "Kabupaten Deli Serdang" disimpan sebagai "Deli Serdang"; sebutan tingkat ditambahkan saat ditampilkan. */
    protected function name(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::set(fn ($v) => preg_replace('/^(provinsi|kabupaten|kecamatan|desa)\s+(?=\S)/i', '', trim((string) $v)));
    }

    public static function lengkap(string $level, string $nama): string
    {
        return $level === 'kabupaten' && preg_match('/^kota\s/i', $nama) ? $nama : ucfirst($level).' '.$nama;
    }

    public const JENIS = ['provinsi' => 'Provinsi', 'kabupaten' => 'Kabupaten', 'kota' => 'Kota', 'kecamatan' => 'Kecamatan', 'desa' => 'Desa', 'kelurahan' => 'Kelurahan', 'desa_adat' => 'Desa Adat', 'dusun' => 'Dusun', 'rw' => 'RW', 'rt' => 'RT'];

    /** Jenis wilayah menurut kode Kemendagri: ruas keempat berawalan 1 kelurahan, 2 desa, 3 desa adat. */
    public static function jenisDariKode(string $kode, string $nama = ''): ?string
    {
        $r = explode('.', $kode);

        return match (count($r)) {
            1 => 'provinsi', 2 => preg_match('/^kota\s/i', $nama) || (int) $r[1] >= 71 ? 'kota' : 'kabupaten', 3 => 'kecamatan',
            4 => ['1' => 'kelurahan', '2' => 'desa', '3' => 'desa_adat'][$r[3][0] ?? ''] ?? null, default => null,
        };
    }

    /** Superadmin dan peran nasional menjangkau semua; selain itu hanya wilayah di bawah kewenangannya. */
    public function dalamKewenangan(User $u): bool
    {
        return $u->nasional() || ($u->region && str_starts_with($this->path, $u->region->path)) || ($u->village && str_starts_with($this->path, $u->village->region->path));
    }

    public function sebutan(): string
    {
        $j = $this->kind ?? $this->level;

        return in_array($j, ['kota', 'rt', 'rw', 'dusun'], true) && preg_match("/^$j\s/i", $this->name) ? $this->name : (self::JENIS[$j] ?? ucfirst($j)).' '.$this->name;
    }

    /** Terdapat pada referensi resmi yang sudah diterapkan dan masih berlaku. */
    public function tervalidasi(): bool { return $this->version_id !== null && $this->active; }

    protected static function booted(): void
    {
        static::creating(function (self $r) { $r->kind ??= in_array($r->level, ['dusun', 'rw', 'rt'], true) ? $r->level : (self::jenisDariKode((string) $r->code, (string) $r->name) ?? $r->level); });
        static::created(function (self $r) {
            $r->path = ($r->parent?->path ?: '/').$r->id.'/';
            $r->saveQuietly();
        });
    }

    public function parent() { return $this->belongsTo(self::class, 'parent_id'); }
    public function children() { return $this->hasMany(self::class, 'parent_id'); }
    public function version() { return $this->belongsTo(RegionVersion::class); }
    public function village() { return $this->hasOne(Village::class); }

    /** Nama wilayah induk per tingkat, misalnya ['kecamatan' => 'Contoh']. */
    public function silsilah(): array
    {
        return self::whereIn('id', array_filter(explode('/', $this->path)))->pluck('name', 'level')->all();
    }
}
