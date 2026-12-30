<?php

namespace Modules\Kependudukan\Http;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Kependudukan\Models\DokumenPenduduk;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kependudukan\Models\RiwayatPenduduk;
use Modules\Kependudukan\Services\ImporPenduduk;

class PendudukController extends Controller
{
    public function __construct(private Tenancy $t, private AuditService $audit) {}

    public function impor()
    {
        $this->izin('kependudukan.penduduk.tambah');

        return view('kependudukan::impor', ['hasil' => session('hasil_impor')]);
    }

    public function contoh()
    {
        $this->izin('kependudukan.penduduk.tambah');
        $isi = [ImporPenduduk::KOLOM, ['9900000101900001', '9900000101200001', 'CONTOH REKAAN', 'L', 'Medan', '01/01/1990', 'islam', 'kawin', 'WNI', 'kepala_keluarga', 'AYAH REKAAN', 'IBU REKAAN', 'Dusun I', '001', '002', 'Jalan Contoh 1', '20000', 'sma_sederajat', 'Petani', 'bekerja', '']];

        return response("\xEF\xBB\xBF".implode("\r\n", array_map(fn ($b) => implode(';', $b), $isi)), 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="contoh-impor-penduduk.csv"']);
    }

    public function unggah(Request $r, ImporPenduduk $s)
    {
        $this->izin('kependudukan.penduduk.tambah');
        if (! $this->t->activeId()) {
            return back()->with('peringatan', 'Pilih satu desa pada bilah atas sebelum mengimpor.');
        }
        $r->validate(['berkas' => 'required|file|mimes:csv,txt,xlsx|max:10240', 'mode' => 'required|in:periksa,simpan']);
        $b = $r->file('berkas');
        $h = $s->jalankan($b->getRealPath(), strtolower($b->getClientOriginalExtension()), $r->mode === 'simpan');
        $h['jumlah_salah'] = count($h['salah']);
        $h['salah'] = array_slice($h['salah'], 0, 200, true);
        $h['simpan'] = $r->mode === 'simpan';
        // Berkas sumber tidak disimpan karena memuat data pribadi.
        $this->audit->catat('impor', 'kependudukan.penduduk', null, ['mode' => $r->mode, 'baru' => $h['baru'], 'ada' => $h['ada'], 'salah' => $h['jumlah_salah']], $this->t->activeId());

        return redirect()->route('kependudukan.impor')->with('hasil_impor', $h);
    }

    public function verifikasi(Request $r, int $id)
    {
        $this->izin('kependudukan.penduduk.verifikasi');
        $p = Penduduk::findOrFail($id);
        $d = $r->validate(['status_verifikasi' => 'required|in:terverifikasi_dokumen,terverifikasi_sumber,perlu_perbaikan', 'dasar' => 'required|string|max:190'], ['dasar.required' => 'Sebutkan dokumen atau sumber yang dicocokkan.']);
        if ($d['status_verifikasi'] === 'terverifikasi_dokumen' && ! DokumenPenduduk::where(['penduduk_id' => $id, 'status_verifikasi' => 'sesuai'])->exists()) {
            return back()->withErrors(['status_verifikasi' => 'Belum ada dokumen penduduk ini yang hasil pemeriksaannya sesuai.']);
        }
        $this->t->runAs($p->village_id, function () use ($p, $d) {
            $p->update(['status_verifikasi' => $d['status_verifikasi'], 'diverifikasi_pada' => $d['status_verifikasi'] === 'perlu_perbaikan' ? null : now()]);
            RiwayatPenduduk::create(['penduduk_id' => $p->id, 'tanggal' => now(), 'jenis' => 'verifikasi', 'dasar' => $d['dasar'], 'keterangan' => \App\Modules\Field::optionLabel($d['status_verifikasi']).' oleh '.auth()->user()->name]);
        });

        return back()->with('sukses', 'Hasil verifikasi tersimpan.');
    }

    /** Pemusnahan berkas setelah batas retensi; metadata dokumen tetap ada sebagai jejak. */
    public function musnah(int $id)
    {
        $this->izin('kependudukan.dokumen_penduduk.hapus');
        $d = DokumenPenduduk::findOrFail($id);
        abort_unless($d->berkas && $d->simpan_sampai?->isPast(), 422, 'Berkas hanya dapat dimusnahkan setelah melewati batas penyimpanan.');
        Storage::disk('local')->delete($d->berkas);
        $this->t->runAs($d->village_id, fn () => $d->update(['berkas' => null, 'catatan' => trim($d->catatan."\nBerkas dimusnahkan ".now()->format('d-m-Y').' setelah batas penyimpanan.')]));
        $this->audit->catat('musnah_berkas', 'kependudukan.dokumen_penduduk', $id, null, $d->village_id);

        return back()->with('sukses', 'Berkas dimusnahkan.');
    }
}
