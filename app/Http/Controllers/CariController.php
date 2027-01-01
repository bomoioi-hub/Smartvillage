<?php

namespace App\Http\Controllers;

use App\Modules\ModuleManager;
use App\Services\ResourceQuery;
use Illuminate\Http\Request;

/** Pencarian judul lintas modul. Kolom terenkripsi dan data sensitif tidak ikut dicari. */
class CariController extends Controller
{
    private const PER_JENIS = 5;
    private const MAKS = 60;

    public function __invoke(Request $r, ModuleManager $mm, ResourceQuery $rq)
    {
        $q = trim((string) ($r->validate(['q' => 'nullable|string|max:80'])['q'] ?? ''));
        $hasil = [];
        $n = 0;
        if (mb_strlen($q) >= 3) {
            $pola = '%'.addcslashes($q, '%_\\').'%';
            foreach ($mm->resources() as $x) {
                if ($n >= self::MAKS) {
                    break;
                }
                $kol = array_keys(array_filter($x->fields, fn ($f) => $f->is('str') && ($f->name === $x->title() || in_array($f->name, ['nomor', 'kode', 'nama', 'judul', 'perihal'], true))));
                if (! $kol || $x->hidden() || $x->sensitive() || $x->light() || ! $x->can('lihat') || ! $mm->enabled($x->module)) {
                    continue;
                }
                $b = $rq->for($x)->where(fn ($w) => array_map(fn ($k) => $w->orWhere($x->key.'.'.$k, 'like', $pola), $kol))->orderByDesc($x->key.'.id')->limit(self::PER_JENIS)->get();
                if ($b->isNotEmpty()) {
                    $n += $b->count();
                    $hasil[] = ['r' => $x, 'modul' => $mm->all()[$x->module]['nama'], 'baris' => $b];
                }
            }
        }

        return view('cari', ['q' => $q, 'hasil' => $hasil, 'n' => $n]);
    }
}
