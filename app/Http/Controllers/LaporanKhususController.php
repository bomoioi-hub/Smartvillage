<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\OpensidSinkron;
use App\Models\Village;
use App\Modules\Field;
use App\Support\Dokumen;
use App\Support\Format;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Modules\Indeks\Models\VillageIndexAssessments as Indeks;
use Modules\Indeks\Models\VillageIndexScores;
use Modules\Integrasi\Models\ApiSyncLogs;
use Modules\Kualitas\Models\NilaiMutu;
use Modules\Kualitas\Models\TemuanMutu;
use Modules\Kualitas\Services\MutuService;
use Modules\Kependudukan\Models\Keluarga;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Perencanaan\Models\VillageRecommendations;
use Modules\Perencanaan\Models\VillageScenarioDetails;
use Modules\Perencanaan\Models\VillageScenarios;
use Modules\Sdgs\Models\SdgsAssessments;
use Modules\Sdgs\Models\SdgsScores;

/** Laporan gabungan yang tidak dapat dihasilkan mesin laporan umum. Seluruh kueri tetap dibatasi kewenangan pengguna. */
class LaporanKhususController extends Controller
{
    /** jenis => [judul, izin, perlu satu desa] */
    public const JENIS = [
        'profil-desa' => ['Profil desa', 'sistem.wilayah.lihat', true], 'kualitas-data' => ['Kualitas data', 'kualitas.nilai_mutu.laporan', false], 'kelengkapan' => ['Kelengkapan data', 'kualitas.temuan_mutu.laporan', false],
        'sdgs' => ['SDGs Desa', 'sdgs.sdgs_assessments.laporan', false], 'idm' => ['IDM (historis)', 'indeks.village_index_assessments.laporan', false], 'indeks-desa' => ['Indeks Desa', 'indeks.village_index_assessments.laporan', false],
        'perbandingan-desa' => ['Perbandingan desa', 'indeks.village_index_assessments.laporan', false], 'perbandingan-tahun' => ['Perbandingan tahun', 'indeks.village_index_assessments.laporan', false],
        'rekomendasi' => ['Rekomendasi AI Village Advisor', 'perencanaan.village_recommendations.laporan', false], 'simulasi' => ['Simulasi pembangunan', 'perencanaan.village_scenarios.laporan', false],
        'sinkron-api' => ['Sinkronisasi API', 'integrasi.api_sync_logs.laporan', false], 'sinkron-opensid' => ['Sinkronisasi OpenSID', 'sistem.opensid.lihat', false], 'audit' => ['Audit', 'sistem.audit.lihat', false],
    ];
    private const MAKS = 2000;

    public function __construct(private Tenancy $t) {}

    public static function daftar(): array { return array_filter(self::JENIS, fn ($j) => auth()->user()->punyaIzin($j[1])); }

    public function __invoke(Request $r, string $jenis)
    {
        [$judul, $izin, $satu] = self::JENIS[$jenis] ?? abort(404);
        $this->izin($izin);
        $d = $r->validate(['format' => 'required|in:'.implode(',', Dokumen::FORMAT), 'tahun' => 'nullable|integer|between:2016,2100']);
        $desa = $this->t->active();
        if ($satu && ! $desa) {
            return back()->with('peringatan', 'Pilih satu desa pada bilah atas untuk laporan ini.');
        }
        [$meta, $bagian, $catatan] = array_pad($this->{lcfirst(str_replace('-', '', ucwords($jenis, '-')))}(isset($d['tahun']) ? (int) $d['tahun'] : null, $desa), 3, null);
        foreach ($bagian as &$b) {
            if (! $desa && isset($b['desa'])) {
                array_unshift($b['kolom'], 'Desa');
                $n = Village::whereIn('id', $this->t->ids())->pluck('name', 'id');
                foreach ($b['baris'] as $i => &$x) {
                    array_unshift($x, $n[$b['desa'][$i]] ?? '-');
                }
                unset($x);
            }
        }
        unset($b);

        return Dokumen::kirim($d['format'], 'Laporan '.$judul, ['Tahun' => isset($d['tahun']) ? (string) $d['tahun'] : 'Seluruh tahun'] + $meta, $bagian, $desa, $catatan);
    }

