<?php

namespace App\Http\Controllers;

use App\Models\Village;
use App\Modules\ModuleManager;
use Illuminate\Http\Request;
use Modules\Governance\Models\Berita;

/** Portal berita gabungan. Hanya memuat berita terbit dari desa aktif, siapa pun yang membukanya. */
class BeritaController extends Controller
{
    private const JENIS = ['berita', 'pengumuman'];

    /** Penyaring desa dilepas dengan sengaja karena isinya sudah terbuka di portal setiap desa. */
    private function terbit()
    {
        return Berita::withoutGlobalScope('desa')->with('village')->whereIn('village_id', Village::where('active', true)->pluck('id'))
            ->whereIn('jenis', self::JENIS)->where('status', 'terbit')->whereDate('terbit_pada', '<=', now());
    }

    /** Halaman utama pembaca. Instalasi satu desa langsung menuju portal desa itu. */
    public function beranda(Request $r)
    {
        $desa = Village::where('active', true)->limit(2)->pluck('slug');

        return $desa->count() === 1 ? redirect()->route('portal', $desa[0]) : $this->index($r);
    }

    public function index(Request $r)
    {
        $kategori = app(ModuleManager::class)->resource('governance.berita')->fields['kategori']->options;
        $teks = fn (string $k) => is_string($r->query($k)) ? trim($r->query($k)) : '';
        $s = ['cari' => mb_substr($teks('cari'), 0, 100), 'kategori' => in_array($teks('kategori'), $kategori, true) ? $teks('kategori') : '', 'jenis' => in_array($teks('jenis'), self::JENIS, true) ? $teks('jenis') : '', 'desa' => mb_substr($teks('desa'), 0, 190)];
        $q = $this->terbit()
            ->when($s['kategori'], fn ($q, $v) => $q->where('kategori', $v))
            ->when($s['jenis'], fn ($q, $v) => $q->where('jenis', $v))
            ->when($s['desa'], fn ($q, $v) => $q->whereIn('village_id', Village::where('slug', $v)->pluck('id')))
            ->when($s['cari'] !== '', function ($q) use ($s) {
                $c = '%'.addcslashes($s['cari'], '%_\\').'%';
                $q->where(fn ($q) => $q->where('judul', 'like', $c)->orWhere('ringkasan', 'like', $c)->orWhere('isi', 'like', $c));
            });
        $tersaring = (bool) array_filter($s, fn ($v) => $v !== '');
        $utama = $tersaring ? collect() : $this->terbit()->orderByDesc('utama')->orderByDesc('terbit_pada')->orderByDesc('id')->limit(4)->get();

        return view('berita.index', [
            's' => $s, 'kategori' => $kategori, 'tersaring' => $tersaring, 'utama' => $utama,
            'daftar' => $q->whereNotIn('id', $utama->pluck('id'))->orderByDesc('terbit_pada')->orderByDesc('id')->paginate(12)->withPath(route('berita'))->withQueryString(),
            'desa' => Village::where('active', true)->whereIn('id', $this->terbit()->distinct()->pluck('village_id'))->orderBy('name')->get(['slug', 'name']),
        ]);
    }

    public function rss()
    {
        return response()->view('berita.rss', ['daftar' => $this->terbit()->orderByDesc('terbit_pada')->orderByDesc('id')->limit(30)->get()])->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
