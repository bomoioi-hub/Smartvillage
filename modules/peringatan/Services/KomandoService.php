<?php

namespace Modules\Peringatan\Services;

use App\Models\Village;
use App\Modules\Field;
use App\Modules\ModuleManager;
use App\Services\ResourceQuery;
use App\Support\Format;
use App\Support\Tenancy;
use Modules\Iot\Http\IotController;

/**
 * Isi Pusat Komando. Setiap objek peta membawa keadaan operasional terakhir dari basis data.
 * Bagian yang datanya tidak ada atau tidak boleh dilihat pengguna tidak ditampilkan.
 */
class KomandoService
{
    private const WARNA = ['baik' => '#2f9e6e', 'awas' => '#d9a300', 'buruk' => '#b42318', 'mati' => '#8a94a0'];

    public function __construct(private ModuleManager $mm, private ResourceQuery $rq, private Tenancy $t) {}

    private function boleh(string $id): bool { return auth()->user()->punyaIzin("$id.lihat") && $this->mm->enabled(strtok($id, '.')); }
    private function q(string $id) { return $this->rq->for($this->mm->resource($id)); }

    public function isi(int $hari): array
    {
        $sejak = now()->subDays($hari);

        return ['diperbarui' => Format::waktu(now()), 'ukuran' => $this->ukuran($sejak), 'insiden' => $this->insiden(), 'tindak' => $this->tindak(), 'objek' => $this->objek(), 'harian' => $this->harian($hari)];
    }

    /** @return array<int,array{0:string,1:string,2:?string}> */
    public function ukuran($sejak): array
    {
        $o = [];
        $tgl = $sejak->toDateString();
        $add = function (string $id, string $l, callable $f, ?string $u = null) use (&$o) {
            $this->boleh($id) && $o[] = [$l, $f(), $u ?? route('resource.index', explode('.', $id))];
        };
        $a = fn ($v, $d = 0) => Format::angka($v, $d);
        $add('peringatan.insiden', 'Insiden belum selesai', fn () => $a($this->q('peringatan.insiden')->where('status', '!=', 'selesai')->where('simulasi', false)->count()));
        $add('administrasi.surat_desa', 'Surat terbit', fn () => $a($this->q('administrasi.surat_desa')->where('status', 'terbit')->where('terbit_pada', '>=', $sejak)->count()), route('administrasi.surat'));
        $add('complaints.pengaduan', 'Aduan masuk', fn () => $a($this->q('complaints.pengaduan')->where('created_at', '>=', $sejak)->count()));
        $add('complaints.pengaduan', 'Aduan selesai', fn () => $a($this->q('complaints.pengaduan')->where('selesai_pada', '>=', $sejak)->count()));
        $add('farming.panen', 'Panen (ton)', fn () => $a($this->q('farming.panen')->where('tanggal', '>=', $tgl)->sum('jumlah_kg') / 1000, 2));
        $add('food-storage.batch_stok', 'Stok lumbung (ton)', fn () => $a($this->q('food-storage.batch_stok')->sum('sisa') / 1000, 2));
        $add('mbg.produksi', 'Porsi MBG', fn () => $a($this->q('mbg.produksi')->where('tanggal', '>=', $tgl)->sum('jumlah_porsi')));
        $add('pos.penjualan', 'Omzet BUMDes', fn () => Format::rupiah($this->q('pos.penjualan')->where('status', '!=', 'dibatalkan')->where('tanggal', '>=', $sejak)->sum('total')));
        $add('iot.perangkat', 'Perangkat daring', fn () => ($p = $this->q('iot.perangkat')->where('aktif', true)->get())->filter(fn ($x) => IotController::daring($x))->count().' dari '.$p->count(), route('iot.pantau'));

        return $o;
    }

