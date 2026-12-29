<?php

namespace App\Http\Controllers\Sistem;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Modules\ModuleManager;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PeranController extends Controller
{
    public function index()
    {
        $this->izin('sistem.peran.lihat');

        return view('sistem.peran', ['daftar' => Role::withCount('users', 'permissions')->orderBy('id')->get()]);
    }

    public function simpanBaru(Request $r, AuditService $audit)
    {
        $this->izin('sistem.peran.tambah');
        abort_unless($r->user()->isSuperadmin(), 403);
        $d = $r->validate(['name' => 'required|string|max:100|unique:roles,name', 'scope' => 'required|in:nasional,provinsi,kabupaten,kecamatan,desa']);
        $p = Role::create($d + ['key' => Str::slug($d['name'], '_')]);
        $audit->catat('tambah', 'peran', $p->id, $d);

        return redirect()->route('sistem.peran.izin', $p->id)->with('sukses', 'Peran dibuat. Atur izinnya di bawah ini.');
    }

    public function form(Role $role, ModuleManager $mm)
    {
        $this->izin('sistem.peran.lihat');

        return view('sistem.peran-izin', ['peran' => $role, 'mm' => $mm, 'punya' => $role->permissions->pluck('name')->flip()->all()]);
    }

    public function simpan(Request $r, Role $role, ModuleManager $mm, AuditService $audit)
    {
        $this->izin('sistem.peran.edit');
        abort_unless($r->user()->isSuperadmin(), 403);
        abort_if($role->key === 'superadmin', 422, 'Izin superadmin tidak dapat dikurangi.');
        $pilih = array_intersect((array) $r->input('izin', []), $mm->permissions());
        $lama = $role->permissions->pluck('name')->all();
        $role->permissions()->sync(Permission::whereIn('name', $pilih)->pluck('id'));
        $audit->catat('edit', 'peran', $role->id, ['ditambah' => array_values(array_diff($pilih, $lama)), 'dicabut' => array_values(array_diff($lama, $pilih))]);

        return back()->with('sukses', 'Izin peran diperbarui.');
    }

    public function hapus(Role $role, AuditService $audit)
    {
        $this->izin('sistem.peran.hapus');
        abort_unless(request()->user()->isSuperadmin(), 403);
        if ($role->is_system || $role->users()->withTrashed()->exists()) {
            return back()->with('peringatan', 'Peran bawaan atau peran yang masih dipakai tidak dapat dihapus.');
        }
        $audit->catat('hapus', 'peran', $role->id, ['nama' => $role->name]);
        $role->delete();

        return back()->with('sukses', 'Peran dihapus.');
    }
}
