<?php

namespace Modules\Kualitas\Http;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Support\Tenancy;
use App\Support\Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Models\BuktiKasus;
use Modules\Kualitas\Models\KasusData;
use Modules\Kualitas\Services\KasusService;

class KasusController extends Controller
{
    public function __construct(private Tenancy $t, private KasusService $s) {}

    public function index(Request $r)
    {
        $this->izin('kualitas.kasus_data.lihat');
        $q = KasusData::with('penduduk', 'village:id,name');
        foreach (['status', 'jenis', 'prioritas'] as $k) {
            $r->filled($k) && is_string($r->$k) && $q->where($k, $r->$k);
        }
        $r->boolean('milik') && $q->where('petugas_id', auth()->id());

        return view('kualitas::kasus', ['daftar' => $q->orderByRaw("field(status,'closed','resolved') , tenggat")->paginate(25)->withQueryString(), 'jumlah' => KasusData::selectRaw('status, count(*) n')->groupBy('status')->pluck('n', 'status'),
            'jenis' => app(\App\Modules\ModuleManager::class)->resource('kualitas.kasus_data')->fields['jenis']->options, 'penduduk' => $r->filled('penduduk') ? Penduduk::find((int) $r->penduduk) : null]);
    }

    public function buat(Request $r)
    {
        $this->izin('kualitas.kasus_data.tambah');
        $f = app(\App\Modules\ModuleManager::class)->resource('kualitas.kasus_data')->fields;
        $d = $r->validate(['jenis' => 'required|in:'.implode(',', $f['jenis']->options), 'prioritas' => 'required|in:'.implode(',', $f['prioritas']->options), 'uraian' => 'required|string|min:5|max:5000', 'penduduk_id' => 'nullable|integer']);
        $p = isset($d['penduduk_id']) ? Penduduk::findOrFail($d['penduduk_id']) : null;
        $desa = $p?->village_id ?? $this->t->activeId();
        if (! $desa) {
            return back()->with('peringatan', 'Pilih satu desa pada bilah atas sebelum membuat kasus.');
        }
        $k = $this->t->runAs($desa, fn () => $this->s->buat($d));

        return redirect()->route('resource.show', ['kualitas', 'kasus_data', $k->id])->with('sukses', "Kasus {$k->nomor} dibuka.");
    }

    public function otomatis()
    {
        $this->izin('kualitas.kasus_data.tambah');
        if (! $this->t->activeId()) {
            return back()->with('peringatan', 'Pilih satu desa pada bilah atas.');
        }
        $n = $this->s->dariTemuan();

        return redirect()->route('kualitas.kasus')->with('sukses', $n ? "$n kasus dibuka dari temuan tingkat tinggi." : 'Semua temuan tingkat tinggi sudah memiliki kasus.');
    }

    public function langkah(Request $r, int $id)
    {
        $d = $r->validate(['status' => 'required|string|max:40', 'catatan' => 'nullable|string|max:190', 'petugas_id' => 'nullable|integer', 'tenggat' => 'nullable|date|after_or_equal:today', 'prioritas' => 'nullable|in:rendah,sedang,tinggi,mendesak', 'kolom_koreksi' => 'nullable|string|max:60', 'nilai_usulan' => 'nullable|string|max:190', 'dasar_usulan' => 'nullable|string|max:190', 'jalur_koreksi' => 'nullable|in:lokal,opensid,dukcapil']);
        $this->s->langkah(KasusData::findOrFail($id), $d['status'], $d, auth()->user());

        return back()->with('sukses', 'Status kasus menjadi '.KasusService::LABEL[$d['status']].'.');
    }

    public function bukti(Request $r, int $id)
    {
        $this->izin('kualitas.kasus_data.edit');
        $k = KasusData::findOrFail($id);
        $d = $r->validate(['nama' => 'required|string|max:190', 'berkas' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240']);
        $this->t->runAs($k->village_id, fn () => BuktiKasus::create(['kasus_id' => $k->id, 'nama' => $d['nama'], 'berkas' => $r->file('berkas')->store('modul/kualitas/bukti_kasus', 'local')]));

        return back()->with('sukses', 'Bukti ditambahkan.');
    }

    public function berkas(int $id, AuditService $audit)
    {
        $this->izin('kualitas.kasus_data.lihat');
        $b = BuktiKasus::findOrFail($id);
        abort_unless(Storage::disk('local')->exists($b->berkas), 404);
        $audit->catat('lihat', 'kualitas.bukti_kasus', $id, null, $b->village_id);

        return Storage::disk('local')->response($b->berkas, null, ['Cache-Control' => 'private, no-store']);
    }

    /** Daftar koreksi yang disetujui untuk diketik operator di OpenSID. Aplikasi ini tidak menulis ke OpenSID. */
    public function koreksi(AuditService $audit)
    {
        $this->izin('kualitas.kasus_data.setujui');
        $this->izin('kualitas.kasus_data.ekspor');
        $q = KasusData::with('penduduk')->where(['status' => 'approved', 'jalur_koreksi' => 'opensid'])->get();
        $h = [['Nomor kasus', 'ID OpenSID', 'Nama', 'Empat angka akhir NIK', 'Kolom', 'Nilai usulan', 'Dasar usulan']];
        foreach ($q as $k) {
            $h[] = [$k->nomor, $k->penduduk?->external_id, $k->penduduk?->nama, substr((string) $k->penduduk?->nik, -4), $k->kolom_koreksi, $k->nilai_usulan, $k->dasar_usulan];
        }
        $audit->catat('ekspor', 'kualitas.koreksi_opensid', null, ['baris' => count($h) - 1], $this->t->activeId());
        $t = tempnam(sys_get_temp_dir(), 'kor');
        Xlsx::tulis($t, 'Koreksi OpenSID', $h, [0]);

        return response()->download($t, 'koreksi-opensid-'.now()->format('Ymd').'.xlsx')->deleteFileAfterSend();
    }
}
