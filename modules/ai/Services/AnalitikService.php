<?php

namespace Modules\Ai\Services;

use App\Models\Village;
use App\Support\Format;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Modules\Ai\Models\HasilAi;
use Modules\Bumdes\Models\Produk;
use Modules\Complaints\Models\Pengaduan;
use Modules\Farming\Models\Panen;
use Modules\Farming\Models\Saprodi;
use Modules\Farming\Models\Tanam;
use Modules\FoodSecurity\Models\KebutuhanPangan;
use Modules\FoodStorage\Models\BatchStok;
use Modules\FoodStorage\Models\MutasiStok;
use Modules\Infrastructure\Models\Proyek;
use Modules\Mbg\Models\Produksi;
use Modules\Pos\Models\Penjualan;
use Modules\Pos\Models\PenjualanItem;
use Modules\Referensi\Models\Komoditas;
use Modules\Umkm\Models\PenjualanUmkm;

/** Menyiapkan data dari MySQL, memanggil layanan AI lokal, dan menyimpan hasil beserta sumber dan galatnya. */
class AnalitikService
{
    /** kunci => [judul, izin data, horizon, sumber, penjelasan singkat] */
    public const JENIS = [
        'panen' => ['Prediksi hasil panen bulanan', 'farming.panen', 6, 'Realisasi Panen (Smart Farming)'],
        'stok' => ['Prediksi pengeluaran stok lumbung mingguan', 'food-storage.mutasi_stok', 8, 'Kartu Stok (Lumbung Pangan)'],
        'mbg' => ['Prediksi kebutuhan porsi MBG harian', 'mbg.produksi', 14, 'Produksi (Smart MBG)'],
        'penjualan' => ['Prediksi omzet BUMDes harian', 'pos.penjualan', 14, 'Transaksi Penjualan (Smart POS)'],
        'umkm' => ['Prediksi permintaan UMKM bulanan', 'umkm.penjualan_umkm', 3, 'Penjualan dan Pesanan (Smart UMKM)'],
        'produktivitas' => ['Faktor yang berkaitan dengan hasil panen', 'farming.panen', 0, 'Musim Tanam, Sarana Produksi, dan Realisasi Panen'],
        'anomali_stok' => ['Deteksi anomali persediaan', 'food-storage.mutasi_stok', 0, 'Kartu Stok (Lumbung Pangan)'],
        'anomali_pos' => ['Deteksi anomali transaksi kasir', 'pos.penjualan', 0, 'Transaksi Penjualan (Smart POS)'],
        'klaster_petani' => ['Pengelompokan petani menurut produktivitas', 'farming.panen', 0, 'Petani, Lahan, dan Realisasi Panen'],
        'keranjang' => ['Pola pembelian bersama', 'pos.penjualan', 0, 'Rincian Penjualan (Smart POS)'],
        'kategori_aduan' => ['Saran kategori pengaduan', 'complaints.pengaduan', 0, 'Pengaduan yang sudah diperiksa petugas (Smart Complaint)'],
    ];

