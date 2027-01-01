<?php

namespace App\Modules;

use Illuminate\Support\Str;

/**
 * Satu kolom resource, dibaca dari notasi ringkas di modules/<modul>/module.php:
 *   tipe|label|penanda|nilai bawaan|bantuan
 * Penanda: ! wajib, * tampil di tabel, ? dapat difilter, u unik per desa, ~ diisi sistem, ^ hapus berantai.
 */
class Field
{
    public string $type;
    public array $options = [];
    public ?string $target = null;
    public string $label;
    public bool $required;
    public bool $inList;
    public bool $filter;
    public bool $unique;
    public bool $system;
    public bool $cascade;
    public ?string $default;
    public ?string $help;

    public function __construct(public string $name, string $spec)
    {
        [$type, $this->label, $flags, $default, $help] = array_pad(explode('|', $spec, 5), 5, null);
        [$this->type, $arg] = array_pad(explode(':', $type, 2), 2, null);
        if ($this->type === 'enum') {
            $this->options = explode(',', $arg);
        }
        if ($this->type === 'fk') {
            $this->target = $arg;
        }
        if ($this->type === 'file') {
            $this->options = explode(',', $arg ?? 'pdf,docx,xlsx');
        }
        $flags = (string) $flags;
        $this->required = str_contains($flags, '!');
        $this->inList = str_contains($flags, '*');
        $this->filter = str_contains($flags, '?');
        $this->unique = str_contains($flags, 'u');
        $this->system = str_contains($flags, '~');
        $this->cascade = str_contains($flags, '^');
        $this->default = $default === '' ? null : $default;
        $this->help = $help ?: null;
    }

    public function is(string ...$types): bool
    {
        // Tipe "rahasia" (larik terenkripsi) diperlakukan seperti sidik: tidak tampil, tidak diekspor, tidak diaudit.
        return in_array($this->type, $types, true) || ($this->type === 'rahasia' && in_array('hash', $types, true));
    }

    /** Kolom rahasia tidak pernah ikut laporan, ekspor, atau audit. */
    public function secret(): bool
    {
        return $this->is('enc', 'hash');
    }

    /** Nomor identitas nasional: 16 angka, selalu disamarkan pada layar kecuali dibuka dengan sengaja. */
    public function identity(): bool
    {
        return $this->is('enc') && in_array($this->name, ['nik', 'no_kk'], true);
    }

    public static function mask(string $v): string
    {
        return str_repeat('•', max(0, mb_strlen($v) - 4)).mb_substr($v, -4);
    }

    public function relation(): string
    {
        return Str::camel(Str::beforeLast($this->name, '_id'));
    }

    public static function optionLabel(?string $v): string
    {
        if ($v === null || $v === '') {
            return '-';
        }

        return ['L' => 'Laki-laki', 'P' => 'Perempuan'][$v] ?? (Str::upper($v) === $v || preg_match('/^M[TI]/', $v) ? $v : Str::ucfirst(str_replace('_', ' ', $v)));
    }

    public function rules(): array
    {
        $r = [$this->required ? 'required' : 'nullable'];

        return array_merge($r, match ($this->type) {
            'str' => ['string', 'max:190'],
            'enc' => $this->identity() ? ['digits:16'] : ['string', 'max:190'],
            'text' => ['string', 'max:20000'],
            'int' => ['integer', 'min:0', 'max:2000000000'],
            'dec', 'dec4' => ['numeric', 'between:-999999,9999999'],
            'qty', 'money' => ['numeric', 'min:0', 'max:9999999999999'],
            'date', 'datetime' => ['date', 'after:1900-01-01', 'before:2100-01-01'],
            'time' => ['date_format:H:i'],
            'bool' => ['boolean'],
            'enum' => ['in:'.implode(',', $this->options)],
            'lat' => ['numeric', 'between:-90,90'],
            'lng' => ['numeric', 'between:-180,180'],
            'geo' => ['string', 'max:500000', new \App\Support\GeoJsonRule],
            'image' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'video' => ['file', 'mimetypes:video/mp4,video/webm', 'max:20480'],
            'file' => ['file', 'mimes:'.implode(',', $this->options), 'max:10240'],
            default => [],
        });
    }

    public function display(mixed $v): string
    {
        if ($v === null || $v === '') {
            return '-';
        }

        return match ($this->type) {
            'money' => \App\Support\Format::rupiah($v),
            'qty', 'dec', 'dec4' => \App\Support\Format::angka($v),
            'int' => str_contains($this->name, 'tahun') || str_ends_with($this->name, '_id') ? (string) $v : \App\Support\Format::angka($v),
            'date' => \App\Support\Format::tanggal($v),
            'datetime' => \App\Support\Format::waktu($v),
            'time' => substr((string) $v, 0, 5),
            'bool' => $v ? 'Ya' : 'Tidak',
            'enum' => self::optionLabel($v),
            'enc' => $this->identity() ? self::mask((string) $v) : (string) $v,
            default => (string) $v,
        };
    }
}
