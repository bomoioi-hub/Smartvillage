<?php

namespace App\Http\Controllers\Sistem;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\User;
use App\Models\Village;
use App\Modules\ModuleManager;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WilayahController extends Controller
{
    public function __construct(private Tenancy $tenancy, private AuditService $audit) {}

    /** Wilayah yang terlihat: di bawah kewenangan pengguna beserta induknya. */
    private function boleh(Region $r): bool
    {
        return $r->dalamKewenangan(auth()->user());
    }

    public function index(Request $r)
    {
        $this->izin('sistem.wilayah.lihat');
        $u = $r->user();
        $induk = $r->filled('induk') ? Region::findOrFail($r->induk) : ($u->region ?? $u->village?->region);
        abort_if($induk && ! $this->boleh($induk), 403);
        $jejak = $induk ? Region::whereIn('id', array_filter(explode('/', $induk->path)))->orderBy('path')->get()->filter(fn ($x) => $this->boleh($x)) : collect();

        return view('sistem.wilayah', ['induk' => $induk, 'jejak' => $jejak, 'daftar' => Region::with('village')->withCount('children')->where('parent_id', $induk?->id)->orderBy('code')->paginate(50)->withQueryString()]);
    }

    public function simpan(Request $r)
    {
        $this->izin('sistem.wilayah.tambah');
        $induk = $r->filled('parent_id') ? Region::findOrFail($r->parent_id) : null;
        abort_unless($induk ? $this->boleh($induk) : $r->user()->isSuperadmin(), 403);
        $level = Region::LEVEL[$induk ? array_search($induk->level, Region::LEVEL) + 1 : 0] ?? null;
        abort_unless($level, 422, 'RT adalah tingkat terendah.');
        $d = $r->validate(['code' => 'required|string|max:30|regex:/^[0-9]+(\.[0-9]+)*$/|unique:regions,code', 'name' => 'required|string|max:120']);
        $w = DB::transaction(function () use ($d, $induk, $level) {
            $w = Region::create($d + ['parent_id' => $induk?->id, 'level' => $level]);
            if ($level === 'desa') {
                Village::create(['region_id' => $w->id, 'name' => $w->name, 'slug' => Str::slug($w->name.'-'.$w->code)]);
            }

            return $w;
        });
        $this->audit->catat('tambah', 'wilayah', $w->id, $d + ['tingkat' => $level]);

        return back()->with('sukses', ucfirst($level).' ditambahkan.');
    }

    public function ubah(Request $r, Region $region)
    {
        $this->izin('sistem.wilayah.edit');
        abort_unless($this->boleh($region), 403);
        $d = $r->validate(['name' => 'required|string|max:120', 'bps_code' => 'nullable|regex:/^\d{2,16}$/', 'kemendesa_code' => 'nullable|regex:/^[0-9.]{2,20}$/']);
        $lama = $region->name;
        foreach (['bps_code' => 'kode_bps', 'kemendesa_code' => 'kode_kemendesa'] as $k => $jenis) {
            if (array_key_exists($k, $d) && (string) $d[$k] !== (string) $region->$k) {
                \App\Models\RegionChange::create(['region_id' => $region->id, 'jenis' => $jenis, 'dari' => $region->$k, 'ke' => $d[$k], 'dasar' => 'Diubah manual pada menu Wilayah', 'tanggal' => now()->toDateString(), 'user_id' => auth()->id()]);
            }
        }
        $region->update($d);
        if ($lama !== $region->name) {
            \App\Models\RegionChange::create(['region_id' => $region->id, 'jenis' => 'ganti_nama', 'dari' => $lama, 'ke' => $region->name, 'dasar' => 'Diubah manual pada menu Wilayah', 'tanggal' => now()->toDateString(), 'user_id' => auth()->id()]);
        }
        $region->village?->update(['name' => $d['name']]);
        $this->audit->catat('edit', 'wilayah', $region->id, $d);

        return back()->with('sukses', 'Data wilayah diperbarui.');
    }

    public function hapus(Region $region)
    {
        $this->izin('sistem.wilayah.hapus');
        abort_unless($this->boleh($region), 403);
        if ($region->children()->exists() || $region->village || User::withTrashed()->where('region_id', $region->id)->exists()) {
            return back()->with('peringatan', 'Wilayah yang memiliki bawahan, desa, atau pengguna tidak dapat dihapus. Nonaktifkan desanya bila sudah tidak dipakai.');
        }
        $this->audit->catat('hapus', 'wilayah', $region->id, ['nama' => $region->name]);
        $region->delete();

        return back()->with('sukses', 'Wilayah dihapus.');
    }

    public function desa(?int $id = null)
    {
        $id ??= $this->tenancy->activeId();
        if (! $id) {
            return redirect()->route('sistem.wilayah')->with('peringatan', 'Pilih desa pada bilah atas atau dari daftar wilayah.');
        }
        abort_unless(in_array($id, $this->tenancy->accessible(), true), 403);
        $this->izin('sistem.wilayah.lihat');

        return view('sistem.desa', ['d' => Village::with('region')->findOrFail($id), 'mm' => app(ModuleManager::class), 'modul' => DB::table('modul_desa')->where('village_id', $id)->pluck('aktif', 'modul_kunci')]);
    }

    public function simpanDesa(Request $r, int $id, ModuleManager $mm)
    {
        $this->izin('sistem.wilayah.edit');
        abort_unless(in_array($id, $this->tenancy->accessible(), true), 403);
        $v = Village::findOrFail($id);
        $d = $r->validate(['head_name' => 'nullable|string|max:120', 'address' => 'nullable|string|max:190', 'phone' => 'nullable|string|max:40', 'email' => 'nullable|email|max:120', 'website' => 'nullable|url:http,https|max:190', 'lat' => 'nullable|numeric|between:-90,90', 'lng' => 'nullable|numeric|between:-180,180', 'history' => 'nullable|string|max:20000', 'vision' => 'nullable|string|max:5000', 'mission' => 'nullable|string|max:10000', 'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048']);
        unset($d['logo']);
        if ($r->hasFile('logo')) {
            Storage::disk('public')->delete((string) $v->logo);
            $d['logo'] = $r->file('logo')->store('logo', 'public');
        }
        $v->update($d);
        if ($r->user()->punyaIzin('sistem.modul.edit') && $r->has('modul_form')) {
            foreach ($mm->all() as $k => $m) {
                if (! ($m['inti'] ?? false)) {
                    DB::table('modul_desa')->updateOrInsert(['village_id' => $id, 'modul_kunci' => $k], ['aktif' => in_array($k, (array) $r->input('modul', []), true)]);
                }
            }
            $mm->forget();
        }
        $this->audit->catat('edit', 'desa', $id, ['kolom' => array_keys($d)], $id);

        return back()->with('sukses', 'Identitas desa tersimpan.');
    }
}
