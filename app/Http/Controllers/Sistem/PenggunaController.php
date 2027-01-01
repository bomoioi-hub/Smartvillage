<?php

namespace App\Http\Controllers\Sistem;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\Role;
use App\Models\User;
use App\Models\Village;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PenggunaController extends Controller
{
    public const TINGKAT = ['nasional' => 0, 'provinsi' => 1, 'kabupaten' => 2, 'kecamatan' => 3, 'desa' => 4];

    public function __construct(private Tenancy $tenancy, private AuditService $audit) {}

    private function kueri()
    {
        $u = auth()->user();

        return User::with('role', 'region', 'village')->when(! $u->isSuperadmin(), function ($q) use ($u) {
            // Pengelola hanya melihat akun pada desa dan wilayah di bawahnya, bukan akun setingkat di atasnya.
            $q->where(fn ($w) => $w->whereIn('village_id', $this->tenancy->accessible())
                ->when($u->region, fn ($x) => $x->orWhereIn('region_id', Region::where('path', 'like', $u->region->path.'%')->whereKeyNot($u->region_id)->select('id'))));
        });
    }

    /** Peran yang boleh diberikan: tingkat lebih rendah, atau setingkat desa tanpa izin yang tidak dimiliki pemberi. */
    private function peran()
    {
        $u = auth()->user();
        if ($u->isSuperadmin()) {
            return Role::orderBy('id')->get();
        }
        $milik = $u->role->permissions->pluck('name');
        $t = self::TINGKAT[$u->role->scope];

        return Role::with('permissions')->orderBy('id')->get()->filter(fn ($r) => $r->key !== 'superadmin' && (self::TINGKAT[$r->scope] > $t
            || ($r->scope === 'desa' && $t === 4 && $r->permissions->pluck('name')->filter(fn ($p) => str_starts_with($p, 'sistem.'))->diff($milik)->isEmpty())))->values();
    }

    /**
     * Akun pemegang persetujuan akhir hanya dikelola tingkat kecamatan ke atas. Tanpa batas ini, operator desa dapat
     * mengganti kata sandi Kepala Desa lalu menyetujui usulannya sendiri.
     */
    private function lindungi(User $p, ?Role $baru = null): void
    {
        $u = auth()->user();
        $jaga = $p->role?->key === 'kepala_desa' || $baru?->key === 'kepala_desa';
        abort_if($jaga && ! $u->isSuperadmin() && self::TINGKAT[$u->role->scope] >= self::TINGKAT['desa'], 403, 'Akun Kepala Desa dikelola oleh administrator kecamatan atau tingkat di atasnya.');
    }

    public function index(Request $r)
    {
        $this->izin('sistem.pengguna.lihat');
        $q = $this->kueri()->when($r->filled('cari'), fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$r->cari}%")->orWhere('username', 'like', "%{$r->cari}%")))
            ->when($r->filled('role_id'), fn ($q) => $q->where('role_id', $r->role_id))->when($this->tenancy->activeId() && auth()->user()->village_id === null, fn ($q) => $q->where('village_id', $this->tenancy->activeId()));

        return view('sistem.pengguna', ['daftar' => $q->orderBy('name')->paginate(25)->withQueryString(), 'peran' => $this->peran()]);
    }

    public function form(?int $id = null)
    {
        $this->izin($id ? 'sistem.pengguna.edit' : 'sistem.pengguna.tambah');
        $u = auth()->user();
        // Kecamatan dibatasi pada yang memiliki desa terdaftar, sebab referensi nasional memuat lebih dari 7.000 kecamatan.
        $kec = Region::whereIn('id', Village::with('region:id,parent_id')->get()->pluck('region.parent_id'))->pluck('id');
        $pilih = $id ? $this->kueri()->findOrFail($id)->region_id : null;
        $wilayah = Region::where(fn ($q) => $q->whereIn('level', ['provinsi', 'kabupaten'])->orWhereIn('id', $kec)->orWhere('id', $pilih))->when(! $u->isSuperadmin(), fn ($q) => $u->region ? $q->where('path', 'like', $u->region->path.'%')->whereKeyNot($u->region_id) : $q->whereRaw('1=0'))->orderBy('path')->get();

        return view('sistem.pengguna-form', ['p' => $id ? $this->kueri()->findOrFail($id) : new User(['active' => true]), 'peran' => $this->peran(), 'desa' => Village::whereIn('id', $this->tenancy->accessible())->orderBy('name')->get(), 'wilayah' => $wilayah]);
    }

    public function simpan(Request $r, ?int $id = null)
    {
        $this->izin($id ? 'sistem.pengguna.edit' : 'sistem.pengguna.tambah');
        $p = $id ? $this->kueri()->findOrFail($id) : new User;
        $d = $r->validate([
            'name' => 'required|string|max:120', 'username' => ['required', 'regex:/^[A-Za-z0-9._-]+$/', 'max:60', Rule::unique('users')->ignore($id)], 'email' => ['nullable', 'email', Rule::unique('users')->ignore($id)], 'phone' => 'nullable|string|max:40',
            'role_id' => ['required', Rule::in($this->peran()->pluck('id'))], 'village_id' => ['nullable', Rule::in($this->tenancy->accessible())], 'region_id' => 'nullable|integer',
            'ref_type' => 'nullable|in:sekolah,unit_usaha', 'ref_id' => 'nullable|required_with:ref_type|integer', 'password' => [$id ? 'nullable' : 'required', Password::min(10)->letters()->numbers()],
        ]);
        $role = Role::find($d['role_id']);
        $this->lindungi($p, $role);
        $region = null;
        if ($role->scope === 'desa' && empty($d['village_id'])) {
            throw ValidationException::withMessages(['village_id' => 'Peran tingkat desa harus terikat pada satu desa.']);
        }
        if (! in_array($role->scope, ['desa', 'nasional'], true)) {
            $region = Region::where('level', $role->scope)->find($d['region_id'] ?? 0);
            $saya = auth()->user();
            if (! $region || (! $saya->isSuperadmin() && ! ($saya->region && str_starts_with($region->path, $saya->region->path) && $region->id !== $saya->region_id))) {
                throw ValidationException::withMessages(['region_id' => 'Pilih wilayah tingkat '.$role->scope.' dalam kewenangan Anda.']);
            }
        }
        if ($id === auth()->id() && ($role->id !== $p->role_id || ! $r->boolean('active'))) {
            throw ValidationException::withMessages(['role_id' => 'Anda tidak dapat mengubah peran atau menonaktifkan akun sendiri.']);
        }
        if (! empty($d['ref_type'])) {
            $kelas = $d['ref_type'] === 'sekolah' ? \Modules\Education\Models\Sekolah::class : \Modules\Bumdes\Models\UnitUsaha::class;
            if (! $this->tenancy->runAs((int) $d['village_id'], fn () => $kelas::whereKey($d['ref_id'])->exists())) {
                throw ValidationException::withMessages(['ref_id' => 'Data pembatas tidak ditemukan di desa ini.']);
            }
        }
        $p->fill(collect($d)->only('name', 'username', 'email', 'phone')->all());
        $p->forceFill(['role_id' => $role->id, 'village_id' => $role->scope === 'desa' ? $d['village_id'] : null, 'region_id' => $region?->id, 'ref_type' => $d['ref_type'] ?? null, 'ref_id' => ! empty($d['ref_type']) ? $d['ref_id'] : null, 'active' => $r->boolean('active'), 'updated_by' => auth()->id()]);
        if (! empty($d['password'])) {
            $p->forceFill(['password' => $d['password'], 'must_change_password' => $id !== auth()->id()]);
        }
        $id ?: $p->created_by = auth()->id();
        $p->save();
        if ($id && (! $p->active || ! empty($d['password']))) {
            $p->tokens()->delete();
        }
        $this->audit->catat($id ? 'edit' : 'tambah', 'pengguna', $p->id, ['peran' => $role->key, 'aktif' => $p->active, 'sandi_diganti' => ! empty($d['password'])], $p->village_id);

        return redirect()->route('sistem.pengguna')->with('sukses', 'Pengguna tersimpan.');
    }

    /** Jalan keluar bila pengguna kehilangan ponsel dan kode cadangannya. Hanya superadmin, dan tercatat. */
    public function resetMfa(int $id, \App\Services\MfaService $mfa)
    {
        abort_unless(auth()->user()->isSuperadmin(), 403);
        $p = User::findOrFail($id);
        $mfa->matikan($p);
        $this->audit->catat('reset_mfa', 'pengguna', $p->id, null, $p->village_id);

        return back()->with('sukses', 'Verifikasi dua langkah pengguna ini dimatikan.');
    }

    public function hapus(int $id)
    {
        $this->izin('sistem.pengguna.hapus');
        abort_if($id === auth()->id(), 422, 'Tidak dapat menghapus akun sendiri.');
        $p = $this->kueri()->findOrFail($id);
        $this->lindungi($p);
        $p->tokens()->delete();
        $p->delete();
        $this->audit->catat('hapus', 'pengguna', $id, null, $p->village_id);

        return back()->with('sukses', 'Pengguna dihapus.');
    }
}