    public function insiden(int $n = 20): array
    {
        if (! $this->boleh('peringatan.insiden')) {
            return [];
        }

        return $this->q('peringatan.insiden')->with('village:id,name')->where('status', '!=', 'selesai')->orderByRaw("field(tingkat,'darurat','siaga','waspada','informasi')")->orderByDesc('mulai')->limit($n)->get()->map(fn ($i) => ['judul' => $i->judul, 'tingkat' => $i->tingkat, 'status' => Field::optionLabel($i->status), 'desa' => $i->village?->name, 'mulai' => Format::waktu($i->mulai), 'simulasi' => $i->simulasi, 'url' => route('resource.show', ['peringatan', 'insiden', $i->id])])->all();
    }

    /** Pekerjaan yang menunggu orang, diurutkan dari yang paling mendesak. */
    public function tindak(): array
    {
        $o = [];
        $add = function (string $id, string $l, callable $f, string $u) use (&$o) {
            if ($this->boleh($id) && $n = $f()) {
                $o[] = ['label' => $l, 'jumlah' => $n, 'url' => $u];
            }
        };
        $kini = now()->toDateString();
        $r = fn ($id) => route('resource.index', explode('.', $id));
        $add('peringatan.insiden', 'Insiden belum diterima petugas', fn () => $this->q('peringatan.insiden')->where('status', 'aktif')->count(), $r('peringatan.insiden'));
        $add('complaints.pengaduan', 'Aduan melewati tenggat', fn () => $this->q('complaints.pengaduan')->whereNotIn('status', ['selesai', 'ditolak'])->where('tenggat', '<', $kini)->count(), $r('complaints.pengaduan'));
        $add('administrasi.surat_desa', 'Surat menunggu persetujuan', fn () => $this->q('administrasi.surat_desa')->where('status', 'diverifikasi')->count(), route('administrasi.surat'));
        $add('administrasi.surat_desa', 'Surat menunggu pemeriksaan', fn () => $this->q('administrasi.surat_desa')->where('status', 'diajukan')->count(), route('administrasi.surat'));
        $add('administrasi.disposisi_surat', 'Disposisi melewati tenggat', fn () => $this->q('administrasi.disposisi_surat')->where('status', '!=', 'selesai')->where('tenggat', '<', $kini)->count(), $r('administrasi.disposisi_surat'));
        $add('administrasi.usulan_penduduk', 'Usulan perubahan penduduk', fn () => $this->q('administrasi.usulan_penduduk')->where('status', 'diajukan')->count(), $r('administrasi.usulan_penduduk'));
        $add('infrastructure.proyek', 'Proyek melewati target selesai', fn () => $this->q('infrastructure.proyek')->whereIn('status', ['perencanaan', 'berjalan'])->where('target_selesai', '<', $kini)->count(), $r('infrastructure.proyek'));
        $add('food-storage.batch_stok', 'Batch pangan lewat kedaluwarsa', fn () => $this->q('food-storage.batch_stok')->where('sisa', '>', 0)->where('kedaluwarsa', '<', $kini)->count(), route('lumbung.index'));

        return $o;
    }