    private function l(?string $s): ?string { return $s ? Field::optionLabel($s) : null; }
    private function f(mixed $v): ?float { return $v === null ? null : (float) $v; }

    private function profilDesa(?int $th, Village $v): array
    {
        $u = auth()->user();
        $b = [['judul' => 'Identitas', 'kolom' => ['Keterangan', 'Isi'], 'baris' => collect(['Nama desa' => $v->name, 'Kode Kemendagri' => $v->region->code, 'Kode BPS' => $v->region->bps_code, 'Kepala desa' => $v->head_name, 'Alamat' => $v->address, 'Telepon' => $v->phone, 'Email' => $v->email, 'Situs' => $v->website, 'Koordinat' => $v->lat ? "$v->lat, $v->lng" : null, 'Visi' => $v->vision, 'Misi' => $v->mission])->map(fn ($x, $k) => [$k, $x ?: 'Belum diisi'])->values()->all()]];
        if ($u->punyaIzin('kependudukan.penduduk.laporan')) {
            $p = Penduduk::whereNotIn('status_penduduk', ['pindah', 'meninggal'])->toBase()->selectRaw("count(*) n, sum(jenis_kelamin = 'L') l, sum(jenis_kelamin = 'P') p")->first();
            $b[] = ['judul' => 'Kependudukan pada aplikasi', 'kolom' => ['Keterangan', 'Jumlah'], 'baris' => [['Penduduk', (int) $p->n], ['Laki-laki', (int) $p->l], ['Perempuan', (int) $p->p], ['Keluarga aktif', Keluarga::where('status', 'aktif')->count()]]];
        }
        if ($u->punyaIzin('indeks.village_index_assessments.lihat')) {
            $b[] = ['judul' => 'Indeks', 'kolom' => ['Tahun', 'Metodologi', 'Jenis', 'Nilai', 'Status', 'Verifikasi'], 'baris' => Indeks::with('version')->whereNotNull('nilai')->where('jenis', '<>', 'simulasi')->orderByDesc('tahun')->get()->map(fn ($a) => [(string) $a->tahun, $a->version->nama, $this->l($a->jenis), $this->f($a->nilai), $this->l($a->status_desa), $this->l($a->status)])->all()];
        }

        return [['Sumber data' => 'Identitas desa dan modul terkait pada aplikasi'], $b];
    }

    private function kualitasData(?int $th): array
    {
        $q = NilaiMutu::where('cakupan', 'desa')->when($th, fn ($q) => $q->where('periode', 'like', "$th-%"))->orderByDesc('periode')->orderBy('village_id')->limit(self::MAKS)->get();

        return [['Sumber data' => 'Community Data Quality', 'Metodologi' => 'Rata-rata tertimbang enam dimensi: '.collect(MutuService::bobot())->map(fn ($b, $k) => MutuService::LABEL[$k]." $b%")->implode(', ')],
            [['kolom' => ['Periode', ...array_values(MutuService::LABEL), 'Skor', 'Kelas', 'Data'], 'desa' => $q->pluck('village_id')->all(), 'baris' => $q->map(fn ($m) => [$m->periode, ...array_map(fn ($k) => $this->f($m->$k), array_keys(MutuService::LABEL)), $this->f($m->skor), $this->l($m->kelas), (int) $m->jumlah_data])->all()]]];
    }

    private function kelengkapan(): array
    {
        $q = TemuanMutu::where('dimensi', 'completeness')->toBase()->selectRaw('village_id, pesan, count(*) n')->groupBy('village_id', 'pesan')->orderBy('village_id')->orderByDesc('n')->limit(self::MAKS)->get();

        return [['Sumber data' => 'Temuan validasi terakhir', 'Metodologi' => 'Pemeriksaan isian wajib dan isian yang disarankan'], [['kolom' => ['Temuan', 'Jumlah penduduk'], 'desa' => $q->pluck('village_id')->all(), 'baris' => $q->map(fn ($x) => [$x->pesan, (int) $x->n])->all()]], 'Laporan ini berisi rekap tanpa nama dan NIK.'];
    }

