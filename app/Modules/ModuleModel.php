<?php

namespace App\Modules;

use App\Models\Village;
use App\Services\AuditService;
use App\Services\WebhookService;
use App\Support\Tenancy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Dasar semua model operasional: isolasi desa, jejak pembuat, dan audit log. */
abstract class ModuleModel extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'operations';
    protected $guarded = ['id', 'village_id', 'created_by', 'updated_by', 'deleted_at'];
    protected static bool $tenant = true;

    protected static function booted(): void
    {
        if (static::$tenant) {
            static::addGlobalScope('desa', function (Builder $q) {
                $t = app(Tenancy::class);
                if (! $t->bypassed()) {
                    $q->whereIn($q->getModel()->getTable().'.village_id', $t->ids());
                }
            });
        }
        static::creating(function (self $m) {
            if (static::$tenant && ! $m->village_id) {
                $m->village_id = app(Tenancy::class)->activeId()
                    ?? throw new \Illuminate\Validation\ValidationException(tap(validator([], []), fn ($v) => $v->errors()->add('village_id', 'Pilih desa aktif lebih dahulu.')));
            }
            $m->created_by ??= auth()->id();
            $m->updated_by = auth()->id();
        });
        static::updating(function (self $m) {
            if (static::$tenant && $m->isDirty('village_id')) {
                throw new \LogicException('Data tidak boleh dipindahkan antar-desa.');
            }
            $m->updated_by = auth()->id() ?? $m->updated_by;
        });
        foreach (['created' => 'tambah', 'updated' => 'edit', 'deleted' => 'hapus'] as $ev => $aksi) {
            static::$ev(function (self $m) use ($aksi) {
                app(AuditService::class)->model($aksi, $m);
                app(WebhookService::class)->antre($aksi, $m);
            });
        }
    }

    protected static function newFactory() { return (str_replace('\\Models\\', '\\Factories\\', static::class).'Factory')::new(); }

    public function village() { return $this->belongsTo(Village::class); }

    public function resource(): Resource { return app(ModuleManager::class)->forModel($this); }

    /** Nama yang mudah dibaca untuk pilihan dan relasi. */
    /** judul() adalah nama baris, bukan relasi, walaupun beberapa tabel juga punya kolom "judul". */
    public function isRelation($key) { return $key !== 'judul' && parent::isRelation($key); }

    public function judul(): string
    {
        $r = $this->resource();
        $t = $r->title();
        if ($t === 'id') {
            $f = collect($r->foreign())->map(fn ($f) => $this->{$f->relation()}?->judul())->filter()->implode(' · ');

            return $f ?: '#'.$this->id;
        }
        $s = isset($r->fields[$t]) ? $r->fields[$t]->display($this->$t) : (string) $this->$t;
        if (isset($r->fields[$t]) && $r->fields[$t]->is('date', 'datetime') && ($fk = head($r->foreign()))) {
            $s .= ' · '.$this->{$fk->relation()}?->judul();
        }

        return $s;
    }
}
