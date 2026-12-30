<?php

namespace Modules\Wilayah\Http;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\RegionChange;
use App\Models\RegionImportBatch;
use App\Models\RegionVersion;
use App\Services\AuditService;
use App\Support\Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Wilayah\Services\ReferensiService;

class WilayahNasionalController extends Controller
{
    public function __construct(private ReferensiService $s, private AuditService $audit) {}

    private function kueri(Request $r)
    {
        return Region::whereIn('level', ['provinsi', 'kabupaten', 'kecamatan', 'desa'])
            ->when($r->filled('jenis'), fn ($q) => $q->where('kind', (string) $r->string('jenis')))
            ->when($r->input('aktif') !== null && $r->input('aktif') !== '', fn ($q) => $q->where('active', $r->boolean('aktif')))
            ->when($r->filled('induk') && ($i = Region::find($r->integer('induk'))), fn ($q) => $q->where('path', 'like', $i->path.'%')->whereKeyNot($i->id))
            ->when($r->filled('cari'), function ($q) use ($r) {
                $c = trim((string) $r->string('cari'));
                preg_match('/^\d[\d.]*$/', $c) ? $q->where(fn ($w) => $w->where('code', 'like', $c.'%')->orWhere('bps_code', 'like', $c.'%')) : $q->where('name', 'like', '%'.addcslashes($c, '%_\\').'%');
            });
    }

    public function index(Request $r)
    {
        $this->izin('sistem.wilayah.lihat');
        $r->validate(['jenis' => 'nullable|string|max:20', 'cari' => 'nullable|string|max:80', 'induk' => 'nullable|integer']);

        return view('wilayah::index', [
            'daftar' => $this->kueri($r)->with('parent.parent.parent', 'version')->orderBy('code')->paginate(25)->withQueryString(),
            'jumlah' => Region::where('active', true)->whereIn('level', ['provinsi', 'kabupaten', 'kecamatan', 'desa'])->selectRaw('kind, count(*) n')->groupBy('kind')->pluck('n', 'kind'),
            'versi' => RegionVersion::whereNotNull('diterapkan_pada')->latest('diterapkan_pada')->first(),
            'induk' => $r->filled('induk') ? Region::find($r->integer('induk')) : null,
        ]);
    }

    /** Pilihan bertingkat. Nama wilayah adalah data publik, jadi cukup dengan masuk ke aplikasi. */
    public function anak(Request $r)
    {
        $r->validate(['induk' => 'nullable|integer']);

        return response()->json(Region::where('parent_id', $r->integer('induk') ?: null)->where('active', true)->whereIn('level', ['provinsi', 'kabupaten', 'kecamatan', 'desa'])->orderBy('code')->get(['id', 'code', 'name', 'kind', 'level', 'bps_code'])
            ->map(fn ($x) => ['id' => $x->id, 'kode' => $x->code, 'bps' => $x->bps_code, 'nama' => $x->level === 'desa' || $x->kind === 'kota' ? $x->sebutan() : $x->name]));
    }

    public function rinci(Region $region)
    {
        $this->izin('sistem.wilayah.lihat');

        return view('wilayah::rinci', ['w' => $region->load('version', 'village', 'parent'), 'jejak' => Region::whereIn('id', array_filter(explode('/', $region->path)))->orderByRaw('length(path)')->get(), 'anak' => $region->children()->selectRaw('kind, count(*) n')->groupBy('kind')->pluck('n', 'kind'),
            'riwayat' => RegionChange::with('terkait', 'user', 'version')->where(fn ($q) => $q->where('region_id', $region->id)->orWhere('terkait_id', $region->id))->latest('tanggal')->latest('id')->get()]);
    }

