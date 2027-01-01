<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use App\Models\Village;
use App\Modules\Field;
use App\Modules\ModuleManager;
use App\Modules\Resource;
use App\Services\AuditService;
use App\Services\DashboardService;
use App\Services\ResourceQuery;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** REST API v1. Memakai kueri, izin, dan validasi yang sama dengan antarmuka web. */
class ApiController extends Controller
{
    public function __construct(private ModuleManager $mm, private ResourceQuery $rq, private Tenancy $t, private AuditService $audit) {}

    public function masuk(Request $r)
    {
        $d = $r->validate(['username' => 'required|string|max:120', 'password' => 'required|string|max:200', 'perangkat' => 'required|string|max:60', 'kode' => 'nullable|string|max:20']);
        $u = AuthController::periksa($r, $d['username'], $d['password'], $this->audit);
        if ($u->mfa_aktif_pada) {
            \App\Http\Controllers\KeamananAkunController::uji($u, (string) ($d['kode'] ?? ''), app(\App\Services\MfaService::class), $this->audit);
        }
        abort_if($u->must_change_password, 403, 'Ganti kata sandi awal melalui aplikasi web lebih dahulu.');
        $this->audit->catat('masuk_api', 'sesi', $u->id, ['perangkat' => $d['perangkat']], $u->village_id);

        return response()->json(['token' => $u->createToken($d['perangkat'], ['*'], now()->addDays(30))->plainTextToken, 'berlaku_sampai' => now()->addDays(30)->toIso8601String()]);
    }

