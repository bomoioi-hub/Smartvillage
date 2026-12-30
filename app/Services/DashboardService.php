<?php

namespace App\Services;

use App\Models\Region;
use App\Models\Village;
use App\Modules\ModuleManager;
use App\Support\Format;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;

/** Semua angka dihitung dari basis data dalam cakupan desa pengguna. Tidak ada nilai contoh. */
class DashboardService
{
    public function __construct(private Tenancy $t, private ModuleManager $mm, private ResourceQuery $rq) {}

    private function q(string $id) { return $this->rq->for($this->mm->resource($id))->toBase()->cloneWithout(['columns']); }
    private function boleh(string $id): bool { return auth()->user()->punyaIzin("$id.lihat") && $this->mm->enabled(strtok($id, '.')); }

    public function kartu(): array
    {
        $out = [];
        $desa = Village::whereIn('id', $this->t->ids())->with('region')->get();
        if ($desa->count() > 1) {
            $path = $desa->flatMap(fn ($d) => array_filter(explode('/', $d->region->path)))->unique();
            $n = Region::whereIn('id', $path)->selectRaw('level, count(*) n')->groupBy('level')->pluck('n', 'level');
            $out['Wilayah'] = [['Provinsi', $n['provinsi'] ?? 0, 'globe-asia-australia'], ['Kabupaten', $n['kabupaten'] ?? 0, 'map'], ['Kecamatan', $n['kecamatan'] ?? 0, 'signpost-2'], ['Desa', $n['desa'] ?? 0, 'houses']];
        }
        $add = function (string $grup, string $id, string $label, string $ikon, callable $f, ?string $url = null) use (&$out) {
            if ($this->boleh($id)) {
                $out[$grup][] = [$label, $f(), $ikon, $url ?? route('resource.index', explode('.', $id))];
            }
        };
        $jml = fn ($id) => fn () => Format::angka($this->q($id)->count(), 0);
        $sp = fn ($k) => fn () => Format::angka($this->q('governance.statistik_penduduk')->where(['kelompok' => 'ringkasan', 'kunci' => $k])->sum('jumlah'), 0);
        $add('Kependudukan', 'governance.statistik_penduduk', 'Penduduk (statistik agregat)', 'people', $sp('penduduk'));
        $add('Kependudukan', 'governance.statistik_penduduk', 'Keluarga (statistik agregat)', 'house', $sp('keluarga'));
        $add('Kependudukan', 'governance.permohonan_surat', 'Permohonan surat aktif', 'envelope-paper', fn () => Format::angka($this->q('governance.permohonan_surat')->whereNotIn('status', ['sudah_diambil', 'dibatalkan'])->count(), 0));
        $add('Pertanian dan pangan', 'farming.petani', 'Petani', 'person', $jml('farming.petani'));
        $add('Pertanian dan pangan', 'farming.kelompok_tani', 'Kelompok tani', 'people', $jml('farming.kelompok_tani'));
        $add('Pertanian dan pangan', 'farming.lahan', 'Lahan (ha)', 'map', fn () => Format::angka($this->q('farming.lahan')->sum('luas_ha')));
        $add('Pertanian dan pangan', 'farming.panen', 'Produksi tahun ini (ton)', 'basket2', fn () => Format::angka($this->q('farming.panen')->where('tanggal', '>=', now()->startOfYear()->toDateString())->sum('jumlah_kg') / 1000));
        $add('Pertanian dan pangan', 'food-storage.batch_stok', 'Stok lumbung (ton)', 'building', fn () => Format::angka($this->q('food-storage.batch_stok')->sum('sisa') / 1000));
        $add('Ekonomi desa', 'bumdes.bumdes', 'BUMDes', 'bank2', $jml('bumdes.bumdes'));
        $add('Ekonomi desa', 'bumdes.unit_usaha', 'Unit usaha', 'diagram-3', $jml('bumdes.unit_usaha'));
        $add('Ekonomi desa', 'pos.penjualan', 'Transaksi POS bulan ini', 'receipt', fn () => Format::angka($this->q('pos.penjualan')->where('status', '!=', 'dibatalkan')->where('tanggal', '>=', now()->startOfMonth())->count(), 0));
        $add('Ekonomi desa', 'pos.penjualan', 'Omzet POS bulan ini', 'cash-coin', fn () => Format::rupiah($this->q('pos.penjualan')->where('status', '!=', 'dibatalkan')->where('tanggal', '>=', now()->startOfMonth())->sum('total')));
        $add('Ekonomi desa', 'umkm.umkm', 'UMKM', 'shop', $jml('umkm.umkm'));
        $add('Kesehatan dan gizi', 'posyandu.posyandu', 'Posyandu', 'house-heart', $jml('posyandu.posyandu'));
        $add('Kesehatan dan gizi', 'posyandu.balita', 'Balita terdata', 'emoji-smile', $jml('posyandu.balita'));
        $add('Kesehatan dan gizi', 'mbg.dapur', 'Dapur MBG', 'shop-window', $jml('mbg.dapur'));
        $add('Kesehatan dan gizi', 'education.sekolah', 'Sekolah', 'building', $jml('education.sekolah'));
        $add('Kesehatan dan gizi', 'education.sekolah', 'Penerima manfaat MBG', 'person-check', fn () => Format::angka($this->q('education.sekolah')->sum('penerima_mbg'), 0));
        $add('Pembangunan dan layanan', 'infrastructure.proyek', 'Proyek pembangunan', 'cone-striped', $jml('infrastructure.proyek'));
        $add('Pembangunan dan layanan', 'complaints.pengaduan', 'Pengaduan', 'chat-left-dots', $jml('complaints.pengaduan'));
        $add('Pembangunan dan layanan', 'complaints.pengaduan', 'Pengaduan belum selesai', 'hourglass-split', fn () => Format::angka($this->q('complaints.pengaduan')->whereNotIn('status', ['selesai', 'ditolak'])->count(), 0));
        $add('Pembangunan dan layanan', 'iot.perangkat', 'Perangkat IoT daring', 'cpu', fn () => $this->q('iot.perangkat')->where('terakhir_terlihat', '>=', now()->subMinutes(15))->count().' / '.$this->q('iot.perangkat')->count());

        return $out;
    }

