<?php

namespace Modules\Governance\Models;

use App\Modules\Field;
use App\Modules\ModuleModel;
use Illuminate\Support\Str;

class Berita extends ModuleModel
{
    protected $table = 'berita';
    protected $casts = [
        'terbit_pada' => 'date:Y-m-d',
        'utama' => 'boolean',
    ];

    /** Pengumuman disebut sebagai pengumuman, berita disebut menurut kategorinya. */
    public function label(): string
    {
        return $this->jenis === 'berita' && $this->kategori && $this->kategori !== 'umum' ? Field::optionLabel($this->kategori) : Field::optionLabel($this->jenis);
    }

    public function cuplikan(int $n = 130): string { return Str::limit($this->ringkasan ?: strip_tags((string) $this->isi), $n); }
}
