<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Modules\ModuleManager;
use App\Modules\Resource;
use App\Services\AuditService;
use App\Services\ResourceQuery;
use App\Support\Tenancy;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** CRUD umum untuk semua resource modul. Transaksi berlogika khusus memakai controller masing-masing modul. */
class ResourceController extends Controller
{
    public function __construct(private ModuleManager $mm, private ResourceQuery $rq, private Tenancy $tenancy) {}

    private function buka(string $modul, string $res, string $aksi): Resource
    {
        $r = $this->mm->resource("$modul.$res");
        abort_if($r->hidden(), 404);
        abort_unless($r->can($aksi), 403, 'Anda tidak memiliki izin untuk tindakan ini.');
        abort_if($r->readonly() && in_array($aksi, ['tambah', 'edit', 'hapus'], true), 403, 'Data ini dikelola oleh sistem atau OpenSID.');

        return $r;
    }

    public function index(string $modul, string $res)
    {
        $r = $this->buka($modul, $res, 'lihat');
        $opsi = array_map(fn ($f) => $f->is('fk') ? $this->rq->options($f) : [], $r->filterFields());

        return view('resource.index', ['r' => $r, 'opsi' => $opsi, 'desa' => $this->tenancy->active()]);
    }

    public function data(Request $req, string $modul, string $res)
    {
        $r = $this->buka($modul, $res, 'lihat');
        $q = $this->rq->for($r);
        $total = (clone $q)->count();
        $polos = $q->toRawSql();
        $this->rq->filter($q, $r, $req);
        $jumlah = $q->toRawSql() === $polos ? $total : (clone $q)->count();
        $kolom = array_values(array_filter($r->listFields(), fn ($f) => ! $f->is('image', 'geo', 'video', 'file')));
        $lintas = $r->tenant() && ! $this->tenancy->activeId();
        $i = (int) $req->input('order.0.column', -1) - ($lintas ? 1 : 0);
        $arah = $req->input('order.0.dir') === 'asc' ? 'asc' : 'desc';
        isset($kolom[$i]) && ! $kolom[$i]->is('enc', 'fk') ? $q->orderBy($r->key.'.'.$kolom[$i]->name, $arah) : $q->orderByDesc($r->key.'.id');
        $q->with(array_map(fn ($f) => $f->relation(), array_values($r->foreign())));
        $baris = $q->skip(max(0, (int) $req->input('start')))->take(min(100, max(1, (int) $req->input('length', 25))))->get();
        if ($r->sensitive() && $baris->isNotEmpty()) {
            app(AuditService::class)->catat('lihat_daftar', $r->id, null, ['jumlah' => $baris->count()], $this->tenancy->activeId());
        }

        $judul = max(0, (int) array_search($r->title(), array_map(fn ($f) => $f->name, $kolom), true));

        return response()->json(['draw' => (int) $req->input('draw'), 'recordsTotal' => $total, 'recordsFiltered' => $jumlah, 'data' => $baris->map(function ($m) use ($kolom, $r, $lintas, $judul) {
            $out = $lintas ? [e($m->village?->name)] : [];
            foreach ($kolom as $k => $f) {
                $v = $f->is('fk') ? ($m->{$f->relation()}?->judul() ?? '-') : $f->display($m->{$f->name});
                $v = e(\Illuminate\Support\Str::limit($v, 70));
                if ($f->is('enum') || $f->is('bool')) {
                    $v = view('components.lencana', ['nilai' => $m->{$f->name}, 'teks' => $v])->render();
                }
                $out[] = $k === $judul ? '<a class="fw-semibold" href="'.route('resource.show', [$r->module, $r->key, $m->id]).'">'.$v.'</a>' : $v;
            }

            return $out;
        })]);
    }

    public function create(string $modul, string $res)
    {
        $r = $this->buka($modul, $res, 'tambah');
        if ($r->tenant() && ! $this->tenancy->activeId()) {
            return redirect()->route('resource.index', [$modul, $res])->with('peringatan', 'Pilih satu desa pada bilah atas sebelum menambah data.');
        }

        return view($r->def['form'] ?? 'resource.form', ['r' => $r, 'm' => new $r->model, 'opsi' => $this->opsi($r)]);
    }

    public function store(Request $req, string $modul, string $res)
    {
        $r = $this->buka($modul, $res, 'tambah');
        $valid = $req->validate($this->rq->rules($r), [], $this->rq->labels($r));
        $m = $this->unik(fn () => DB::connection('operations')->transaction(fn () => $r->model::create($this->rq->data($r, $req, $valid))));

        return redirect()->route('resource.show', [$modul, $res, $m->id])->with('sukses', $r->label().' tersimpan.');
    }

