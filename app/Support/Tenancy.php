<?php

namespace App\Support;

use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Facades\DB;

/**
 * Sumber tunggal keputusan "desa mana yang boleh diakses".
 * Bersifat tertutup: tanpa pengguna dan tanpa konteks eksplisit, tidak ada baris yang terbaca.
 */
class Tenancy
{
    private ?array $forced = null;
    private bool $bypass = false;
    private array $cache = [];
    private ?int $active = null;

    /** Desa dalam kewenangan pengguna, tanpa memperhitungkan desa yang sedang dipilih. */
    public function accessible(?User $u = null): array
    {
        $u ??= auth()->user();
        if (! $u) {
            return [];
        }

        return $this->cache[$u->id] ??= match (true) {
            $u->isSuperadmin() => Village::pluck('id')->all(),
            $u->village_id !== null => [$u->village_id],
            $u->region_id !== null => Village::whereIn('region_id', DB::table('regions')->where('path', 'like', DB::table('regions')->where('id', $u->region_id)->value('path').'%')->select('id'))->pluck('id')->all(),
            default => [],
        };
    }

    /** Desa yang sedang dipilih; null berarti tampilan konsolidasi seluruh kewenangan. */
    public function activeId(): ?int
    {
        if ($this->forced !== null) {
            return count($this->forced) === 1 ? $this->forced[0] : null;
        }
        $ids = $this->accessible();
        if (count($ids) === 1) {
            return $ids[0];
        }
        $pilih = $this->active ?? (request()->hasSession() ? request()->session()->get('village_id') : null);

        return $pilih && in_array((int) $pilih, $ids, true) ? (int) $pilih : null;
    }

    /** Memilih desa untuk satu permintaan API (header X-Village-Id). */
    public function pilih(?int $id): void { $this->active = $id; }

    /** @return array<int> daftar village_id untuk kueri */
    public function ids(): array
    {
        if ($this->forced !== null) {
            return $this->forced;
        }
        $a = $this->activeId();

        return $a ? [$a] : $this->accessible();
    }

    public function bypassed(): bool { return $this->bypass; }

    public function active(): ?Village { return ($id = $this->activeId()) ? Village::find($id) : null; }

    /** Menjalankan kode atas nama satu atau beberapa desa (portal publik, IoT, tugas terjadwal, seeder). */
    public function runAs(int|array $villages, callable $fn): mixed
    {
        [$lama, $this->forced] = [$this->forced, array_values((array) $villages)];
        try {
            return $fn();
        } finally {
            $this->forced = $lama;
        }
    }

    /** Hanya untuk tugas sistem yang memang lintas desa. Jangan dipakai di controller pengguna. */
    public function system(callable $fn): mixed
    {
        [$lama, $this->bypass] = [$this->bypass, true];
        try {
            return $fn();
        } finally {
            $this->bypass = $lama;
        }
    }

    public function forget(): void { $this->cache = []; $this->active = null; }
}