    private function bulanan(string $id, string $kol, string $agg, int $n = 12): array
    {
        $awal = now()->startOfMonth()->subMonths($n - 1);
        $r = $this->q($id)->where($kol, '>=', $awal->toDateString())->when($id === 'pos.penjualan', fn ($q) => $q->where('status', '!=', 'dibatalkan'))->selectRaw("date_format($kol, '%Y-%m') b, $agg v")->groupBy('b')->pluck('v', 'b');
        $lab = $val = [];
        for ($i = 0; $i < $n; $i++) {
            $b = $awal->copy()->addMonths($i);
            $lab[] = $b->locale('id')->translatedFormat('M y');
            $val[] = round((float) ($r[$b->format('Y-m')] ?? 0), 2);
        }

        return [$lab, $val];
    }

    private function kelompok(string $id, string $kol): array
    {
        $r = $this->q($id)->selectRaw("$kol k, count(*) n")->groupBy('k')->orderByDesc('n')->pluck('n', 'k');

        return [$r->keys()->map(fn ($k) => \App\Modules\Field::optionLabel($k))->all(), $r->values()->all()];
    }

    public function grafik(): array
    {
        $g = [];
        $add = function (string $id, string $judul, string $tipe, callable $f, string $sat = '') use (&$g) {
            if ($this->boleh($id)) {
                [$l, $v] = $f();
                $g[] = ['judul' => $judul, 'tipe' => $tipe, 'label' => $l, 'nilai' => $v, 'satuan' => $sat, 'kosong' => array_sum($v) == 0] + ($tipe === 'bar' && count($v) === 12 ? ['sorot' => 11] : []);
            }
        };
        $add('farming.panen', 'Produksi panen per bulan (kg)', 'bar', fn () => $this->bulanan('farming.panen', 'tanggal', 'sum(jumlah_kg)'), 'kg');
        $add('pos.penjualan', 'Omzet POS per bulan', 'area', fn () => $this->bulanan('pos.penjualan', 'tanggal', 'sum(total)'), 'Rp');
        $add('mbg.produksi', 'Porsi MBG per bulan', 'line', fn () => $this->bulanan('mbg.produksi', 'tanggal', 'sum(jumlah_porsi)'), 'porsi');
        $add('governance.layanan_surat', 'Layanan surat per bulan', 'bar', fn () => $this->bulanan('governance.layanan_surat', 'tanggal', 'count(*)'), 'surat');
        $add('food-storage.batch_stok', 'Komposisi stok lumbung (kg)', 'doughnut', function () {
            $r = $this->q('food-storage.batch_stok')->join('komoditas', 'komoditas.id', 'batch_stok.komoditas_id')->where('sisa', '>', 0)->selectRaw('komoditas.nama k, sum(sisa) n')->groupBy('k')->orderByDesc('n')->limit(6)->pluck('n', 'k');

            return [$r->keys()->all(), $r->values()->map(fn ($v) => (float) $v)->all()];
        }, 'kg');
        $add('complaints.pengaduan', 'Status pengaduan', 'doughnut', fn () => $this->kelompok('complaints.pengaduan', 'status'), 'aduan');
        $add('infrastructure.proyek', 'Status proyek pembangunan', 'doughnut', fn () => $this->kelompok('infrastructure.proyek', 'status'), 'proyek');
        $add('umkm.umkm', 'UMKM menurut kategori', 'doughnut', fn () => $this->kelompok('umkm.umkm', 'kategori'), 'usaha');

        return $g;
    }

