<?php

namespace Modules\Hukum\Http;

use App\Http\Controllers\Controller;
use App\Modules\Field;
use App\Modules\ModuleManager;
use App\Services\ResourceQuery;
use App\Support\Dokumen;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Hukum\Models\Ketentuan;
use Modules\Hukum\Models\NaskahHukum;
use Modules\Hukum\Models\Regulasi;
use Modules\Hukum\Models\TemuanHukum;
use Modules\Hukum\Services\DaftarAwal;
use Modules\Hukum\Services\PeriksaNaskah;
use Modules\Hukum\Services\TanyaRegulasi;
use Modules\Hukum\Services\TeksRegulasi;

class HukumController extends Controller
{
    public function __construct(private ResourceQuery $rq, private ModuleManager $mm, private Tenancy $t) {}

    private function satu(int $id): NaskahHukum { return $this->rq->for($this->mm->resource('hukum.naskah_hukum'))->findOrFail($id); }

    public function tanya(Request $r, TanyaRegulasi $s)
    {
        $this->izin('hukum.regulasi.lihat');
        $d = $r->validate(['q' => 'nullable|string|max:300', 'jenis' => 'nullable|string|max:40', 'dicabut' => 'nullable|boolean']);
        $q = trim($d['q'] ?? '');

        return view('hukum::tanya', ['q' => $q, 'h' => mb_strlen($q) >= 3 ? $s->jawab($q, ! empty($d['dicabut']), $d['jenis'] ?? null) : null, 'bertaks' => Regulasi::where('versi_teks', '>', 0)->count(), 'semua' => Regulasi::count(), 'jenis' => $this->mm->resource('hukum.regulasi')->fields['jenis']->options]);
    }

    public function teks(Request $r, int $id)
    {
        $this->izin('hukum.regulasi.lihat');
        $g = Regulasi::findOrFail($id);
        $v = (int) $r->input('versi', $g->versi_teks);

        return view('hukum::teks', ['g' => $g, 'v' => $v, 'isi' => Ketentuan::where(['regulasi_id' => $id, 'versi' => $v])->orderBy('urutan')->paginate(200)->withQueryString()]);
    }

    public function muat(Request $r, int $id, TeksRegulasi $s)
    {
        $this->izin('hukum.regulasi.edit');
        $r->validate(['teks' => 'nullable|required_without:berkas|string|max:3000000', 'berkas' => 'nullable|file|mimes:txt,docx|max:10240'], ['teks.required_without' => 'Tempel naskah atau unggah berkas.']);
        $h = $s->muat(Regulasi::findOrFail($id), $r->hasFile('berkas') ? self::berkas($r->file('berkas')) : $r->teks);

        return redirect()->route('hukum.teks', $id)->with('sukses', "Versi {$h['versi']} dimuat: {$h['baru']} ketentuan baru, {$h['berubah']} berubah, {$h['hilang']} tidak ada lagi, {$h['sama']} tetap. Cocokkan hasil penguraian dengan naskah resmi.");
    }