    private function sdgs(?int $th): array
    {
        $a = SdgsAssessments::with('versi', 'village:id,name')->where('jenis', '<>', 'simulasi')->when($th, fn ($q) => $q->where('tahun', $th))->orderByDesc('tahun')->limit(200)->get();
        $b = [['judul' => 'Skor desa', 'kolom' => ['Tahun', 'Instrumen', 'Jenis', 'Skor', 'Terisi (%)', 'Verifikasi', 'Sumber'], 'desa' => $a->pluck('village_id')->all(), 'baris' => $a->map(fn ($x) => [(string) $x->tahun, $x->versi->nama, $this->l($x->jenis), $this->f($x->skor), $this->f($x->cakupan), $this->l($x->status), $x->sumber])->all()]];
        foreach ($a->where('jenis', 'internal')->take(5) as $x) {
            $b[] = ['judul' => "Rincian tujuan, {$x->village->name} $x->tahun", 'kolom' => ['Nomor', 'Tujuan', 'Skor', 'Indikator terisi', 'Jumlah indikator'], 'baris' => SdgsScores::with('goal')->where('assessment_id', $x->id)->get()->sortBy('goal.nomor')->map(fn ($s) => [(string) $s->goal->nomor, $s->goal->nama, $this->f($s->skor), (int) $s->terisi, (int) $s->total])->values()->all()];
        }

        return [['Sumber data' => 'Penilaian SDGs Desa pada aplikasi', 'Metodologi' => $a->pluck('versi.regulasi')->unique()->implode('; '), 'Status verifikasi' => 'Tercantum pada setiap baris'], $b, 'Skor internal dihitung aplikasi dan bukan skor resmi pemerintah.'];
    }

    private function idm(?int $th): array { return $this->indeks('IDM', $th); }
    private function indeksDesa(?int $th): array { return $this->indeks('INDEKS_DESA', $th); }

    private function indeks(string $tipe, ?int $th): array
    {
        $a = Indeks::with('version', 'village:id,name')->whereHas('version.type', fn ($q) => $q->where('kode', $tipe))->where('jenis', '<>', 'simulasi')->when($th, fn ($q) => $q->where('tahun', $th))->orderByDesc('tahun')->orderBy('village_id')->limit(self::MAKS)->get();
        $b = [['judul' => 'Nilai dan status', 'kolom' => ['Tahun', 'Metodologi', 'Jenis', 'Nilai', 'Status desa', 'Verifikasi', 'Sumber'], 'desa' => $a->pluck('village_id')->all(), 'baris' => $a->map(fn ($x) => [(string) $x->tahun, $x->version->nama, $this->l($x->jenis), $this->f($x->nilai), $this->l($x->status_desa), $this->l($x->status), $x->sumber])->all()]];
        foreach ($a->where('jenis', 'internal')->whereNotNull('nilai')->take(5) as $x) {
            $b[] = ['judul' => "Rincian dimensi, {$x->village->name} $x->tahun", 'kolom' => ['Dimensi', 'Skor', 'Skor maksimum', 'Persentase'], 'baris' => VillageIndexScores::with('dimension')->where('assessment_id', $x->id)->whereNull('indicator_id')->get()->sortBy('dimension.urutan')->map(fn ($s) => [$s->dimension->nama, $this->f($s->skor), $this->f($s->dimension->skor_maks), $s->dimension->skor_maks > 0 ? round($s->skor / $s->dimension->skor_maks * 100, 2) : null])->values()->all()];
        }

        return [['Sumber data' => 'Riwayat penilaian pada aplikasi', 'Metodologi' => $a->pluck('version.regulasi')->unique()->implode('; '), 'Status verifikasi' => 'Tercantum pada setiap baris'], $b, 'Nilai internal dihitung aplikasi dan bukan penetapan pemerintah.'];
    }