    public function keluar(Request $r)
    {
        $r->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    public function saya(Request $r)
    {
        $u = $r->user();

        return ['id' => $u->id, 'nama' => $u->name, 'peran' => $u->role->name, 'cakupan' => $u->cakupan(), 'desa' => Village::whereIn('id', $this->t->accessible())->orderBy('name')->get(['id', 'name', 'slug']), 'izin' => $u->isSuperadmin() ? ['*'] : $u->role->permissions->pluck('name')];
    }

    public function modul()
    {
        $o = [];
        foreach ($this->mm->resources() as $r) {
            if (! $r->hidden() && $r->can('lihat') && $this->mm->enabled($r->module)) {
                $o[] = ['modul' => $r->module, 'resource' => $r->key, 'label' => $r->label(), 'hanya_baca' => $r->readonly(), 'kolom' => array_values(array_map(fn ($f) => array_filter(['nama' => $f->name, 'tipe' => $f->type, 'label' => $f->label, 'wajib' => $f->required && ! $f->system, 'diisi_sistem' => $f->system, 'pilihan' => $f->options ?: null, 'relasi' => $f->target], fn ($v) => $v !== null && $v !== false), array_filter($r->fields, fn ($f) => ! $f->is('hash'))))];
            }
        }

        return ['data' => $o];
    }

    public function dasbor(DashboardService $s)
    {
        return ['cakupan' => $this->t->active()?->name ?? 'konsolidasi', 'dihitung_pada' => now()->toIso8601String(), 'kartu' => array_map(fn ($g) => array_map(fn ($k) => ['label' => $k[0], 'nilai' => $k[1]], $g), $s->kartu()), 'grafik' => $s->grafik()];
    }

    private function buka(string $modul, string $res, string $aksi): Resource
    {
        $r = $this->mm->resource("$modul.$res");
        abort_if($r->hidden() || ! $this->mm->enabled($modul), 404);
        abort_unless($r->can($aksi), 403, 'Anda tidak memiliki izin untuk tindakan ini.');
        abort_if($r->readonly() && $aksi !== 'lihat', 405, 'Data ini hanya dapat dibaca melalui API umum.');

        return $r;
    }

    private function bentuk(Resource $r, $m, bool $rinci = false): array
    {
        // Sama dengan layar rincian: tanpa izin ubah atau verifikasi, kolom terenkripsi disamarkan.
        $buka = $r->can('edit') || $r->can('verifikasi');
        $o = ['id' => $m->id] + ($r->tenant() ? ['village_id' => $m->village_id] : []);
        foreach ($r->fields as $n => $f) {
            // NIK dan hash tidak pernah keluar lewat API; kolom terenkripsi lain hanya pada tampilan rinci.
            if ($f->is('hash') || $f->identity() || ($f->is('enc') && ! $rinci && ! $f->inList)) {
                continue;
            }
            $v = $m->$n;
            $o[$n] = match (true) {
                $v === null => null,
                $f->is('image', 'file', 'video') => true,
                $f->is('enc') && ! $buka => Field::mask((string) $v),
                $f->is('date') => $v->toDateString(),
                $f->is('datetime') => $v->toIso8601String(),
                default => $v,
            };
        }

        return $o + ['dibuat_pada' => $m->created_at?->toIso8601String(), 'diubah_pada' => $m->updated_at?->toIso8601String()];
    }

    public function daftar(Request $q, string $modul, string $res)
    {
        $r = $this->buka($modul, $res, 'lihat');
        $q->validate(['per_halaman' => 'nullable|integer|between:1,100', 'dari' => 'nullable|date', 'sampai' => 'nullable|date']);
        $p = $this->rq->filter($this->rq->for($r), $r, $q)->orderByDesc($r->key.'.id')->paginate($q->integer('per_halaman', 25))->withQueryString();
        if ($r->sensitive()) {
            $this->audit->catat('lihat_daftar', $r->id, null, ['jumlah' => $p->count(), 'jalur' => 'api'], $this->t->activeId());
        }

        return ['data' => $p->getCollection()->map(fn ($m) => $this->bentuk($r, $m)), 'meta' => ['halaman' => $p->currentPage(), 'per_halaman' => $p->perPage(), 'total' => $p->total(), 'halaman_terakhir' => $p->lastPage()]];
    }

    public function rinci(string $modul, string $res, int $id)
    {
        $r = $this->buka($modul, $res, 'lihat');
        $m = $this->rq->for($r)->findOrFail($id);
        if ($r->sensitive()) {
            $this->audit->catat('lihat', $r->id, $id, ['jalur' => 'api'], $m->village_id);
        }

        return ['data' => $this->bentuk($r, $m, true)];
    }

    public function simpan(Request $q, string $modul, string $res)
    {
        $r = $this->buka($modul, $res, 'tambah');
        abort_if($r->tenant() && ! $this->t->activeId(), 422, 'Kirim header X-Village-Id untuk menentukan desa.');
        $d = $this->rq->data($r, $q, $q->validate($this->rq->rules($r), [], $this->rq->labels($r)));
        $m = DB::connection('operations')->transaction(fn () => $r->model::create($d));

        return response()->json(['data' => $this->bentuk($r, $m->fresh(), true)], 201);
    }

    public function ubah(Request $q, string $modul, string $res, int $id)
    {
        $r = $this->buka($modul, $res, 'edit');
        $m = $this->rq->for($r)->findOrFail($id);
        $f = function () use ($q, $r, $m) {
            // PATCH: kolom yang tidak dikirim memakai nilai sekarang.
            $kirim = array_keys($q->all());
            $aturan = array_intersect_key($this->rq->rules($r, $m), array_flip($kirim));
            $valid = $q->validate($aturan, [], $this->rq->labels($r));
            $d = array_intersect_key($this->rq->data($r, $q, $valid), array_flip($kirim));
            DB::connection('operations')->transaction(fn () => $m->update($d));
        };
        $r->tenant() ? $this->t->runAs($m->village_id, $f) : $f();

        return ['data' => $this->bentuk($r, $m->fresh(), true)];
    }

    public function hapus(string $modul, string $res, int $id)
    {
        $r = $this->buka($modul, $res, 'hapus');
        $m = $this->rq->for($r)->findOrFail($id);
        abort_if($dipakai = $this->rq->pemakai($r, $m), 409, "Masih dipakai pada data $dipakai.");
        $f = fn () => DB::connection('operations')->transaction(fn () => $m->delete());
        $r->tenant() ? $this->t->runAs($m->village_id, $f) : $f();

        return response()->noContent();
    }
}