    /** Perbandingan antardesa untuk tampilan konsolidasi. */
    public function banding(): array
    {
        if ($this->t->activeId() || count($this->t->ids()) < 2) {
            return [];
        }
        $desa = Village::whereIn('id', $this->t->ids())->with('region.parent')->orderBy('name')->get();
        $kol = [];
        foreach ([['governance.statistik_penduduk', 'Penduduk', 'sum(case when kelompok="ringkasan" and kunci="penduduk" then jumlah else 0 end)'], ['farming.panen', 'Panen (kg)', 'sum(jumlah_kg)'], ['food-storage.batch_stok', 'Stok (kg)', 'sum(sisa)'], ['pos.penjualan', 'Omzet POS', 'sum(case when status<>"dibatalkan" then total else 0 end)'], ['umkm.umkm', 'UMKM', 'count(*)'], ['infrastructure.proyek', 'Progres fisik (%)', 'avg(progres_fisik)'], ['complaints.pengaduan', 'Aduan aktif', 'sum(case when status not in ("selesai","ditolak") then 1 else 0 end)']] as [$id, $l, $agg]) {
            if ($this->boleh($id)) {
                $kol[$l] = $this->q($id)->selectRaw("village_id, $agg v")->groupBy('village_id')->pluck('v', 'village_id');
            }
        }

        return ['desa' => $desa, 'kolom' => $kol];
    }

    public function titik(): array
    {
        return Village::whereIn('id', $this->t->ids())->whereNotNull('lat')->get(['id', 'name', 'lat', 'lng'])->map(function ($v) {
            $n = $this->boleh('complaints.pengaduan') ? DB::connection('operations')->table('pengaduan')->where('village_id', $v->id)->whereNull('deleted_at')->whereNotIn('status', ['selesai', 'ditolak'])->count() : 0;

            return ['nama' => $v->name, 'lat' => $v->lat, 'lng' => $v->lng, 'bobot' => $n];
        })->all();
    }
}