    private function perbandinganDesa(?int $th): array
    {
        $th ??= (int) Indeks::where('status', 'terverifikasi')->max('tahun');
        $v = Village::with('region')->whereIn('id', $this->t->accessible())->orderBy('name')->get();
        $ids = $v->pluck('id')->all();
        [$ix, $sd, $mu] = $this->t->runAs($ids, fn () => [Indeks::with('version')->where(['tahun' => $th, 'status' => 'terverifikasi'])->whereIn('jenis', ['resmi', 'internal'])->get(), SdgsAssessments::where(['tahun' => $th, 'status' => 'terverifikasi'])->whereIn('jenis', ['resmi', 'internal'])->get(), NilaiMutu::where('cakupan', 'desa')->where('periode', 'like', "$th-%")->orderBy('periode')->get()->keyBy('village_id')]);
        $n = fn ($c, $id, $j, $k) => $this->f($c->first(fn ($x) => $x->village_id === $id && $x->jenis === $j)?->$k);
        $ix = $ix->filter(fn ($x) => $x->version->kode !== 'IDM-2016');

        return [['Tahun' => (string) $th, 'Sumber data' => 'Penilaian terverifikasi pada aplikasi', 'Metodologi' => 'Indeks Desa, SDGs Desa, dan Community Data Quality tahun yang sama', 'Status verifikasi' => 'Hanya nilai terverifikasi'], [['kolom' => ['Kode', 'Desa', 'Indeks Desa resmi', 'Indeks Desa internal', 'SDGs resmi', 'SDGs internal', 'Kualitas data'], 'baris' => $v->map(fn ($d) => [$d->region->code, $d->name, $n($ix, $d->id, 'resmi', 'nilai'), $n($ix, $d->id, 'internal', 'nilai'), $n($sd, $d->id, 'resmi', 'skor'), $n($sd, $d->id, 'internal', 'skor'), $this->f($mu[$d->id]->skor ?? null)])->all()]]];
    }

    private function perbandinganTahun(): array
    {
        $a = Indeks::with('version')->where('jenis', '<>', 'simulasi')->whereNotNull('nilai')->orderBy('village_id')->orderBy('version_id')->orderBy('jenis')->orderBy('tahun')->limit(self::MAKS)->get();
        $lalu = null;
        $baris = $a->map(function ($x) use (&$lalu) {
            // Selisih hanya antara tahun dengan desa, metodologi, dan jenis yang sama.
            $sama = $lalu && [$lalu->village_id, $lalu->version_id, $lalu->jenis] === [$x->village_id, $x->version_id, $x->jenis];
            $b = [$x->version->nama, $this->l($x->jenis), (string) $x->tahun, $this->f($x->nilai), $this->l($x->status_desa), $sama ? round($x->nilai - $lalu->nilai, 4) : null, $sama ? $lalu->status_desa === $x->status_desa ? 'Tetap' : 'Dari '.$this->l($lalu->status_desa) : null];
            $lalu = $x;

            return $b;
        })->all();

        return [['Sumber data' => 'Riwayat penilaian pada aplikasi', 'Metodologi' => 'Setiap metodologi dibandingkan terpisah karena skalanya berbeda'], [['kolom' => ['Metodologi', 'Jenis', 'Tahun', 'Nilai', 'Status desa', 'Perubahan', 'Perubahan status'], 'desa' => $a->pluck('village_id')->all(), 'baris' => $baris]]];
    }

    private function rekomendasi(?int $th): array
    {
        $a = VillageRecommendations::when($th, fn ($q) => $q->where('tahun', $th))->orderBy('village_id')->orderByRaw("field(prioritas, 'tinggi', 'sedang', 'rendah')")->limit(300)->get();

        return [['Sumber data' => 'AI Village Advisor', 'Metodologi' => $a->first()?->metode], [['kolom' => ['Prioritas', 'Masalah', 'Saat ini', 'Target', 'Contoh kegiatan', 'Keyakinan', 'Keputusan', 'Tanggapan'], 'desa' => $a->pluck('village_id')->all(), 'baris' => $a->map(fn ($x) => [$this->l($x->prioritas), $x->masalah, $x->nilai_kini, $x->target, $x->program, $this->l($x->keyakinan), $this->l($x->status), $x->tanggapan])->all()]], 'Rekomendasi adalah bahan musyawarah dan tidak menggantikan keputusan pemerintah desa.'];
    }