    /** Fitur dan batas pemakaian untuk kartu model. */
    public const KARTU = [
        'deret' => ['fitur' => 'Urutan waktu, pola musiman, dan nilai periode sebelumnya', 'evaluasi' => 'Uji mundur berurutan waktu, lima metode dibandingkan dengan metode naif', 'batas' => 'Tidak mengenal peristiwa di luar riwayat seperti bencana, perubahan harga mendadak, atau perubahan program.'],
        'produktivitas' => ['fitur' => 'Luas tanam, biaya pupuk, benih, dan pestisida per hektare, umur tanam', 'evaluasi' => 'Validasi silang lima lipatan, dibandingkan dengan tebakan rata-rata', 'batas' => 'Menunjukkan hubungan, bukan sebab-akibat. Cuaca, varietas, dan jenis tanah belum masuk.'],
        'anomali' => ['fitur' => 'Jumlah atau total, rasio terhadap kebiasaan, diskon, banyak barang, jam', 'evaluasi' => 'Tidak ada label kebenaran, sehingga ketepatannya tidak dapat diukur', 'batas' => 'Hanya menandai pola yang tidak lazim. Tidak boleh dipakai sebagai bukti pelanggaran.'],
        'klaster_petani' => ['fitur' => 'Luas lahan dan hasil per hektare', 'evaluasi' => 'Nilai silhouette', 'batas' => 'Kelompok bersifat deskriptif dan tidak menentukan hak atas bantuan.'],
        'keranjang' => ['fitur' => 'Barang yang dibeli dalam satu transaksi', 'evaluasi' => 'Lift dengan batas kemunculan minimum', 'batas' => 'Tidak menjelaskan alasan pembelian.'],
        'kategori_aduan' => ['fitur' => 'Potongan huruf pada judul dan uraian, angka panjang disamarkan', 'evaluasi' => 'Dilatih pada aduan lama dan diuji pada aduan yang lebih baru, dibandingkan dengan kategori terbanyak', 'batas' => 'Meniru kebiasaan pengelompokan petugas, termasuk kekeliruannya. Tidak mengubah kategori secara otomatis.'],
    ];

    public static function kartu(string $jenis): array { return self::KARTU[$jenis] ?? self::KARTU[str_starts_with($jenis, 'anomali') ? 'anomali' : 'deret']; }

    public function aktif(): bool
    {
        try {
            return Http::timeout(2)->connectTimeout(1)->get(config('smartvillage.ai_url').'/sehat')->ok();
        } catch (\Throwable) {
            return false;
        }
    }

