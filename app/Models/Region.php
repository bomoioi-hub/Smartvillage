<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    public const LEVEL = ['provinsi', 'kabupaten', 'kecamatan', 'desa', 'dusun', 'rw', 'rt'];

    protected $fillable = ['parent_id', 'level', 'code', 'name'];

    /** "Kabupaten Deli Serdang" disimpan sebagai "Deli Serdang"; sebutan tingkat ditambahkan saat ditampilkan. */
    protected function name(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::set(fn ($v) => preg_replace('/^(provinsi|kabupaten|kecamatan|desa)\s+(?=\S)/i', '', trim((string) $v)));
    }

    public static function lengkap(string $level, string $nama): string
    {
        return $level === 'kabupaten' && preg_match('/^kota\s/i', $nama) ? $nama : ucfirst($level).' '.$nama;
    }

    protected static function booted(): void
    {
        static::created(function (self $r) {
            $r->path = ($r->parent?->path ?: '/').$r->id.'/';
            $r->saveQuietly();
        });
    }

    public function parent() { return $this->belongsTo(self::class, 'parent_id'); }
    public function children() { return $this->hasMany(self::class, 'parent_id'); }
    public function village() { return $this->hasOne(Village::class); }

    /** Nama wilayah induk per tingkat, misalnya ['kecamatan' => 'Contoh']. */
    public function silsilah(): array
    {
        return self::whereIn('id', array_filter(explode('/', $this->path)))->pluck('name', 'level')->all();
    }
}
