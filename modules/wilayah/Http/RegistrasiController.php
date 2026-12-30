<?php

namespace Modules\Wilayah\Http;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\Village;
use App\Models\VillageRegistration as Reg;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Pendaftaran desa sebagai tenant, berpatokan pada kode Kemendagri yang sudah ada di referensi wilayah. */
class RegistrasiController extends Controller
{
    /** status kini => [aksi => [status baru, izin]] */
    public const ALUR = [
        'draft' => ['ajukan' => ['menunggu_verifikasi', 'tambah']],
        'perlu_perbaikan' => ['ajukan' => ['menunggu_verifikasi', 'tambah'], 'tolak' => ['ditolak', 'setujui']],
        'menunggu_verifikasi' => ['setujui' => ['disetujui', 'setujui'], 'perbaiki' => ['perlu_perbaikan', 'verifikasi'], 'tolak' => ['ditolak', 'setujui']],
        'disetujui' => ['nonaktifkan' => ['nonaktif', 'setujui']],
        'nonaktif' => ['aktifkan' => ['disetujui', 'setujui']],
        'ditolak' => [],
    ];

    public function __construct(private AuditService $audit, private Tenancy $t) {}

    private function kueri()
    {
        $u = auth()->user();
        $q = Reg::with('region.parent.parent.parent', 'user');
        if (! $u->nasional()) {
            $jalur = $u->region?->path ?? $u->village?->region?->path;
            $jalur ? $q->whereHas('region', fn ($x) => $x->where('path', 'like', $jalur.'%')) : $q->whereRaw('1 = 0');
        }

        return $q;
    }

    public function index(Request $r)
    {
        $this->izin('sistem.registrasi.lihat');

        return view('wilayah::registrasi', ['daftar' => $this->kueri()->when($r->filled('status'), fn ($q) => $q->where('status', (string) $r->string('status')))->latest('id')->paginate(25)->withQueryString(), 'jumlah' => $this->kueri()->toBase()->reorder()->selectRaw('status, count(*) n')->groupBy('status')->pluck('n', 'status')]);
    }

    public function form(?int $reg = null)
    {
        $this->izin($reg ? 'sistem.registrasi.edit' : 'sistem.registrasi.tambah');
        $m = $reg ? $this->kueri()->findOrFail($reg) : new Reg;
        abort_if($reg && ! in_array($m->status, ['draft', 'perlu_perbaikan'], true), 422, 'Pengajuan pada status ini tidak dapat diubah.');

        return view('wilayah::registrasi-form', ['m' => $m]);
    }

    public function simpan(Request $r, ?int $reg = null)
    {
        $this->izin($reg ? 'sistem.registrasi.edit' : 'sistem.registrasi.tambah');
        $m = $reg ? $this->kueri()->findOrFail($reg) : new Reg;
        abort_if($reg && ! in_array($m->status, ['draft', 'perlu_perbaikan'], true), 422, 'Pengajuan pada status ini tidak dapat diubah.');
        $d = $r->validate(['provinsi_id' => 'required|integer', 'kabupaten_id' => 'required|integer', 'kecamatan_id' => 'required|integer', 'region_id' => 'required|integer', 'bps_code' => 'nullable|digits:10', 'head_name' => 'required|string|max:120', 'address' => 'required|string|max:190', 'email' => 'nullable|email|max:120', 'phone' => 'nullable|string|max:40|regex:/^[0-9+() -]+$/', 'dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240'], [], ['region_id' => 'desa atau kelurahan', 'head_name' => 'nama kepala desa atau lurah', 'address' => 'alamat kantor', 'bps_code' => 'kode BPS', 'phone' => 'nomor telepon']);
        $w = $this->periksa($d, $m);
        $isi = collect($d)->only('bps_code', 'head_name', 'address', 'email', 'phone')->all() + ['region_id' => $w->id, 'kunci_aktif' => $w->id];
        if ($r->hasFile('dokumen')) {
            $m->dokumen && Storage::disk('local')->delete($m->dokumen);
            $isi['dokumen'] = $r->file('dokumen')->store('registrasi', 'local');
        }
        if (! $m->exists) {
            $isi += ['nomor' => 'REG-'.now()->format('ymd').'-'.Str::upper(Str::random(5)), 'status' => 'draft', 'user_id' => $r->user()->id];
        }
        $baru = ! $m->exists;
        $m->fill($isi)->save();
        $baru && $m->logs()->create(['ke' => 'draft', 'user_id' => $r->user()->id]);
        $this->audit->catat($baru ? 'tambah' : 'edit', 'registrasi_desa', $m->id, ['kode' => $w->code]);
        if ($r->input('langsung') === 'ajukan') {
            $this->pindah($m, 'ajukan', null);
        }

        return redirect()->route('registrasi.rinci', $m->id)->with('sukses', $m->status === 'draft' ? 'Draft registrasi tersimpan.' : 'Registrasi diajukan untuk verifikasi.');
    }