    public function show(string $modul, string $res, int $id)
    {
        $r = $this->buka($modul, $res, 'lihat');
        $m = $this->rq->for($r)->findOrFail($id);
        if ($r->sensitive()) {
            app(AuditService::class)->catat('lihat', $r->id, $id, null, $m->village_id);
        }
        if (request()->boolean('buka') && ($r->can('verifikasi') || $r->can('edit')) && array_filter($r->fields, fn ($f) => $f->identity() && $m->{$f->name})) {
            app(AuditService::class)->catat('lihat_identitas', $r->id, $id, null, $m->village_id);
        }
        $anak = [];
        foreach ($this->mm->resources() as $c) {
            foreach ($c->foreign() as $n => $f) {
                if ($f->target === $r->id && ($c->hidden() || ($c->can('lihat') && $this->mm->enabled($c->module, $m->village_id)))) {
                    $q = ($c->hidden() ? $c->model::query() : $this->rq->for($c))->where($n, $m->id);
                    if (($jml = (clone $q)->count()) > 0) {
                        $anak[] = ['r' => $c, 'fk' => $n, 'jumlah' => $jml, 'baris' => $q->with(array_map(fn ($x) => $x->relation(), array_values($c->foreign())))->orderByDesc('id')->limit(10)->get()];
                    }
                }
            }
        }
        $riwayat = AuditLog::with('user')->where(['objek' => $r->id, 'objek_id' => $id])->whereIn('aksi', ['tambah', 'edit', 'hapus'])->latest('id')->limit(10)->get();

        return view('resource.show', compact('r', 'm', 'anak', 'riwayat'));
    }

    public function edit(string $modul, string $res, int $id)
    {
        $r = $this->buka($modul, $res, 'edit');
        $m = $this->rq->for($r)->findOrFail($id);

        return view($r->def['form'] ?? 'resource.form', ['r' => $r, 'm' => $m, 'opsi' => $this->opsi($r, $m)]);
    }

    public function update(Request $req, string $modul, string $res, int $id)
    {
        $r = $this->buka($modul, $res, 'edit');
        $m = $this->rq->for($r)->findOrFail($id);
        $this->diDesa($m, function () use ($req, $r, $m) {
            $valid = $req->validate($this->rq->rules($r, $m), [], $this->rq->labels($r));
            $data = $this->rq->data($r, $req, $valid);
            $lama = array_filter(array_map(fn ($f) => $f->is('image', 'file', 'video') && isset($data[$f->name]) ? $m->{$f->name} : null, $r->fields));
            $this->unik(fn () => DB::connection('operations')->transaction(fn () => $m->update($data)));
            Storage::disk('local')->delete(array_values($lama));
        });

        return redirect()->route('resource.show', [$modul, $res, $id])->with('sukses', 'Perubahan tersimpan.');
    }

    public function destroy(string $modul, string $res, int $id)
    {
        $r = $this->buka($modul, $res, 'hapus');
        $m = $this->rq->for($r)->findOrFail($id);
        if ($dipakai = $this->rq->pemakai($r, $m)) {
            return back()->with('peringatan', "Tidak dapat dihapus karena masih dipakai pada data $dipakai.");
        }
        $this->diDesa($m, fn () => DB::connection('operations')->transaction(fn () => $m->delete()));

        return redirect()->route('resource.index', [$modul, $res])->with('sukses', 'Data dihapus.');
    }

    /** Berkas disimpan di luar folder publik dan hanya keluar setelah pemeriksaan izin. */
    public function berkas(string $modul, string $res, int $id, string $kolom)
    {
        $r = $this->buka($modul, $res, 'lihat');
        abort_unless(isset($r->fields[$kolom]) && $r->fields[$kolom]->is('image', 'file', 'video'), 404);
        $m = $this->rq->for($r)->findOrFail($id);
        abort_unless($m->$kolom && Storage::disk('local')->exists($m->$kolom), 404);

        return Storage::disk('local')->response($m->$kolom, null, ['Cache-Control' => 'private, max-age=600']);
    }

    /** Batasan unik gabungan di basis data dijawab sebagai kesalahan isian, bukan kesalahan server. */
    private function unik(callable $f): mixed
    {
        try {
            return $f();
        } catch (UniqueConstraintViolationException) {
            throw \Illuminate\Validation\ValidationException::withMessages(['data' => 'Data dengan kombinasi yang sama sudah ada.']);
        }
    }

    private function opsi(Resource $r, $m = null): array
    {
        $f = fn () => array_map(fn ($f) => $this->rq->options($f), array_filter($r->formFields(), fn ($f) => $f->is('fk')));

        return $m ? $this->diDesa($m, $f) : $f();
    }

    private function diDesa($m, callable $f): mixed { return $m->village_id ? $this->tenancy->runAs($m->village_id, $f) : $f(); }
}
