<?php

namespace App\Services;

use App\Modules\Field;
use App\Modules\ModuleManager;
use App\Modules\Resource;
use App\Support\Tenancy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Modules\Kualitas\Services\ValidasiService;

/** Satu-satunya pintu kueri untuk layar, API, laporan, dan ekspor, sehingga pembatasan akses selalu sama. */
class ResourceQuery
{
    public function __construct(private ModuleManager $mm, private Tenancy $tenancy) {}

    public function for(Resource $r): Builder
    {
        $q = $r->model::query();
        $u = auth()->user();
        if ($u && ! $u->isSuperadmin()) {
            if (in_array($u->role?->key, $r->def['own'] ?? [], true)) {
                $q->where($r->key.'.created_by', $u->id);
            }
            if ($u->ref_type && ($kol = $r->def['ref'][$u->ref_type] ?? null)) {
                $q->where($r->key.'.'.$kol, $u->ref_id);
            }
        }
        if ($r->tenant() && $this->tenancy->activeId() === null) {
            $q->with('village:id,name');
        }

        return $q;
    }

    public function filter(Builder $q, Resource $r, Request $req): Builder
    {
        foreach ($r->filterFields() as $n => $f) {
            $v = $req->input($n);
            if ($v !== null && $v !== '' && is_scalar($v)) {
                $q->where($r->key.'.'.$n, $v);
            }
        }
        if ($d = $r->dateField()) {
            foreach (['dari' => '>=', 'sampai' => '<='] as $k => $op) {
                if ($req->filled($k) && ($t = strtotime((string) $req->input($k)))) {
                    $q->where($r->key.'.'.$d, $op, date('Y-m-d', $t).($op === '<=' && ! ($r->fields[$d] ?? null)?->is('date') ? ' 23:59:59' : ''));
                }
            }
        }
        // Kolom terenkripsi tidak dapat dicari sebagian. NIK dan nomor KK yang diketik lengkap dicocokkan lewat sidiknya.
        $cari = $req->input('search.value', $req->input('cari'));
        if (is_string($cari) && trim($cari) !== '') {
            $kol = array_keys(array_filter($r->fields, fn ($f) => $f->is('str', 'text')));
            $s = '%'.addcslashes(trim($cari), '%_\\').'%';
            if (preg_match('/^\d{16}$/', $no = preg_replace('/[\s.-]/', '', $cari)) && $sidik = array_intersect(['nik_hash', 'no_kk_hash'], array_keys($r->fields))) {
                return $q->where(fn ($w) => array_map(fn ($k) => $w->orWhere($r->key.'.'.$k, ValidasiService::sidik($no)), $sidik));
            }
            $q->where(function ($w) use ($kol, $r, $s) {
                foreach ($kol as $k) {
                    $w->orWhere($r->key.'.'.$k, 'like', $s);
                }
                foreach ($r->foreign() as $f) {
                    $t = $this->mm->resource($f->target);
                    if (($t->fields[$t->title()] ?? null)?->is('str')) {
                        $w->orWhereHas($f->relation(), fn ($x) => $x->where($t->title(), 'like', $s));
                    }
                }
            });
        }

        return $q;
    }

    /** @return array<int,string> pilihan relasi yang boleh dilihat pengguna */
    public function options(Field $f): array
    {
        $r = $this->mm->resource($f->target);
        $q = $this->for($r)->with(array_map(fn ($x) => $x->relation(), array_values($r->foreign())))->orderByDesc('id')->limit(1000);

        return $q->get()->mapWithKeys(fn ($m) => [$m->id => $m->judul()])->sort()->all();
    }

    /** Nama data lain yang masih merujuk baris ini, atau null bila aman dihapus. */
    public function pemakai(Resource $r, $m): ?string
    {
        foreach ($this->mm->resources() as $c) {
            foreach ($c->foreign() as $n => $f) {
                if ($f->target === $r->id && ! $f->cascade && $this->tenancy->system(fn () => $c->model::where($n, $m->id)->exists())) {
                    return $c->label();
                }
            }
        }

        return null;
    }

    public function rules(Resource $r, $model = null): array
    {
        $out = [];
        foreach ($r->formFields() as $n => $f) {
            $rules = $f->rules();
            if ($f->is('image', 'file', 'video') && $model?->$n) {
                $rules[0] = 'nullable';
            }
            if ($f->is('fk')) {
                $rules = [$rules[0], 'integer', function ($a, $v, $gagal) use ($f) {
                    // Relasi harus berada di desa yang sama dan terlihat oleh pengguna.
                    if (! $this->for($this->mm->resource($f->target))->whereKey($v)->exists()) {
                        $gagal('Pilihan tidak ditemukan di desa ini.');
                    }
                }];
            }
            if ($f->unique) {
                $rules[] = function ($a, $v, $gagal) use ($r, $n, $model) {
                    if ($r->model::withTrashed()->where($n, $v)->when($model, fn ($q) => $q->whereKeyNot($model->id))->exists()) {
                        $gagal('Sudah dipakai data lain (termasuk data yang telah dihapus).');
                    }
                };
            }
            $out[$n] = $rules;
        }

        return $out;
    }

    public function labels(Resource $r): array { return array_map(fn ($f) => strtolower($f->label), $r->fields); }

    /** Menyimpan berkas unggahan ke penyimpanan privat dengan nama acak. */
    public function data(Resource $r, Request $req, array $valid): array
    {
        foreach ($r->formFields() as $n => $f) {
            if ($f->is('bool')) {
                $valid[$n] = $req->boolean($n);
            } elseif ($f->is('image', 'file', 'video')) {
                unset($valid[$n]);
                if ($req->hasFile($n)) {
                    $valid[$n] = $req->file($n)->store("modul/{$r->module}/{$r->key}", 'local');
                }
            } elseif (! $f->required && $f->default !== null && ($valid[$n] ?? null) === null) {
                $valid[$n] = $f->default;
            }
        }

        return $valid;
    }
}