    /** Hierarki dihitung ulang di server; pilihan dari peramban tidak dipercaya. */
    private function periksa(array $d, Reg $m): Region
    {
        $salah = fn (string $k, string $p) => throw ValidationException::withMessages([$k => $p]);
        $w = Region::with('parent.parent.parent', 'village')->where('level', 'desa')->find($d['region_id']) ?? $salah('region_id', 'Desa atau kelurahan tidak ditemukan pada master wilayah.');
        if ([$w->parent_id, $w->parent?->parent_id, $w->parent?->parent?->parent_id] != [(int) $d['kecamatan_id'], (int) $d['kabupaten_id'], (int) $d['provinsi_id']]) {
            $salah('region_id', 'Desa tidak berada di bawah kecamatan, kabupaten, dan provinsi yang dipilih.');
        }
        $w->tervalidasi() || $salah('region_id', 'Kode '.$w->code.' tidak ada pada referensi resmi yang diterapkan, atau sudah tidak aktif.');
        $w->dalamKewenangan(auth()->user()) || $salah('region_id', 'Desa ini berada di luar kewenangan Anda.');
        $w->village && $salah('region_id', 'Desa '.$w->name.' ('.$w->code.') sudah terdaftar.');
        Reg::where('kunci_aktif', $w->id)->when($m->exists, fn ($q) => $q->whereKeyNot($m->id))->exists() && $salah('region_id', 'Desa ini sudah memiliki pengajuan registrasi yang masih berlaku.');
        if (! empty($d['bps_code']) && $d['bps_code'] === str_replace('.', '', $w->code) && $w->bps_code !== $d['bps_code']) {
            $salah('bps_code', 'Kode BPS tidak boleh disalin dari kode Kemendagri. Kosongkan bila belum diketahui.');
        }

        return $w;
    }

    public function rinci(int $reg)
    {
        $this->izin('sistem.registrasi.lihat');
        $m = $this->kueri()->with('logs.user', 'village')->findOrFail($reg);
        $aksi = array_filter(self::ALUR[$m->status], fn ($a) => auth()->user()->punyaIzin('sistem.registrasi.'.$a[1]));

        return view('wilayah::registrasi-rinci', compact('m', 'aksi'));
    }

    public function status(Request $r, int $reg)
    {
        $m = $this->kueri()->findOrFail($reg);
        $d = $r->validate(['aksi' => 'required|string|in:ajukan,setujui,perbaiki,tolak,nonaktifkan,aktifkan', 'catatan' => 'nullable|required_if:aksi,perbaiki,tolak,nonaktifkan|string|max:500'], ['catatan.required_if' => 'Tuliskan alasannya pada catatan.']);
        $this->pindah($m, $d['aksi'], $d['catatan'] ?? null);

        return back()->with('sukses', 'Status registrasi menjadi '.Str::lower(Reg::STATUS[$m->status]).'.');
    }

    private function pindah(Reg $m, string $aksi, ?string $catatan): void
    {
        [$ke, $izin] = self::ALUR[$m->status][$aksi] ?? abort(422, 'Tindakan ini tidak berlaku untuk status sekarang.');
        $this->izin('sistem.registrasi.'.$izin);
        DB::transaction(function () use ($m, $ke, $aksi, $catatan) {
            $dari = $m->status;
            $m->status = $ke;
            $m->catatan = $catatan;
            if ($aksi === 'setujui') {
                $w = Region::with('village')->lockForUpdate()->find($m->region_id);
                if ($w->village || ! $w->tervalidasi()) {
                    throw ValidationException::withMessages(['aksi' => $w->village ? 'Desa ini sudah terdaftar.' : 'Kode wilayah tidak lagi berlaku pada referensi.']);
                }
                $m->bps_code && ! $w->bps_code && $w->update(['bps_code' => $m->bps_code]);
                $m->village_id = Village::create(['region_id' => $w->id, 'name' => $w->name, 'slug' => Str::slug($w->name.'-'.$w->code), 'head_name' => $m->head_name, 'address' => $m->address, 'email' => $m->email, 'phone' => $m->phone])->id;
            }
            in_array($aksi, ['nonaktifkan', 'aktifkan'], true) && Village::whereKey($m->village_id)->update(['active' => $aksi === 'aktifkan']);
            $ke === 'ditolak' && $m->kunci_aktif = null;
            $m->save();
            $m->logs()->create(['dari' => $dari, 'ke' => $ke, 'catatan' => $catatan, 'user_id' => auth()->id()]);
        });
        $this->t->forget();
        $this->audit->catat($aksi === 'setujui' ? 'setujui' : 'edit', 'registrasi_desa', $m->id, ['status' => $ke], $m->village_id);
    }

    public function dokumen(int $reg)
    {
        $this->izin('sistem.registrasi.lihat');
        $m = $this->kueri()->findOrFail($reg);
        abort_unless($m->dokumen && Storage::disk('local')->exists($m->dokumen), 404);

        return Storage::disk('local')->response($m->dokumen, null, ['Cache-Control' => 'private, no-store']);
    }
}
