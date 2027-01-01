<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes;

    protected $connection = 'mysql';
    // Kewenangan (role, wilayah, desa) sengaja tidak dapat diisi massal.
    protected $fillable = ['name', 'username', 'email', 'phone', 'password'];
    protected $hidden = ['password', 'remember_token', 'mfa_rahasia', 'mfa_cadangan'];
    protected $casts = ['password' => 'hashed', 'active' => 'boolean', 'must_change_password' => 'boolean', 'last_login_at' => 'datetime', 'mfa_rahasia' => 'encrypted', 'mfa_cadangan' => 'array', 'mfa_aktif_pada' => 'datetime'];
    private ?array $izin = null;

    public function role() { return $this->belongsTo(Role::class); }
    public function region() { return $this->belongsTo(Region::class); }
    public function village() { return $this->belongsTo(Village::class); }

    public function isSuperadmin(): bool { return $this->role?->key === 'superadmin'; }

    /** Cakupan seluruh Indonesia: superadmin dan peran bertingkat nasional. */
    public function nasional(): bool { return $this->isSuperadmin() || ($this->role?->scope === 'nasional' && ! $this->region_id && ! $this->village_id); }

    public function punyaIzin(string $nama): bool
    {
        if ($this->isSuperadmin()) {
            return true;
        }
        $this->izin ??= $this->role ? $this->role->permissions()->pluck('name')->flip()->all() : [];

        return isset($this->izin[$nama]);
    }

    public function cakupan(): string
    {
        return $this->village?->name ? 'Desa '.$this->village->name : ($this->region ? Region::lengkap($this->region->level, $this->region->name) : 'Nasional');
    }
}