    private function layanan(): ?array
    {
        try {
            $j = Http::timeout(2)->connectTimeout(1)->get(config('smartvillage.ai_url').'/sehat')->json();

            return ['versi' => $j['versi'] ?? null] + ($j['pustaka'] ?? []);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Membandingkan ramalan lama dengan kenyataan yang kemudian tercatat.
     *
     * @return array{n:int,galat:float,persen:?float,dalam:float}|null null bila belum ada periode yang dapat dicocokkan
     */
    public function kenyataan(HasilAi $h): ?array
    {
        if ($h->status !== 'berhasil' || ! isset($h->hasil['prediksi'])) {
            return null;
        }
        [$data, , $label] = $this->{$h->jenis}();
        $nyata = array_combine($label, $data);
        $g = $p = [];
        $dalam = 0;
        foreach ($h->hasil['prediksi'] as $i => $x) {
            $v = $nyata[$h->hasil['label_prediksi'][$i] ?? ''] ?? null;
            if ($v !== null) {
                $g[] = abs($v - $x['nilai']);
                $v != 0 && $p[] = abs($v - $x['nilai']) / abs($v) * 100;
                $dalam += $v >= $x['bawah'] && $v <= $x['atas'] ? 1 : 0;
            }
        }

        return $g ? ['n' => count($g), 'galat' => array_sum($g) / count($g), 'persen' => $p ? array_sum($p) / count($p) : null, 'dalam' => $dalam / count($g) * 100] : null;
    }

    private function panggil(string $path, array $d): array
    {
        return Http::withHeaders(['X-AI-Token' => (string) config('smartvillage.ai_token')])->timeout(90)->connectTimeout(3)->post(config('smartvillage.ai_url').$path, $d)->throw()->json();
    }

    public function jalankan(string $jenis): HasilAi
    {
        [$judul, , $horizon, $sumber] = self::JENIS[$jenis];
        [$data, $periode, $label] = $this->$jenis();
        try {
            $h = match (true) {
                in_array($jenis, ['panen', 'stok', 'mbg', 'penjualan', 'umkm'], true) => $this->panggil('/ramal', ['nilai' => $data, 'freq' => ['panen' => 'M', 'umkm' => 'M', 'stok' => 'W'][$jenis] ?? 'D', 'horizon' => $horizon]),
                $jenis === 'produktivitas' => $this->panggil('/regresi', ['baris' => $data, 'target' => 'hasil_kg_per_ha']),
                $jenis === 'kategori_aduan' => $this->panggil('/klasifikasi', array_diff_key($data, ['id' => 1])),
                $jenis === 'keranjang' => $this->panggil('/keranjang', ['transaksi' => $data]),
                $jenis === 'klaster_petani' => $this->panggil('/klaster', ['baris' => $data, 'fitur' => ['luas_ha', 'produktivitas']]),
                default => $this->panggil('/anomali', ['baris' => $data, 'fitur' => $jenis === 'anomali_stok' ? ['jumlah', 'rasio'] : ['total', 'diskon_persen', 'item', 'jam']]),
            };
        } catch (\Throwable $e) {
            \Log::warning('Layanan AI: '.$e->getMessage());
            $h = ['status' => 'gagal', 'pesan' => 'Layanan AI lokal tidak menjawab. Jalankan start.bat lalu coba lagi.', 'jumlah_data' => count($data)];
        }
        // Identitas pelatihan: data yang sama menghasilkan sidik yang sama, sehingga hasil dapat ditelusuri.
        $h['kartu'] = ['versi_aplikasi' => config('smartvillage.versi'), 'layanan' => $this->layanan(), 'sidik_data' => substr(hash('sha256', json_encode($data)), 0, 16), 'dilatih_pada' => now()->toIso8601String()];
        if ($jenis === 'kategori_aduan') {
            $h['saran'] = array_map(fn ($s, $id) => $s + ['id' => $id], $h['saran'] ?? [], array_slice($data['id'], 0, count($h['saran'] ?? [])));
        }
        if (isset($h['prediksi'])) {
            $h += ['riwayat' => array_map(null, array_slice($label, -36), array_slice($data, -36)), 'label_prediksi' => $this->labelDepan($jenis, $horizon)];
        }

        return HasilAi::create(['jenis' => $jenis, 'judul' => $judul, 'metode' => $h['metode'] ?? null, 'sumber' => $sumber, 'periode' => $periode, 'jumlah_data' => $h['jumlah_data'] ?? count($data), 'mae' => $h['mae'] ?? null, 'mape' => isset($h['mape']) ? min($h['mape'], 99999) : null, 'status' => $h['status'], 'hasil' => $h]);
    }

    /** Deret tanpa lubang: periode tanpa transaksi bernilai nol, periode berjalan yang belum lengkap tidak ikut. */
    private function deret($q, string $kol, string $agg, string $freq): array
    {
        $fmt = ['D' => '%Y-%m-%d', 'W' => '%x-%v', 'M' => '%Y-%m'][$freq];
        $batas = ['D' => now()->startOfDay(), 'W' => now()->startOfWeek(), 'M' => now()->startOfMonth()][$freq];
        $r = $q->where($kol, '<', $batas)->toBase()->selectRaw("date_format($kol, '$fmt') b, $agg v, min($kol) awal")->groupBy('b')->orderBy('awal')->get();
        if ($r->isEmpty()) {
            return [[], '-', []];
        }
        $peta = $r->pluck('v', 'b');
        $c = now()->parse($r[0]->awal)->startOf(['D' => 'day', 'W' => 'week', 'M' => 'month'][$freq]);
        $mulai = $c->copy();
        $n = $l = [];
        while ($c < $batas) {
            $k = $c->format(['D' => 'Y-m-d', 'W' => 'o-W', 'M' => 'Y-m'][$freq]);
            $n[] = (float) ($peta[$k] ?? 0);
            $l[] = $c->copy()->locale('id')->translatedFormat($freq === 'M' ? 'M y' : 'j M y');
            $c = ['D' => $c->copy()->addDay(), 'W' => $c->copy()->addWeek(), 'M' => $c->copy()->addMonth()][$freq];
        }

        return [$n, Format::tanggal($mulai).' s.d. '.Format::tanggal($batas->copy()->subDay()), $l];
    }

    private function labelDepan(string $j, int $h): array
    {
        $f = ['panen' => 'M', 'umkm' => 'M', 'stok' => 'W'][$j] ?? 'D';
        $c = ['D' => now()->startOfDay(), 'W' => now()->startOfWeek(), 'M' => now()->startOfMonth()][$f];

        return array_map(fn ($i) => ['D' => $c->copy()->addDays($i), 'W' => $c->copy()->addWeeks($i), 'M' => $c->copy()->addMonths($i)][$f]->locale('id')->translatedFormat($f === 'M' ? 'M y' : 'j M y'), range(0, $h - 1));
    }

    private function panen(): array { return $this->deret(Panen::query(), 'tanggal', 'sum(jumlah_kg)', 'M'); }
    private function stok(): array { return $this->deret(MutasiStok::where('jenis', 'keluar'), 'tanggal', 'sum(-jumlah)', 'W'); }
    private function penjualan(): array { return $this->deret(Penjualan::where('status', '!=', 'dibatalkan'), 'tanggal', 'sum(total)', 'D'); }
    private function umkm(): array { return $this->deret(PenjualanUmkm::where('status', '!=', 'dibatalkan'), 'tanggal', 'sum(jumlah)', 'M'); }

    /** Hari libur sekolah tidak ada produksi, jadi deret memakai hari operasional saja. */
    private function mbg(): array
    {
        $r = Produksi::where('tanggal', '<', now()->toDateString())->toBase()->selectRaw('tanggal, sum(jumlah_porsi) v')->groupBy('tanggal')->orderBy('tanggal')->get();

        return [$r->pluck('v')->map(fn ($v) => (float) $v)->all(), $r->isEmpty() ? '-' : Format::tanggal($r[0]->tanggal).' s.d. '.Format::tanggal($r->last()->tanggal).' (hari operasional)', $r->map(fn ($x) => now()->parse($x->tanggal)->locale('id')->translatedFormat('j M y'))->all()];
    }

    private function produktivitas(): array
    {
        $hasil = Panen::selectRaw('tanam_id, sum(jumlah_kg) kg')->groupBy('tanam_id')->pluck('kg', 'tanam_id');
        $input = Saprodi::whereIn('jenis', ['pupuk', 'benih', 'pestisida'])->selectRaw('tanam_id, jenis, sum(biaya) b')->groupBy('tanam_id', 'jenis')->get()->groupBy('tanam_id');
        $t = Tanam::whereIn('id', $hasil->keys())->where('luas_tanam_ha', '>', 0)->get();
        // Hanya musim tanam dengan catatan sarana produksi, agar "tidak dicatat" tidak terbaca sebagai nol.
        $b = $t->filter(fn ($x) => isset($input[$x->id]))->map(function ($x) use ($hasil, $input) {
            $i = $input[$x->id]->pluck('b', 'jenis');

            return ['luas_ha' => $x->luas_tanam_ha, 'biaya_pupuk_per_ha' => ($i['pupuk'] ?? 0) / $x->luas_tanam_ha, 'biaya_benih_per_ha' => ($i['benih'] ?? 0) / $x->luas_tanam_ha, 'biaya_pestisida_per_ha' => ($i['pestisida'] ?? 0) / $x->luas_tanam_ha, 'umur_hari' => $x->tanggal_tanam->diffInDays($x->estimasi_panen), 'hasil_kg_per_ha' => $hasil[$x->id] / $x->luas_tanam_ha];
        })->values()->all();

        return [$b, $t->isEmpty() ? '-' : Format::tanggal($t->min('tanggal_tanam')).' s.d. '.Format::tanggal($t->max('tanggal_tanam')), []];
    }

    private function anomali_stok(): array
    {
        $r = MutasiStok::with('komoditas', 'gudang')->where('tanggal', '>=', now()->subYear())->whereIn('jenis', ['masuk', 'keluar', 'opname'])->latest('id')->limit(5000)->get();
        $med = $r->groupBy('komoditas_id')->map(fn ($g) => max(1, $g->map(fn ($m) => abs($m->jumlah))->median()));

        return [$r->map(fn ($m) => ['id' => $m->id, 'nomor' => $m->nomor, 'tanggal' => $m->tanggal->toDateString(), 'uraian' => "{$m->komoditas->nama}, {$m->jenis}, {$m->gudang->nama}", 'jumlah' => abs($m->jumlah), 'rasio' => abs($m->jumlah) / $med[$m->komoditas_id]])->all(), '12 bulan terakhir', []];
    }

    private function anomali_pos(): array
    {
        $r = Penjualan::withCount('daftarPenjualanItem as n')->where('tanggal', '>=', now()->subMonths(6))->latest('id')->limit(10000)->get();

        return [$r->map(fn ($p) => ['id' => $p->id, 'nomor' => $p->nomor, 'tanggal' => $p->tanggal->format('Y-m-d H:i'), 'uraian' => 'Total '.Format::rupiah($p->total).', diskon '.Format::rupiah($p->diskon).", {$p->status}", 'total' => $p->total, 'diskon_persen' => $p->subtotal > 0 ? $p->diskon / $p->subtotal * 100 : 0, 'item' => $p->n, 'jam' => (int) $p->tanggal->format('G')])->all(), '6 bulan terakhir', []];
    }

    private function klaster_petani(): array
    {
        $r = Panen::join('tanam as t', 't.id', 'panen.tanam_id')->join('lahan as l', 'l.id', 't.lahan_id')->join('petani as p', 'p.id', 'l.petani_id')->selectRaw('p.id, max(p.nama) nama, avg(t.luas_tanam_ha) luas_ha, sum(jumlah_kg)/sum(t.luas_tanam_ha) produktivitas')->groupBy('p.id')->toBase()->get();

        return [$r->map(fn ($x) => ['nama' => $x->nama, 'luas_ha' => (float) $x->luas_ha, 'produktivitas' => (float) $x->produktivitas])->all(), 'Seluruh riwayat panen', []];
    }

    private function keranjang(): array
    {
        $r = PenjualanItem::whereHas('penjualan', fn ($q) => $q->where('status', 'selesai')->where('tanggal', '>=', now()->subMonths(6)))->get(['penjualan_id', 'nama_produk'])->groupBy('penjualan_id')->map(fn ($g) => $g->pluck('nama_produk')->all())->values()->take(20000)->all();

        return [$r, '6 bulan terakhir', []];
    }

    /** Label hanya diambil dari aduan yang sudah lolos pemeriksaan petugas; aduan baru menjadi yang ditanya. */
    private function kategori_aduan(): array
    {
        $teks = fn ($p) => mb_substr(preg_replace('/\d{6,}/', '#', $p->judul.'. '.$p->deskripsi), 0, 1500);
        $l = Pengaduan::with('kategoriPengaduan')->whereNotIn('status', ['diterima', 'ditolak'])->orderByDesc('id')->limit(5000)->get()->reverse();
        $t = Pengaduan::where('status', 'diterima')->orderByDesc('id')->limit(100)->get();

        return [['latih' => $l->map(fn ($p) => ['teks' => $teks($p), 'label' => (string) $p->kategoriPengaduan?->nama])->values()->all(), 'tanya' => $t->map($teks)->all(), 'id' => $t->pluck('id')->all()], $l->isEmpty() ? '-' : Format::tanggal($l->first()->created_at).' s.d. '.Format::tanggal($l->last()->created_at), []];
    }

    /** Rekomendasi berbasis aturan yang dapat ditelusuri ke angkanya. Tidak memerlukan layanan Python. */
    public function rekomendasi(): array
    {
        $u = auth()->user();
        $o = [];
        // Pada cakupan beberapa desa, setiap saran menyebut desanya karena stok antardesa tidak saling menutup.
        $ids = app(Tenancy::class)->ids();
        $nama = count($ids) > 1 ? Village::whereIn('id', $ids)->pluck('name', 'id') : collect();
        $di = fn ($id) => isset($nama[$id]) ? "Desa {$nama[$id]}. " : '';
        if ($u->punyaIzin('food-storage.batch_stok.lihat')) {
            $pakai = MutasiStok::where('jenis', 'keluar')->where('tanggal', '>=', now()->subDays(60))->selectRaw("concat(village_id, '-', komoditas_id) k, sum(-jumlah)/60 r")->groupBy('k')->pluck('r', 'k');
            foreach (BatchStok::with('komoditas')->selectRaw('village_id, komoditas_id, sum(sisa) s')->where('sisa', '>', 0)->where(fn ($q) => $q->whereNull('kedaluwarsa')->orWhere('kedaluwarsa', '>=', now()->toDateString()))->groupBy('village_id', 'komoditas_id')->get() as $b) {
                $r = (float) ($pakai["{$b->village_id}-{$b->komoditas_id}"] ?? 0);
                if ($r > 0 && $b->s / $r < 21) {
                    $o[] = ['tingkat' => $b->s / $r < 7 ? 'bahaya' : 'peringatan', 'judul' => "Stok {$b->komoditas->nama} cukup sekitar ".floor($b->s / $r).' hari', 'dasar' => $di($b->village_id).'Sisa '.Format::angka($b->s).' kg, rata-rata keluar '.Format::angka($r).' kg per hari selama 60 hari terakhir. Untuk cadangan 30 hari perlu tambahan sekitar '.Format::angka(max(0, $r * 30 - $b->s), 0).' kg.'];
                }
            }
        }
        if ($u->punyaIzin('bumdes.produk.lihat')) {
            $laku = PenjualanItem::whereHas('penjualan', fn ($q) => $q->where('status', '!=', 'dibatalkan')->where('tanggal', '>=', now()->subDays(30)))->selectRaw('produk_id, sum(jumlah-jumlah_retur)/30 r')->groupBy('produk_id')->pluck('r', 'produk_id');
            foreach (Produk::get() as $p) {
                $r = (float) ($laku[$p->id] ?? 0);
                if ($r > 0 && $p->stok < $r * 10) {
                    $o[] = ['tingkat' => $p->stok < $r * 3 ? 'bahaya' : 'peringatan', 'judul' => "Beli {$p->nama} sekitar ".ceil($r * 21 - $p->stok)." {$p->satuan}", 'dasar' => $di($p->village_id).'Stok '.Format::angka($p->stok).', terjual rata-rata '.Format::angka($r).' per hari dalam 30 hari terakhir. Saran ini menutup 21 hari penjualan.'];
                } elseif ($r == 0 && $p->stok > 0 && $p->created_at < now()->subDays(30)) {
                    $o[] = ['tingkat' => 'info', 'judul' => "{$p->nama} tidak terjual selama 30 hari", 'dasar' => $di($p->village_id).'Stok mengendap '.Format::angka($p->stok).' senilai '.Format::rupiah($p->stok * $p->harga_beli).'.'];
                }
            }
        }
        if ($u->punyaIzin('infrastructure.proyek.lihat')) {
            foreach (Proyek::where('status', 'berjalan')->get() as $p) {
                $serap = $p->anggaran > 0 ? $p->realisasi / $p->anggaran * 100 : 0;
                if ($p->target_selesai && $p->target_selesai < now()->startOfDay()) {
                    $o[] = ['tingkat' => 'bahaya', 'judul' => "Proyek {$p->nama} melewati target", 'dasar' => $di($p->village_id).'Target '.Format::tanggal($p->target_selesai).', progres fisik '.Format::angka($p->progres_fisik).'%.'];
                } elseif ($serap - $p->progres_fisik > 20) {
                    $o[] = ['tingkat' => 'peringatan', 'judul' => "Realisasi dana {$p->nama} mendahului fisik", 'dasar' => $di($p->village_id).'Dana '.Format::angka($serap).'%, fisik '.Format::angka($p->progres_fisik).'%. Perlu pemeriksaan pengawas.'];
                }
            }
        }
        usort($o, fn ($a, $b) => array_search($a['tingkat'], ['bahaya', 'peringatan', 'info']) <=> array_search($b['tingkat'], ['bahaya', 'peringatan', 'info']));

        return array_slice($o, 0, 40);
    }

    /** Neraca pangan setahun: produksi, stok, dan kebutuhan. */
    public function neracaPangan(): array
    {
        $th = now()->year;
        $mulai = now()->subYear()->toDateString();
        $prod = Panen::join('tanam as t', 't.id', 'panen.tanam_id')->where('panen.tanggal', '>=', $mulai)->selectRaw('t.komoditas_id k, sum(jumlah_kg) v')->groupBy('k')->pluck('v', 'k')->all();
        // Stok awal, bukan stok kini: stok kini sebagian berasal dari panen yang sudah terhitung sebagai produksi.
        $kini = BatchStok::selectRaw('komoditas_id k, sum(sisa) v')->groupBy('k')->pluck('v', 'k')->all();
        $ubah = MutasiStok::where('tanggal', '>=', $mulai)->selectRaw('komoditas_id k, sum(jumlah) v')->groupBy('k')->pluck('v', 'k')->all();
        $awal = collect($kini)->map(fn ($v, $k) => max(0, $v - ($ubah[$k] ?? 0)))->all();
        $arus = DB::connection('operations')->table('distribusi_pangan')->whereNull('deleted_at')->whereIn('village_id', app(Tenancy::class)->ids())->where('tanggal', '>=', $mulai)->selectRaw("komoditas_id k, sum(case arah when 'masuk_desa' then jumlah_kg when 'keluar_desa' then -jumlah_kg else 0 end) v")->groupBy('k')->pluck('v', 'k')->all();
        $olah = Komoditas::whereNotNull('olahan_id')->where('rendemen_persen', '>', 0)->get();

        return KebutuhanPangan::with('komoditas')->where('tahun', $th)->get()->groupBy('komoditas_id')->map(function ($g, $k) use ($prod, $kini, $awal, $arus, $olah) {
            // Bahan asal (misalnya gabah) dihitung setara hasil olahannya (beras) menurut rendemen.
            $asal = $olah->where('olahan_id', $k);
            $setara = fn (array $a) => (float) ($a[$k] ?? 0) + $asal->sum(fn ($o) => ($a[$o->id] ?? 0) * $o->rendemen_persen / 100);
            $butuh = $g->sum(fn ($b) => $b->jumlah_penduduk * $b->konsumsi_kg_kapita_tahun);
            [$p, $s, $f] = [$setara($prod), $setara($awal), $setara($arus)];
            $sedia = $p + $s + $f;

            return ['nama' => $g[0]->komoditas->nama, 'butuh' => $butuh, 'produksi' => $p, 'stok_awal' => $s, 'stok' => $setara($kini), 'arus' => $f, 'selisih' => $sedia - $butuh, 'rasio' => $butuh > 0 ? $sedia / $butuh * 100 : null, 'sumber' => $g->pluck('sumber')->unique()->implode('; '),
                'konversi' => $asal->map(fn ($o) => $o->nama.' '.Format::angka($o->rendemen_persen, 2).'%'.($o->sumber_rendemen ? " ({$o->sumber_rendemen})" : ''))->implode('; ')];
        })->values()->all();
    }
}
