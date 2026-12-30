<?php

namespace App\Console\Commands;

use App\Models\Village;
use App\Modules\ModuleManager;
use App\Services\NotifikasiService;
use App\Support\Format;
use App\Support\Tenancy;
use Illuminate\Console\Command;
use Modules\Bumdes\Models\Produk;
use Modules\Bumdes\Models\UtangPiutang;
use Modules\Complaints\Models\Pengaduan;
use Modules\Farming\Models\Tanam;
use Modules\FoodStorage\Models\BatasStok;
use Modules\FoodStorage\Models\BatchStok;
use Modules\FoodStorage\Models\Gudang;
use Modules\FoodStorage\Models\MutasiStok;
use Modules\Governance\Models\Agenda;
use Modules\Governance\Models\PermohonanSurat;
use Modules\Infrastructure\Models\Proyek;
use Modules\Iot\Http\IotController;
use Modules\Iot\Models\Perangkat;
use Modules\Kependudukan\Models\DokumenPenduduk;
use Modules\Kualitas\Models\KasusData;
use Modules\Mbg\Models\SuratJalan;

/** Mencari keadaan yang perlu diberitahukan. Kunci notifikasi mencegah peringatan yang sama terkirim berulang. */
class Periksa extends Command
{
    protected $signature = 'sv:periksa';
    protected $description = 'Memeriksa stok, panen, MBG, pengaduan, sensor, dan agenda lalu mengirim notifikasi';
    private int $n = 0;

    public function handle(Tenancy $t, ModuleManager $mm, NotifikasiService $notif): int
    {
        foreach (Village::where('active', true)->get() as $v) {
            $t->runAs($v->id, function () use ($v, $mm, $notif) {
                $k = fn (string $izin, string $jenis, string $judul, ?string $isi, string $url, string $kunci, string $tk = 'peringatan') => $this->n += $notif->kePemilikIzin($izin, $v->id, $jenis, $judul, $isi, $url, $kunci, $tk);
                foreach (['food-storage' => 'lumbung', 'bumdes' => 'bumdes', 'farming' => 'panen', 'mbg' => 'mbg', 'complaints' => 'pengaduan', 'iot' => 'iot', 'infrastructure' => 'proyek', 'governance' => 'desa', 'kependudukan' => 'retensi', 'kualitas' => 'kasus'] as $m => $f) {
                    if ($mm->enabled($m)) {
                        $this->$f($k);
                    }
                }
            });
        }
        $this->info("{$this->n} notifikasi baru.");

        return 0;
    }

    private function retensi(callable $k): void
    {
        $q = DokumenPenduduk::whereNotNull('berkas')->where('simpan_sampai', '<', now()->toDateString());
        if ($n = $q->count()) {
            $k('kependudukan.dokumen_penduduk.hapus', 'retensi', "$n berkas penduduk melewati batas penyimpanan", 'Periksa lalu musnahkan berkas yang tidak lagi diperlukan.', '/modul/kependudukan/dokumen_penduduk', 'retensi:'.now()->format('oW'));
        }
    }

    private function kasus(callable $k): void
    {
        if ($n = KasusData::whereNotIn('status', ['resolved', 'closed'])->where('tenggat', '<', now()->toDateString())->count()) {
            $k('kualitas.kasus_data.verifikasi', 'kasus_data', "$n kasus data melewati tenggat", null, '/kualitas/kasus', 'kasus-tenggat:'.now()->format('oW'));
        }
    }

    private function lumbung(callable $k): void
    {
        $url = '/lumbung';
        $mg = now()->format('oW');
        foreach (BatasStok::with('gudang', 'komoditas')->get() as $b) {
            $q = BatchStok::where(['gudang_id' => $b->gudang_id, 'komoditas_id' => $b->komoditas_id]);
            $s = (float) (clone $q)->sum('sisa');
            $nm = "{$b->komoditas->nama} di {$b->gudang->nama}";
            $isi = 'Sisa '.Format::angka($s).' kg, minimum '.Format::angka($b->stok_minimum).' kg.';
            if ($s <= 0) {
                $k('food-storage.batch_stok.lihat', 'stok', "Stok habis: $nm", $isi, $url, "habis:{$b->id}:$mg", 'bahaya');
            } elseif ($s < $b->stok_minimum) {
                $k('food-storage.batch_stok.lihat', 'stok', "Stok di bawah minimum: $nm", $isi, $url, "min:{$b->id}:$mg");
            } elseif ($b->stok_maksimum && $s > $b->stok_maksimum) {
                $k('food-storage.batch_stok.lihat', 'stok', "Stok berlebih: $nm", 'Sisa '.Format::angka($s).' kg, maksimum '.Format::angka($b->stok_maksimum).' kg.', $url, "maks:{$b->id}:$mg");
            }
            $ed = (clone $q)->where('sisa', '>', 0)->where('kedaluwarsa', '<=', now()->addDays($b->hari_peringatan)->toDateString())->get();
            if ($ed->isNotEmpty()) {
                $k('food-storage.batch_stok.lihat', 'kedaluwarsa', "{$ed->count()} batch mendekati atau melewati kedaluwarsa: $nm", 'Terdekat '.Format::tanggal($ed->min('kedaluwarsa')).', total '.Format::angka($ed->sum('sisa')).' kg.', $url, "exp:{$b->id}:$mg");
            }
        }
        foreach (Gudang::where('kondisi', '!=', 'baik')->get() as $g) {
            $k('food-storage.gudang.lihat', 'gudang', "Kondisi {$g->nama}: ".str_replace('_', ' ', $g->kondisi), null, "/modul/food-storage/gudang/{$g->id}", "gudang:{$g->id}:".now()->format('Ym'));
        }
        foreach (MutasiStok::with('komoditas')->where('jenis', 'opname')->where('tanggal', '>=', now()->subDays(3)->toDateString())->get() as $m) {
            $k('food-storage.mutasi_stok.verifikasi', 'stok', "Selisih stok {$m->komoditas->nama}: ".Format::angka($m->jumlah).' kg', $m->keterangan, "/modul/food-storage/mutasi_stok/{$m->id}", "opname:{$m->id}");
        }
    }

