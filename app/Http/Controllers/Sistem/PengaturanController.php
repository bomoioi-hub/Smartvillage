<?php

namespace App\Http\Controllers\Sistem;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Modul;
use App\Models\Notifikasi;
use App\Models\Pengaturan;
use App\Modules\ModuleManager;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $this->izin('sistem.pengaturan.lihat');

        return view('sistem.pengaturan', ['s' => app('pengaturan')]);
    }

    public function simpan(Request $r, AuditService $audit)
    {
        $this->izin('sistem.pengaturan.edit');
        $d = $r->validate(['nama_aplikasi' => 'required|string|max:60', 'instansi' => 'nullable|string|max:120', 'alamat' => 'nullable|string|max:190', 'kontak' => 'nullable|string|max:120', 'footer' => 'nullable|string|max:190', 'warna' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], 'bahasa' => 'required|in:id', 'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048', 'favicon' => 'nullable|image|mimes:png|max:512']);
        foreach (['logo', 'favicon'] as $f) {
            unset($d[$f]);
            if ($r->hasFile($f)) {
                Storage::disk('public')->delete((string) (app('pengaturan')[$f] ?? ''));
                $d[$f] = $r->file($f)->store('aplikasi', 'public');
            }
        }
        $d['notif_email'] = $r->boolean('notif_email') ? '1' : '0';
        $d['notif_whatsapp'] = $r->boolean('notif_whatsapp') ? '1' : '0';
        $d['mfa_wajib'] = $r->boolean('mfa_wajib') ? '1' : '0';
        foreach ($d as $k => $v) {
            Pengaturan::updateOrCreate(['kunci' => $k], ['nilai' => $v]);
        }
        $audit->catat('edit', 'pengaturan', null, ['kunci' => array_keys($d)]);

        return back()->with('sukses', 'Pengaturan tersimpan.');
    }

    public function modul(ModuleManager $mm)
    {
        $this->izin('sistem.modul.lihat');

        return view('sistem.modul', ['mm' => $mm, 'status' => Modul::all()->keyBy('kunci')]);
    }

    public function simpanModul(Request $r, ModuleManager $mm, AuditService $audit)
    {
        $this->izin('sistem.modul.edit');
        // Berlaku untuk seluruh desa. Operator mengatur modul desanya sendiri dari menu Identitas Desa.
        abort_unless($r->user()->isSuperadmin(), 403);
        $aktif = (array) $r->input('aktif', []);
        foreach ($mm->all() as $k => $m) {
            Modul::updateOrCreate(['kunci' => $k], ['nama' => $m['nama'], 'aktif' => ($m['inti'] ?? false) || in_array($k, $aktif, true)]);
        }
        $audit->catat('edit', 'modul', null, ['aktif' => $aktif]);

        return back()->with('sukses', 'Status modul diperbarui.');
    }

    public function audit(Request $r, Tenancy $t)
    {
        $this->izin('sistem.audit.lihat');
        $q = AuditLog::with('user', 'village')->when(! $r->user()->isSuperadmin() || $t->activeId(), fn ($q) => $q->whereIn('village_id', $t->ids()))
            ->when($r->filled('aksi'), fn ($q) => $q->where('aksi', $r->aksi))->when($r->filled('objek'), fn ($q) => $q->where('objek', 'like', '%'.$r->objek.'%'))
            ->when($r->filled('dari'), fn ($q) => $q->where('created_at', '>=', $r->date('dari')))->when($r->filled('sampai'), fn ($q) => $q->where('created_at', '<=', $r->date('sampai')->endOfDay()));

        return view('sistem.audit', ['daftar' => $q->latest('id')->paginate(50)->withQueryString()]);
    }

    public function notifikasi(Request $r)
    {
        return view('sistem.notifikasi', ['daftar' => Notifikasi::where('user_id', $r->user()->id)->latest('id')->paginate(30)]);
    }

    public function bacaNotifikasi(Request $r, ?int $id = null)
    {
        $q = Notifikasi::where('user_id', $r->user()->id)->whereNull('dibaca_pada');
        $n = $id ? Notifikasi::where('user_id', $r->user()->id)->findOrFail($id) : null;
        $id ? $q->whereKey($id)->update(['dibaca_pada' => now()]) : $q->update(['dibaca_pada' => now()]);

        // url selalu dibuat sistem dan berupa jalur lokal.
        return $n?->url && str_starts_with($n->url, '/') && ! str_starts_with($n->url, '//') ? redirect(url($n->url)) : back();
    }
}
