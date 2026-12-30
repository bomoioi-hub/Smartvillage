<?php

namespace App\Http\Controllers;

use App\Models\Initiator;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TentangController extends Controller
{
    public function index() { return view(auth()->check() ? 'tentang.dalam' : 'tentang.publik', ['inisiator' => Initiator::daftar(), 'laravel' => app()->version(), 'php' => PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION]); }

    public function kelola(?int $id = null)
    {
        $this->superadmin();

        return view('tentang.kelola', ['daftar' => Initiator::orderBy('urutan')->get(), 'i' => $id ? Initiator::findOrFail($id) : new Initiator(['aktif' => true, 'institusi' => 'Universitas Sumatera Utara', 'urutan' => Initiator::max('urutan') + 1])]);
    }

    public function simpan(Request $r, AuditService $audit, ?int $id = null)
    {
        $this->superadmin();
        $d = $r->validate(['urutan' => 'required|integer|between:1,99', 'gelar_depan' => 'nullable|string|max:60', 'nama' => 'required|string|max:120', 'gelar_belakang' => 'nullable|string|max:80', 'institusi' => 'required|string|max:160', 'keahlian' => 'nullable|string|max:190', 'biografi' => 'nullable|string|max:5000', 'publikasi' => 'nullable|string|max:5000', 'tautan' => 'nullable|string|max:2000', 'foto' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048|dimensions:max_width=4000,max_height=4000']);
        $i = $id ? Initiator::findOrFail($id) : new Initiator;
        unset($d['foto']);
        $d['tautan'] = $this->tautan($d['tautan'] ?? '');
        $d['aktif'] = $r->boolean('aktif');
        if ($r->hasFile('foto') || $r->boolean('hapus_foto')) {
            $i->foto && Storage::disk('public')->delete($i->foto);
            $d['foto'] = $r->hasFile('foto') ? $r->file('foto')->store('aplikasi', 'public') : null;
        }
        $i->fill($d)->save();
        $audit->catat($id ? 'edit' : 'tambah', 'inisiator', $i->id, ['nama' => $i->nama]);

        return redirect()->route('sistem.inisiator')->with('sukses', 'Profil inisiator tersimpan.');
    }

    public function hapus(int $id, AuditService $audit)
    {
        $this->superadmin();
        $i = Initiator::findOrFail($id);
        $i->foto && Storage::disk('public')->delete($i->foto);
        $audit->catat('hapus', 'inisiator', $id, ['nama' => $i->nama]);
        $i->delete();

        return redirect()->route('sistem.inisiator')->with('sukses', 'Profil inisiator dihapus.');
    }

    /** Satu tautan per baris, bentuk "Google Scholar | https://...". Hanya HTTPS agar skema berbahaya tidak lolos. */
    private function tautan(string $s): array
    {
        $o = [];
        foreach (array_filter(array_map('trim', preg_split('/\R/', $s))) as $b) {
            [$l, $u] = array_pad(array_map('trim', explode('|', $b, 2)), 2, null);
            if (! $u || ! str_starts_with($u, 'https://') || ! filter_var($u, FILTER_VALIDATE_URL)) {
                throw ValidationException::withMessages(['tautan' => 'Tulis satu tautan per baris, misalnya: Google Scholar | https://alamat.']);
            }
            $o[] = ['label' => mb_substr($l, 0, 60), 'url' => $u];
        }

        return $o;
    }

    private function superadmin(): void { abort_unless(auth()->user()->isSuperadmin(), 403); }
}