    private function simulasi(): array
    {
        $a = VillageScenarios::orderByDesc('id')->limit(50)->get();
        $b = [['judul' => 'Skenario', 'kolom' => ['Nama', 'Metodologi', 'Periode', 'Nilai awal', 'Nilai akhir', 'Status akhir', 'Anggaran indikatif'], 'desa' => $a->pluck('village_id')->all(), 'baris' => $a->map(fn ($s) => [$s->nama, $this->l($s->metode), $s->tahun_dasar.' sampai '.($s->tahun_dasar + $s->jangka_tahun), $this->f($s->nilai_awal), $this->f($s->nilai_akhir), $this->l($s->status_akhir), Format::rupiah($s->anggaran)])->all()]];
        foreach ($a->take(5) as $s) {
            $b[] = ['judul' => "Perubahan pada $s->nama", 'kolom' => ['Indikator', 'Awal', 'Target', 'Dampak', 'Program', 'Anggaran'], 'baris' => VillageScenarioDetails::where('scenario_id', $s->id)->orderByDesc('dampak')->get()->map(fn ($x) => [$x->nama, $this->f($x->nilai_awal), $this->f($x->nilai_target), $this->f($x->dampak), $x->program, Format::rupiah($x->anggaran)])->all()];
        }

        return [['Sumber data' => 'Simulasi pembangunan', 'Metodologi' => 'Perhitungan ulang skor dengan nilai sasaran'], $b, 'Hasil simulasi bukan perkiraan resmi dan bukan jaminan perubahan status.'];
    }

    private function sinkronApi(?int $th): array
    {
        $a = ApiSyncLogs::with('job', 'provider')->when($th, fn ($q) => $q->whereYear('mulai', $th))->latest('id')->limit(500)->get();

        return [['Sumber data' => 'Riwayat API Integration Hub'], [['kolom' => ['Mulai', 'Penyedia', 'Pekerjaan', 'Status', 'Baru', 'Berubah', 'Konflik', 'Tidak valid', 'Pesan'], 'baris' => $a->map(fn ($l) => [Format::waktu($l->mulai), $l->provider?->nama, $l->job?->nama ?? 'Uji koneksi', $this->l($l->status), (int) $l->baru, (int) $l->berubah, (int) $l->konflik, (int) $l->tidak_valid, $l->pesan])->all()]]];
    }

    private function sinkronOpensid(?int $th): array
    {
        $a = OpensidSinkron::whereIn('village_id', $this->t->ids())->when($th, fn ($q) => $q->whereYear('mulai', $th))->latest('id')->limit(500)->get();

        return [['Sumber data' => 'Riwayat sinkronisasi OpenSID', 'Metodologi' => 'Satu arah, OpenSID hanya dibaca'], [['kolom' => ['Mulai', 'Selesai', 'Pemicu', 'Status', 'Pesan'], 'desa' => $a->pluck('village_id')->all(), 'baris' => $a->map(fn ($l) => [Format::waktu($l->mulai), $l->selesai ? Format::waktu($l->selesai) : null, $this->l($l->pemicu), $this->l($l->status), $l->pesan])->all()]]];
    }

    private function audit(?int $th): array
    {
        $u = auth()->user();
        $a = AuditLog::with('user')->when(! $u->isSuperadmin() || $this->t->activeId(), fn ($q) => $q->whereIn('village_id', $this->t->ids()))->when($th, fn ($q) => $q->whereYear('created_at', $th))->latest('id')->limit(1000)->get();

        return [['Sumber data' => 'Audit log'], [['kolom' => ['Waktu', 'Pengguna', 'Aksi', 'Objek', 'ID', 'Alamat IP'], 'baris' => $a->map(fn ($l) => [Format::waktu($l->created_at), $l->user?->name ?? 'Sistem', $this->l($l->aksi), $l->objek, $l->objek_id, $l->ip])->all()]], 'Paling banyak 1.000 catatan terbaru. Isi perubahan tidak dicantumkan.'];
    }
}