    private static function berkas($f): string
    {
        if (strtolower($f->getClientOriginalExtension()) !== 'docx') {
            return mb_scrub((string) file_get_contents($f->getRealPath()), 'UTF-8');
        }
        $z = new \ZipArchive;
        // Ukuran hasil ekstraksi dibatasi supaya berkas ZIP yang sengaja dimampatkan tidak menghabiskan memori.
        if ($z->open($f->getRealPath()) !== true || ! ($st = $z->statName('word/document.xml')) || $st['size'] > 30_000_000) {
            throw ValidationException::withMessages(['berkas' => 'Berkas Word tidak dapat dibaca.']);
        }
        $x = $z->getFromName('word/document.xml');

        return html_entity_decode(strip_tags(preg_replace(['~</w:p>~', '~<w:(br|cr)[^>]*/>~', '~<w:tab/>~'], ["\n", "\n", ' '], $x)), ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    public function daftarAwal()
    {
        $this->izin('hukum.regulasi.tambah');
        $n = DaftarAwal::pasang();

        return back()->with('sukses', $n ? "$n regulasi ditambahkan sebagai daftar rujukan tanpa teks pasal. Muat teksnya dari sumber resmi." : 'Daftar awal sudah ada.');
    }

    public function periksa(int $id, PeriksaNaskah $s)
    {
        $this->izin('hukum.naskah_hukum.edit');
        $n = $this->satu($id);
        $j = $this->t->runAs($n->village_id, fn () => $s->periksa($n));

        return redirect()->route('hukum.naskah', $id)->with('sukses', "$j temuan perlu ditinjau.");
    }

    public function naskah(int $id, ?string $format = null)
    {
        $this->izin('hukum.naskah_hukum.'.($format ? 'laporan' : 'lihat'));
        $n = $this->satu($id);
        $t = $n->daftarTemuanHukum()->with('ketentuan.regulasi')->orderBy('id')->get();
        if ($format) {
            $baris = $t->map(fn ($x) => [$x->bagian, $x->ketentuan ? $x->ketentuan->regulasi->nama_singkat.' Pasal '.$x->ketentuan->pasal.($x->ketentuan->ayat ? " ayat ({$x->ketentuan->ayat})" : '') : '-', Field::optionLabel($x->kategori), $x->uraian, $x->metode, Field::optionLabel($x->keyakinan), Field::optionLabel($x->keputusan).($x->catatan ? ": {$x->catatan}" : ''), $x->ketentuan?->regulasi->sumber_url ?? '-'])->all();

            return Dokumen::kirim($format, 'Matriks pemeriksaan '.$n->judul, ['Status' => Field::optionLabel($n->status), 'Cakupan' => $n->cakupan_pembanding, 'Peninjau' => $n->peninjau], [['kolom' => ['Bagian', 'Pembanding', 'Kategori', 'Uraian', 'Metode', 'Keyakinan', 'Keputusan peninjau', 'Sumber'], 'baris' => $baris]], $n->village, TanyaRegulasi::CATATAN);
        }

        return view('hukum::naskah', ['n' => $n, 't' => $t]);
    }

    public function temuan(Request $r, int $id)
    {
        $this->izin('hukum.naskah_hukum.verifikasi');
        $d = $r->validate(['keputusan' => 'required|in:diterima,ditolak', 'catatan' => 'nullable|required_if:keputusan,ditolak|string|max:2000'], ['catatan.required_if' => 'Tuliskan alasan menolak temuan.']);
        $t = TemuanHukum::findOrFail($id);
        $n = $this->satu($t->naskah_hukum_id);
        if ($n->status === 'selesai_ditinjau') {
            throw ValidationException::withMessages(['keputusan' => 'Peninjauan naskah ini sudah selesai.']);
        }
        $t->update($d + ['diputus_oleh' => $r->user()->id]);

        return redirect(route('hukum.naskah', $t->naskah_hukum_id).'#temuan-'.$id)->with('sukses', 'Keputusan tercatat.');
    }

    public function selesai(Request $r, int $id)
    {
        $this->izin('hukum.naskah_hukum.setujui');
        $d = $r->validate(['catatan_peninjau' => 'required|string|min:10|max:5000']);
        $n = $this->satu($id);
        if ($n->status !== 'diperiksa_sistem' || $n->daftarTemuanHukum()->where('keputusan', 'belum')->exists()) {
            throw ValidationException::withMessages(['catatan_peninjau' => 'Semua temuan harus diputus sebelum peninjauan diselesaikan.']);
        }
        $n->forceFill($d + ['status' => 'selesai_ditinjau', 'peninjau' => $r->user()->name, 'ditinjau_pada' => now()])->save();

        return back()->with('sukses', 'Peninjauan selesai. Hasil ini bukan pengesahan peraturan.');
    }
}
