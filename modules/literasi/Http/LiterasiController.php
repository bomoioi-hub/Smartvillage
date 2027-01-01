<?php

namespace Modules\Literasi\Http;

use App\Http\Controllers\Controller;
use App\Modules\Field;
use App\Modules\ModuleManager;
use App\Services\ResourceQuery;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LiterasiController extends Controller
{
    public function __construct(private ModuleManager $mm, private ResourceQuery $rq, private Tenancy $t) {}

    private function q(string $k) { return $this->rq->for($this->mm->resource($k)); }
    private function kelompok(string $k, string $kol): array { return $this->q($k)->toBase()->selectRaw("$kol k, count(*) n")->groupBy($kol)->orderByDesc('n')->pluck('n', 'k')->mapWithKeys(fn ($n, $x) => [Field::optionLabel((string) $x) => $n])->all(); }

    public function ringkasan()
    {
        $this->izin('literasi.buku_pustaka.laporan');
        $b = fn ($i) => auth()->user()->punyaIzin("$i.lihat");

        return view('literasi::ringkasan', [
            'angka' => array_filter([
                'Judul buku' => $this->q('literasi.buku_pustaka')->count(), 'Eksemplar' => (int) $this->q('literasi.buku_pustaka')->sum('jumlah'),
                'Sedang dipinjam' => $b('literasi.pinjaman_buku') ? $this->q('literasi.pinjaman_buku')->where('status', 'dipinjam')->count() : null,
                'Terlambat kembali' => $b('literasi.pinjaman_buku') ? $this->q('literasi.pinjaman_buku')->where('status', 'dipinjam')->where('jatuh_tempo', '<', now()->toDateString())->count() : null,
                'Peserta kegiatan tahun ini' => $b('literasi.kegiatan_literasi') ? (int) $this->q('literasi.kegiatan_literasi')->where('tanggal', '>=', now()->startOfYear()->toDateString())->sum(\DB::raw('peserta_laki + peserta_perempuan')) : null,
                'Guru aktif' => $b('literasi.guru_sekolah') ? $this->q('literasi.guru_sekolah')->where('aktif', true)->count() : null,
            ], fn ($v) => $v !== null),
            'bagian' => array_filter(['Koleksi menurut kategori' => $this->kelompok('literasi.buku_pustaka', 'kategori')] + ($b('literasi.anak_putus_sekolah') ? ['Anak putus sekolah menurut status' => $this->kelompok('literasi.anak_putus_sekolah', 'status'), 'Penyebab putus sekolah' => $this->kelompok('literasi.anak_putus_sekolah', 'penyebab')] : []) + ($b('literasi.beasiswa_desa') ? ['Bantuan pendidikan menurut status' => $this->kelompok('literasi.beasiswa_desa', 'status')] : [])),
        ]);
    }

    public function kembali(Request $r, int $id)
    {
        $this->izin('literasi.pinjaman_buku.edit');
        $d = $r->validate(['status' => 'required|in:dikembalikan,hilang']);
        $p = $this->q('literasi.pinjaman_buku')->findOrFail($id);
        if ($p->status !== 'dipinjam') {
            throw ValidationException::withMessages(['status' => 'Peminjaman ini sudah selesai.']);
        }
        $this->t->runAs($p->village_id, fn () => $p->forceFill($d + ['tanggal_kembali' => now()->toDateString()])->save());

        return back()->with('sukses', $d['status'] === 'hilang' ? 'Buku dicatat hilang dan eksemplarnya tidak dapat dipinjam lagi.' : 'Pengembalian dicatat.');
    }
}