    private function bumdes(callable $k): void
    {
        foreach (Produk::whereColumn('stok', '<', 'stok_minimum')->get() as $p) {
            $k('bumdes.pembelian.tambah', 'stok', "Stok {$p->nama} tinggal ".Format::angka($p->stok)." {$p->satuan}", 'Minimum '.Format::angka($p->stok_minimum).'.', "/modul/bumdes/produk/{$p->id}", "produk:{$p->id}:".now()->format('oW'));
        }
        foreach (UtangPiutang::where('status', 'belum_lunas')->where('jatuh_tempo', '<=', now()->addDays(3)->toDateString())->get() as $u) {
            $k('bumdes.jurnal.tambah', 'keuangan', ucfirst($u->jenis)." {$u->nomor} jatuh tempo ".Format::tanggal($u->jatuh_tempo), 'Sisa '.Format::rupiah($u->jumlah - $u->terbayar).'.', '/bumdes/kas', "tempo:{$u->id}");
        }
    }

    private function panen(callable $k): void
    {
        foreach (Tanam::with('komoditas', 'lahan')->where('status', 'tumbuh')->whereBetween('estimasi_panen', [now()->toDateString(), now()->addDays(7)->toDateString()])->get() as $t) {
            $k('farming.panen.tambah', 'panen', "Panen {$t->komoditas->nama} mendekat", "{$t->lahan->nama}, perkiraan ".Format::tanggal($t->estimasi_panen).'.', "/modul/farming/tanam/{$t->id}", "panen:{$t->id}", 'info');
        }
    }

    private function mbg(callable $k): void
    {
        foreach (SuratJalan::with('sekolah')->whereIn('status', ['disiapkan', 'dikirim'])->where('target_tiba', '<', now())->where('target_tiba', '>', now()->subDays(2))->get() as $s) {
            $k('mbg.surat_jalan.edit', 'mbg', "Pengiriman {$s->nomor} terlambat", "Tujuan {$s->sekolah->nama}, target ".Format::waktu($s->target_tiba).'.', "/modul/mbg/surat_jalan/{$s->id}", "sj:{$s->id}", 'bahaya');
        }
    }

    private function pengaduan(callable $k): void
    {
        foreach (Pengaduan::whereNotIn('status', ['selesai', 'ditolak'])->where('tenggat', '<', now()->toDateString())->get() as $p) {
            $k('complaints.pengaduan.verifikasi', 'pengaduan', "Pengaduan {$p->nomor_tiket} melewati tenggat", $p->judul, "/modul/complaints/pengaduan/{$p->id}", "telat:{$p->id}");
        }
    }

    private function iot(callable $k): void
    {
        foreach (Perangkat::where('aktif', true)->whereNotNull('terakhir_terlihat')->get() as $p) {
            if (! IotController::daring($p)) {
                $k('iot.perangkat.edit', 'iot', "{$p->nama} luring", 'Terakhir terhubung '.Format::waktu($p->terakhir_terlihat).'.', "/iot/pantau?perangkat={$p->id}", "luring:{$p->id}:".$p->terakhir_terlihat->format('ymdHi'));
            }
        }
    }

    private function proyek(callable $k): void
    {
        foreach (Proyek::where('status', 'berjalan')->where('target_selesai', '<', now()->toDateString())->get() as $p) {
            $k('infrastructure.proyek.edit', 'pembangunan', "Proyek {$p->nama} melewati target", 'Progres fisik '.Format::angka($p->progres_fisik).'%.', "/modul/infrastructure/proyek/{$p->id}", "proyek:{$p->id}:".now()->format('Ym'));
        }
    }

    private function desa(callable $k): void
    {
        foreach (Agenda::whereBetween('mulai', [now(), now()->addDay()])->get() as $a) {
            $k('governance.agenda.lihat', 'agenda', "Besok: {$a->judul}", Format::waktu($a->mulai).($a->lokasi ? ", {$a->lokasi}" : ''), "/modul/governance/agenda/{$a->id}", "agenda:{$a->id}", 'info');
        }
        foreach (PermohonanSurat::whereIn('status', ['sedang_diperiksa', 'menunggu_tanda_tangan'])->where('tanggal', '>=', now()->subDays(14)->toDateString())->get()->groupBy('status') as $st => $g) {
            $k($st === 'menunggu_tanda_tangan' ? 'governance.permohonan_surat.setujui' : 'governance.permohonan_surat.verifikasi', 'surat', $g->count().' permohonan surat '.str_replace('_', ' ', $st), 'Diproses di OpenSID.', '/modul/governance/permohonan_surat', "surat:$st:".now()->format('Ymd'), 'info');
        }
    }
}