    /** Lapisan operasional untuk peta. */
    public function objek(): array
    {
        $f = [];
        $titik = function ($m, string $lap, string $ket, string $w, string $u) use (&$f) {
            $m->lat !== null && $m->lng !== null && $f[] = ['type' => 'Feature', 'geometry' => ['type' => 'Point', 'coordinates' => [(float) $m->lng, (float) $m->lat]], 'properties' => ['nama' => $m->judul(), 'lapisan' => $lap, 'keadaan' => $ket, 'warna' => self::WARNA[$w], 'url' => $u]];
        };
        $url = fn ($m) => route('resource.show', [$m->resource()->module, $m->resource()->key, $m->id]);
        if ($this->boleh('peringatan.insiden')) {
            foreach ($this->q('peringatan.insiden')->where('status', '!=', 'selesai')->whereNotNull('lat')->limit(500)->get() as $m) {
                $titik($m, 'Insiden', Field::optionLabel($m->tingkat).', '.$m->status.($m->simulasi ? ' (simulasi)' : ''), in_array($m->tingkat, ['siaga', 'darurat'], true) ? 'buruk' : 'awas', $url($m));
            }
        }
        if ($this->boleh('iot.data_sensor') && $this->boleh('iot.perangkat')) {
            $p = $this->q('iot.perangkat')->where('aktif', true)->whereNotNull('lat')->limit(500)->get();
            foreach ($p as $m) {
                $d = $m->daftarDataSensor()->where('waktu', '>=', now()->subDay())->orderByDesc('waktu')->limit(12)->get()->unique('parameter');
                $on = IotController::daring($m);
                $titik($m, 'Sensor', ($on ? 'Daring' : 'Luring').($m->simulasi ? ' (simulasi)' : '').$d->map(fn ($x) => ', '.str_replace('_', ' ', $x->parameter).' '.Format::angka($x->nilai))->implode(''), $on ? 'baik' : 'mati', route('iot.pantau', ['perangkat' => $m->id]));
            }
        }
        if ($this->boleh('food-storage.gudang') && $this->boleh('food-storage.batch_stok')) {
            $g = $this->q('food-storage.gudang')->whereNotNull('lat')->limit(500)->get();
            $s = $this->q('food-storage.batch_stok')->whereIn('gudang_id', $g->pluck('id'))->toBase()->selectRaw('gudang_id, sum(sisa) s')->groupBy('gudang_id')->pluck('s', 'gudang_id');
            foreach ($g as $m) {
                $x = $m->kapasitas_kg > 0 ? ($s[$m->id] ?? 0) / $m->kapasitas_kg * 100 : null;
                $titik($m, 'Gudang pangan', $x === null ? 'Kapasitas belum diisi' : 'Terisi '.Format::angka($x, 1).'% ('.Format::angka($s[$m->id] ?? 0, 0).' kg)', $x === null ? 'mati' : ($x < 10 || $x > 100 ? 'buruk' : ($x < 25 ? 'awas' : 'baik')), $url($m));
            }
        }
        if ($this->boleh('infrastructure.proyek')) {
            foreach ($this->q('infrastructure.proyek')->whereNotNull('lat')->whereIn('status', ['berjalan', 'terhenti', 'perencanaan'])->limit(500)->get() as $m) {
                $telat = $m->target_selesai && $m->target_selesai->endOfDay()->isPast();
                $titik($m, 'Proyek', 'Fisik '.Format::angka($m->progres_fisik).'%'.($telat ? ', melewati target' : ''), $telat || $m->status === 'terhenti' ? 'buruk' : 'baik', $url($m));
            }
        }
        if ($this->boleh('complaints.pengaduan')) {
            foreach ($this->q('complaints.pengaduan')->whereNotNull('lat')->whereNotIn('status', ['selesai', 'ditolak'])->limit(500)->get() as $m) {
                $telat = $m->tenggat && $m->tenggat->endOfDay()->isPast();
                $titik($m, 'Aduan', Field::optionLabel($m->status).($telat ? ', melewati tenggat' : ''), $telat ? 'buruk' : 'awas', $url($m));
            }
        }

        return ['type' => 'FeatureCollection', 'features' => $f];
    }

    private function harian(int $hari): array
    {
        $n = min($hari, 90);
        $awal = now()->subDays($n - 1)->startOfDay();
        $seri = [];
        foreach ([['complaints.pengaduan', 'Aduan', 'created_at'], ['administrasi.surat_desa', 'Permohonan surat', 'created_at'], ['peringatan.insiden', 'Insiden', 'mulai']] as [$id, $l, $k]) {
            if ($this->boleh($id)) {
                $r = $this->q($id)->where($k, '>=', $awal)->toBase()->selectRaw("date($k) t, count(*) n")->groupBy('t')->pluck('n', 't');
                $seri[] = ['nama' => $l, 'nilai' => array_map(fn ($i) => (int) ($r[$awal->copy()->addDays($i)->toDateString()] ?? 0), range(0, $n - 1))];
            }
        }

        return ['judul' => 'Kegiatan harian', 'tipe' => 'line', 'label' => array_map(fn ($i) => $awal->copy()->addDays($i)->format('d/m'), range(0, $n - 1)), 'seri' => $seri, 'satuan' => ''];
    }

    public function judul(): string { return ($v = $this->t->active()) ? 'Desa '.$v->name : Village::whereIn('id', $this->t->ids())->count().' desa'; }
}
