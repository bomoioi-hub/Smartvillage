<?php

namespace App\Http\Controllers\Sistem;

use App\Http\Controllers\Controller;
use App\Modules\ModuleManager;
use App\Modules\Resource;
use App\Services\AuditService;
use App\Services\ResourceQuery;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Memulihkan data yang dihapus. Penghapusan permanen sengaja tidak disediakan di layar. */
class SampahController extends Controller
{
    public function __construct(private ModuleManager $mm, private ResourceQuery $rq, private Tenancy $t) {}

    private function boleh(Resource $r): bool { return ! $r->hidden() && ! $r->readonly() && ! $r->light() && $r->can('hapus') && $this->mm->enabled($r->module); }

    public function index(Request $q)
    {
        $jenis = array_filter($this->mm->resources(), fn ($r) => $this->boleh($r));
        abort_unless($jenis, 403);
        $id = (string) $q->query('jenis');
        $isi = null;
        $jumlah = [];
        foreach ($jenis as $r) {
            if ($n = $this->rq->for($r)->onlyTrashed()->count()) {
                $jumlah[$r->id] = [$r->label(), $n];
            }
        }
        if (isset($jumlah[$id])) {
            $isi = $this->rq->for($this->mm->resource($id))->onlyTrashed()->orderByDesc('deleted_at')->paginate(25)->withQueryString();
        }

        return view('sistem.sampah', compact('jumlah', 'id', 'isi'));
    }

    public function pulihkan(Request $q, AuditService $a)
    {
        $d = $q->validate(['jenis' => 'required|string|max:120', 'id' => 'required|integer']);
        $r = $this->mm->resource($d['jenis']);
        abort_unless($this->boleh($r), 403);
        $m = $this->rq->for($r)->onlyTrashed()->findOrFail($d['id']);
        foreach ($r->foreign() as $n => $f) {
            if ($m->$n && ! $this->t->system(fn () => $this->mm->resource($f->target)->model::whereKey($m->$n)->exists())) {
                return back()->with('peringatan', "Pulihkan dahulu {$f->label} yang dirujuk data ini.");
            }
        }
        $f = fn () => DB::connection('operations')->transaction(fn () => $m->restore());
        $r->tenant() ? $this->t->runAs($m->village_id, $f) : $f();
        $a->catat('pulihkan', $r->id, $m->id, null, $m->village_id);

        return back()->with('sukses', 'Data dipulihkan.');
    }
}