    public function ekspor(Request $r)
    {
        $this->izin('sistem.wilayah.ekspor');
        $r->validate(['format' => 'required|in:csv,xlsx']);
        $q = $this->kueri($r);
        $n = (clone $q)->count();
        abort_if($r->format === 'xlsx' && $n > 20000, 422, 'Ekspor Excel dibatasi 20.000 baris. Persempit saringan atau pilih CSV.');
        $kol = ['kode_kemendagri', 'kode_bps', 'nama', 'jenis', 'status', 'versi_referensi'];
        $baris = fn () => $q->leftJoin('region_versions as v', 'v.id', '=', 'regions.version_id')->orderBy('regions.code')->toBase()->select('regions.code', 'regions.bps_code', 'regions.name', 'regions.kind', 'regions.active', 'v.kode')->cursor();
        $isi = fn ($x) => [(string) $x->code, (string) $x->bps_code, $x->name, $x->kind, $x->active ? 'aktif' : 'tidak aktif', (string) $x->kode];
        $this->audit->catat('ekspor', 'wilayah', null, ['format' => $r->format, 'baris' => $n]);
        $nama = 'master-wilayah-'.now()->format('Ymd-Hi');
        if ($r->format === 'xlsx') {
            $t = tempnam(sys_get_temp_dir(), 'wil');
            Xlsx::tulis($t, 'Master Wilayah', [$kol, ...$baris()->map($isi)->all()], [0]);

            return response()->download($t, "$nama.xlsx")->deleteFileAfterSend();
        }

        return response()->streamDownload(function () use ($kol, $baris, $isi) {
            $h = fopen('php://output', 'w');
            fwrite($h, "\xEF\xBB\xBF");
            fputcsv($h, $kol, ';', '"', '');
            foreach ($baris() as $x) {
                fputcsv($h, array_map(Xlsx::amanCsv(...), $isi($x)), ';', '"', '');
            }
            fclose($h);
        }, "$nama.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function impor()
    {
        $this->izin('sistem.wilayah.setujui');

        return view('wilayah::impor', ['daftar' => RegionImportBatch::with('version', 'user')->latest('id')->paginate(15), 'versi' => RegionVersion::with('pemutus')->whereNotNull('diterapkan_pada')->latest('diterapkan_pada')->get(), 'paket' => ReferensiService::PAKET, 'terpasang' => RegionVersion::where('kode', ReferensiService::PAKET['kode'])->whereNotNull('diterapkan_pada')->exists()]);
    }

    public function unggah(Request $r)
    {
        $this->izin('sistem.wilayah.setujui');
        abort_unless($r->user()->nasional(), 403, 'Referensi nasional hanya dapat diperbarui oleh administrator nasional.');
        set_time_limit(600);
        if ($r->boolean('paket')) {
            $b = $this->s->siapkan(ReferensiService::paket(), 'gz', ReferensiService::PAKET, 'penuh', $r->user()->id);
        } else {
            $d = $r->validate(['berkas' => 'required|file|max:30720|extensions:csv,txt,xlsx,json', 'kode' => 'required|string|max:60|regex:/^[A-Za-z0-9._-]+$/', 'nama' => 'required|string|max:190', 'regulasi' => 'required|string|max:190', 'sumber_url' => 'nullable|url:http,https|max:190', 'lingkup' => 'required|in:penuh,sebagian']);
            $b = $this->s->siapkan($r->file('berkas')->getRealPath(), $r->file('berkas')->getClientOriginalExtension(), collect($d)->only('kode', 'nama', 'regulasi', 'sumber_url')->all(), $d['lingkup'], $r->user()->id);
        }
        $this->audit->catat('tambah', 'referensi_wilayah', $b->id, $b->ringkasan);

        return redirect()->route('wilayah.tinjau', $b->id)->with('sukses', 'Berkas selesai diperiksa. Tinjau perbedaannya sebelum menerapkan.');
    }

    public function tinjau(Request $r, RegionImportBatch $batch)
    {
        $this->izin('sistem.wilayah.setujui');

        return view('wilayah::tinjau', ['b' => $batch->load('version', 'user'), 'baris' => DB::table('region_import_rows')->where('batch_id', $batch->id)->when($r->filled('tindakan'), fn ($q) => $q->where('tindakan', (string) $r->string('tindakan')))->orderByRaw("field(tindakan, 'tidak_valid', 'duplikat', 'ubah_kode', 'ubah_nama', 'nonaktif', 'baru', 'tetap')")->orderBy('code')->paginate(50)->withQueryString()]);
    }

    public function putuskan(Request $r, RegionImportBatch $batch)
    {
        $this->izin('sistem.wilayah.setujui');
        abort_unless($r->user()->nasional(), 403);
        $d = $r->validate(['keputusan' => 'required|in:terapkan,tolak']);
        set_time_limit(600);
        if ($d['keputusan'] === 'tolak') {
            $this->s->tolak($batch, $r->user()->id);

            return redirect()->route('wilayah.impor')->with('sukses', 'Impor ditolak. Data wilayah tidak berubah.');
        }
        $n = $this->s->terapkan($batch, $r->user()->id);

        return redirect()->route('wilayah.index')->with('sukses', 'Referensi diterapkan: '.collect($n)->filter()->map(fn ($v, $k) => str_replace('_', ' ', $k).' '.number_format($v, 0, ',', '.'))->implode(', ').'.');
    }

    public function perubahan(Request $r)
    {
        $this->izin('sistem.wilayah.lihat');

        return view('wilayah::perubahan', ['daftar' => RegionChange::with('region', 'terkait', 'version', 'user')->when($r->filled('jenis'), fn ($q) => $q->where('jenis', (string) $r->string('jenis')))->latest('tanggal')->latest('id')->paginate(30)->withQueryString()]);
    }

    /** Pemekaran dan penggabungan tidak dapat disimpulkan dari perbandingan kode, jadi dicatat petugas beserta dasar hukumnya. */
    public function catat(Request $r)
    {
        $this->izin('sistem.wilayah.setujui');
        $d = $r->validate(['jenis' => 'required|in:pemekaran,penggabungan', 'asal' => 'required|string|exists:regions,code', 'hasil' => 'required|string|different:asal|exists:regions,code', 'dasar' => 'required|string|max:190', 'tanggal' => 'required|date|before_or_equal:today']);
        [$a, $h] = [Region::where('code', $d['asal'])->first(), Region::where('code', $d['hasil'])->first()];
        if ($a->level !== $h->level) {
            throw \Illuminate\Validation\ValidationException::withMessages(['hasil' => 'Kedua wilayah harus setingkat.']);
        }
        abort_unless($a->dalamKewenangan($r->user()) && $h->dalamKewenangan($r->user()), 403);
        $c = RegionChange::create(['region_id' => $a->id, 'terkait_id' => $h->id, 'jenis' => $d['jenis'], 'dari' => $a->code, 'ke' => $h->code, 'dasar' => $d['dasar'], 'tanggal' => $d['tanggal'], 'user_id' => $r->user()->id]);
        $this->audit->catat('tambah', 'perubahan_wilayah', $c->id, $d);

        return back()->with('sukses', 'Riwayat perubahan wilayah dicatat.');
    }
}
