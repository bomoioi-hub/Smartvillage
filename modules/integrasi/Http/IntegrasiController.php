<?php

namespace Modules\Integrasi\Http;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Support\Tabel;
use Illuminate\Http\Request;
use Modules\Integrasi\Models\ApiCredentials;
use Modules\Integrasi\Models\ApiDataConflicts;
use Modules\Integrasi\Models\ApiEndpoints;
use Modules\Integrasi\Models\ApiImportBatches;
use Modules\Integrasi\Models\ApiImportRows;
use Modules\Integrasi\Models\ApiProviders;
use Modules\Integrasi\Models\ApiSyncJobs;
use Modules\Integrasi\Models\ApiSyncLogs;
use Modules\Integrasi\Models\DataSourceReferences;
use Modules\Integrasi\Services\ImporService;
use Modules\Integrasi\Services\SinkronService;

class IntegrasiController extends Controller
{
    public function index()
    {
        $this->izin('integrasi.api_providers.lihat');
        $log = ApiSyncLogs::where('mulai', '>=', now()->subDays(30))->where('pemicu', '<>', 'uji')->toBase();

        return view('integrasi::index', ['penyedia' => ApiProviders::orderBy('id')->get(), 'endpoint' => ApiEndpoints::get()->groupBy('provider_id'), 'kunci' => ApiCredentials::pluck('petunjuk', 'provider_id'), 'rujukan' => DataSourceReferences::orderBy('nama')->get(),
            'pantau' => ['Sinkronisasi 30 hari' => (clone $log)->count(), 'Gagal' => (clone $log)->where('status', 'gagal')->count(), 'Menunggu persetujuan' => ApiImportBatches::where('status', 'pratinjau')->count(), 'Konflik terbuka' => ApiDataConflicts::where('status', 'terbuka')->count()]]);
    }

    public function uji(int $id, SinkronService $s)
    {
        $this->izin('integrasi.api_providers.edit');
        [$ok, $pesan] = $s->uji(ApiProviders::findOrFail($id));

        return back()->with($ok ? 'sukses' : 'peringatan', $pesan);
    }

    public function kunci(Request $r, int $id, AuditService $audit)
    {
        $this->izin('integrasi.api_providers.edit');
        $p = ApiProviders::findOrFail($id);
        $d = $r->validate(['kunci' => 'nullable|string|min:8|max:500|regex:/^\S+$/']);
        app()->instance('audit.senyap', true);
        ApiCredentials::where('provider_id', $id)->get()->each->forceDelete();
        filled($d['kunci'] ?? null) && ApiCredentials::create(['provider_id' => $id, 'kunci' => $d['kunci'], 'petunjuk' => substr($d['kunci'], -4)]);
        app()->forgetInstance('audit.senyap');
        $audit->catat(filled($d['kunci'] ?? null) ? 'ganti_kredensial' : 'hapus_kredensial', 'integrasi.api_providers', $id, ['layanan' => $p->kode]);

        return back()->with('sukses', filled($d['kunci'] ?? null) ? 'Kunci disimpan terenkripsi.' : 'Kunci dihapus.');
    }

    public function aktif(int $id)
    {
        $this->izin('integrasi.api_providers.edit');
        $p = ApiProviders::findOrFail($id);
        $p->update(['aktif' => ! $p->aktif]);
        ApiSyncJobs::whereIn('endpoint_id', ApiEndpoints::where('provider_id', $id)->pluck('id'))->update(['aktif' => $p->aktif]);

        return back()->with('sukses', $p->nama.($p->aktif ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    public function sinkron()
    {
        $this->izin('integrasi.api_sync_logs.lihat');

        return view('integrasi::sinkron', ['kerja' => ApiSyncJobs::with('endpoint.provider')->get(), 'log' => ApiSyncLogs::with('job', 'provider')->latest('id')->paginate(25)]);
    }

    public function jalankan(int $id, SinkronService $s)
    {
        $this->izin('integrasi.api_sync_jobs.edit');
        set_time_limit(600);
        $l = $s->jalankan(ApiSyncJobs::findOrFail($id));

        return back()->with($l->status === 'berhasil' ? 'sukses' : 'peringatan', $l->status === 'berhasil' ? "Sinkronisasi selesai: {$l->baru} baru, {$l->berubah} berubah, {$l->tetap} tetap." : 'Sinkronisasi '.$l->status.'. '.$l->pesan);
    }

    public function impor()
    {
        $this->izin('integrasi.api_import_batches.lihat');

        return view('integrasi::impor', ['daftar' => ApiImportBatches::latest('id')->paginate(20), 'konflik' => ApiDataConflicts::where('status', 'terbuka')->oldest('id')->limit(100)->get()]);
    }

    public function unggah(Request $r, ImporService $s)
    {
        $this->izin('integrasi.api_import_batches.tambah');
        $d = $r->validate(['dataset' => 'required|in:'.implode(',', array_keys(ImporService::DATASET)), 'tahun' => 'nullable|integer|between:2016,'.now()->year, 'sumber' => 'required|string|max:190', 'berkas' => 'required|file|max:20480|extensions:csv,txt,xlsx,json']);
        $f = $r->file('berkas');
        $b = $s->tahap($d['dataset'], Tabel::baca($f->getRealPath(), $f->getClientOriginalExtension()), $f->getClientOriginalName(), $d['sumber'], isset($d['tahun']) ? (int) $d['tahun'] : null, 'berkas', hash_file('sha256', $f->getRealPath()));

        return redirect()->route('integrasi.tinjau', $b->id);
    }

    public function tinjau(int $id)
    {
        $this->izin('integrasi.api_import_batches.lihat');

        return view('integrasi::tinjau', ['b' => ApiImportBatches::findOrFail($id), 'baris' => ApiImportRows::where('batch_id', $id)->orderByRaw("field(tindakan, 'konflik', 'tidak_valid', 'baru', 'tetap')")->orderBy('nomor')->paginate(50)]);
    }

    public function putuskan(Request $r, int $id, ImporService $s, AuditService $audit)
    {
        $this->izin('integrasi.api_import_batches.setujui');
        $k = $r->validate(['keputusan' => 'required|in:terapkan,tolak'])['keputusan'];
        $b = ApiImportBatches::findOrFail($id);
        if ($k === 'tolak') {
            abort_unless($b->status === 'pratinjau', 422);
            $b->update(['status' => 'ditolak', 'diputuskan_oleh' => $r->user()->name, 'diputuskan_pada' => now()]);
            $audit->catat('tolak_impor', 'integrasi.api_import_batches', $id);

            return redirect()->route('integrasi.impor')->with('sukses', 'Impor ditolak dan tidak ada data yang berubah.');
        }
        $n = $s->terapkan($b, $r->user()->name);

        return redirect()->route('integrasi.impor')->with('sukses', "{$n['baru']} nilai diterapkan, {$n['konflik']} konflik menunggu keputusan.");
    }

    public function konflik(Request $r, int $id, ImporService $s)
    {
        $this->izin('integrasi.api_import_batches.setujui');
        $s->selesaikan(ApiDataConflicts::findOrFail($id), $r->validate(['pilih' => 'required|in:pakai_sumber,pakai_lokal'])['pilih'], $r->user()->name);

        return back()->with('sukses', 'Konflik diselesaikan.');
    }
}
