<?php

namespace Modules\Mbg\Services;

use App\Support\Nomor;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Education\Models\Sekolah;
use Modules\Mbg\Models\AturanPangan;
use Modules\Mbg\Models\MenuBahan;
use Modules\Mbg\Models\MenuMbg;
use Modules\Mbg\Models\Produksi;
use Modules\Mbg\Models\SuratJalan;

class MbgService
{
    /**
     * Batas waktu konsumsi sebuah batch menurut jenis pangan dan suhu simpan yang benar-benar diukur.
     * Tanpa pengukuran suhu, dipakai batas yang lebih ketat. Hasilnya peringatan, bukan pernyataan aman.
     */
    public function keamanan(Produksi $p, $saat = null): array
    {
        $saat = $saat ? now()->parse($saat) : now();
        $a = AturanPangan::where('jenis_pangan', $p->menuMbg?->jenis_pangan)->first();
        if (! $a) {
            return ['tingkat' => 'info', 'pesan' => 'Belum ada aturan keamanan pangan untuk jenis pangan ini.', 'batas' => null, 'dasar' => null];
        }
        $terjaga = $p->suhu_simpan !== null && ($a->suhu_min === null || $p->suhu_simpan >= $a->suhu_min) && ($a->suhu_maks === null || $p->suhu_simpan <= $a->suhu_maks);
        $menit = $terjaga ? $a->batas_menit : $a->batas_menit_tanpa_suhu;
        $batas = $p->jam_siap && $menit ? $p->jam_siap->copy()->addMinutes($menit) : null;
        $suhu = $p->suhu_simpan === null ? 'Suhu belum diukur.' : ($terjaga ? 'Suhu terjaga.' : "Suhu {$p->suhu_simpan} °C di luar rentang aturan.");
        [$t, $m] = match (true) {
            ! $p->jam_siap => ['info', 'Jam matang belum dicatat.'],
            $batas && $saat->gt($batas) => ['bahaya', 'Melewati batas waktu konsumsi. Jangan dibagikan. '.$suhu],
            ! $terjaga && ($a->suhu_min !== null || $a->suhu_maks !== null) => ['peringatan', $suhu.' Batas waktu diperketat.'],
            $batas && $saat->diffInMinutes($batas) <= 45 => ['peringatan', 'Kurang dari 45 menit menuju batas waktu konsumsi.'],
            default => ['info', $suhu.' Masih dalam batas waktu.'],
        };

        return ['tingkat' => $t, 'pesan' => $m, 'batas' => $batas, 'dasar' => $a->dasar, 'terjaga' => $terjaga];
    }

    /** Estimasi gizi per porsi dari komposisi. Menyebut bahan yang belum punya data agar angka tidak menyesatkan. */
    public function gizi(MenuMbg $m): array
    {
        $g = ['energi_kkal' => 0, 'protein_g' => 0, 'lemak_g' => 0, 'karbohidrat_g' => 0];
        $kosong = [];
        foreach (MenuBahan::where('menu_mbg_id', $m->id)->with('komoditas')->get() as $b) {
            if ($b->komoditas->energi_kkal === null) {
                $kosong[] = $b->komoditas->nama;
                continue;
            }
            foreach ($g as $k => $v) {
                $g[$k] += ($b->komoditas->$k ?? 0) * $b->gram_per_porsi / 100;
            }
        }

        return ['nilai' => array_map(fn ($v) => round($v, 1), $g), 'tanpa_data' => $kosong];
    }

    /** Kebutuhan bahan (kg) untuk sejumlah porsi. */
    public function kebutuhan(int $menuId, int $porsi): array
    {
        return MenuBahan::where('menu_mbg_id', $menuId)->with('komoditas')->get()->map(fn ($b) => ['komoditas_id' => $b->komoditas_id, 'nama' => $b->komoditas->nama, 'kg' => round($b->gram_per_porsi * $porsi / 1000, 2)])->all();
    }

    public function buatSurat(array $d): SuratJalan
    {
        return DB::connection('operations')->transaction(function () use ($d) {
            $p = Produksi::lockForUpdate()->findOrFail($d['produksi_id']);
            Sekolah::findOrFail($d['sekolah_id']);
            if ($p->status_periksa !== 'lulus') {
                $this->tolak('produksi_id', 'Batch belum lulus pemeriksaan mutu.');
            }
            $sisa = $p->jumlah_porsi - SuratJalan::where('produksi_id', $p->id)->sum('jumlah_porsi');
            if ($d['jumlah_porsi'] > $sisa) {
                $this->tolak('jumlah_porsi', "Porsi melebihi sisa batch ($sisa).");
            }

            return SuratJalan::create($d + ['nomor' => Nomor::buat('SJ', SuratJalan::class)]);
        });
    }

    public function berangkat(SuratJalan $s): void
    {
        $this->pastikan($s, 'disiapkan');
        if ($this->keamanan($s->produksi)['tingkat'] === 'bahaya') {
            $this->tolak('status', 'Makanan sudah melewati batas waktu konsumsi dan tidak boleh dikirim.');
        }
        $s->update(['status' => 'dikirim', 'jam_berangkat' => now()]);
    }

    public function terima(SuratJalan $s, array $d): void
    {
        $this->pastikan($s, 'dikirim');
        if ($d['status'] === 'diterima' && $this->keamanan($s->produksi)['tingkat'] === 'bahaya') {
            $this->tolak('status', 'Makanan melewati batas waktu konsumsi. Tolak kiriman ini dan jangan dibagikan.');
        }
        $s->update($d + ['jam_diterima' => now()]);
    }

    private function pastikan(SuratJalan $s, string $status): void
    {
        if ($s->status !== $status) {
            $this->tolak('status', "Surat jalan berstatus {$s->status}.");
        }
    }

    private function tolak(string $k, string $p): never { throw ValidationException::withMessages([$k => $p]); }
}
