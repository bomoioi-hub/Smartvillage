<?php

namespace Modules\Peringatan\Services;

use App\Models\User;
use App\Models\Village;
use App\Services\NotifikasiService;
use App\Support\Format;
use App\Support\Nomor;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FoodStorage\Models\BatchStok;
use Modules\Iot\Models\DataSensor;
use Modules\Iot\Models\Perangkat;
use Modules\Peringatan\Models\AturanPeringatan;
use Modules\Peringatan\Models\Insiden;

/** Mesin aturan dan siklus insiden: aktif, diterima, ditangani, selesai. Insiden hanya ditutup oleh petugas. */
class InsidenService
{
    public const TINGKAT = ['informasi', 'waspada', 'siaga', 'darurat'];

    public function __construct(private NotifikasiService $notif) {}

    /** Tingkat tertinggi yang dicapai semua nilai; satu nilai normal di antaranya membatalkan kenaikan. */
    public static function tingkat(AturanPeringatan $a, array $nilai): ?string
    {
        $h = null;
        foreach (self::TINGKAT as $t) {
            $b = $a->{"batas_$t"};
            if ($b === null) {
                continue;
            }
            foreach ($nilai as $v) {
                if ($a->arah === 'di_atas' ? $v < $b : $v > $b) {
                    continue 2;
                }
            }
            $h = $t;
        }

        return $h;
    }

    /** Dipanggil setiap telemetri masuk. Konteks desa sudah ditetapkan pemanggil. */
    public function sensor(Perangkat $p, array $parameter): void
    {
        foreach (AturanPeringatan::where(['perangkat_id' => $p->id, 'aktif' => true, 'sumber' => 'sensor'])->whereIn('parameter', $parameter)->get() as $a) {
            $n = max(1, min(20, $a->berturut));
            $v = DataSensor::where(['perangkat_id' => $p->id, 'parameter' => $a->parameter])->orderByDesc('waktu')->orderByDesc('id')->limit($n)->pluck('nilai')->all();
            if (count($v) === $n) {
                $this->nilai($a, $v, (bool) $p->simulasi, $p->nama, $p->lat, $p->lng);
            }
        }
    }

    public function stok(): void
    {
        foreach (AturanPeringatan::with('komoditas')->where(['aktif' => true, 'sumber' => 'stok_pangan'])->whereNotNull('komoditas_id')->get() as $a) {
            // Tanpa catatan stok sama sekali, nol berarti "belum dicatat", bukan "habis".
            if (BatchStok::where('komoditas_id', $a->komoditas_id)->exists()) {
                $this->nilai($a, [(float) BatchStok::where('komoditas_id', $a->komoditas_id)->sum('sisa')], false, 'Stok '.$a->komoditas->nama);
            }
        }
    }

    private function nilai(AturanPeringatan $a, array $v, bool $simulasi, string $asal, ?float $lat = null, ?float $lng = null): void
    {
        $t = self::tingkat($a, $v);
        $kini = (float) $v[0];
        DB::connection('operations')->transaction(function () use ($a, $t, $kini, $simulasi, $asal, $lat, $lng) {
            AturanPeringatan::whereKey($a->id)->lockForUpdate()->first();
            $i = Insiden::where('aturan_peringatan_id', $a->id)->where('status', '!=', 'selesai')->latest('id')->first();
            if (! $i) {
                if ($t) {
                    $i = $this->buat(['judul' => $a->nama, 'kategori' => $a->kategori, 'tingkat' => $t, 'mulai' => now(), 'lokasi' => $asal, 'lat' => $lat, 'lng' => $lng, 'uraian' => "$asal mencatat ".Format::angka($kini).", batas $t ".Format::angka($a->{"batas_$t"}).'.', 'sumber' => $a->sumber, 'simulasi' => $simulasi, 'aturan_peringatan_id' => $a->id, 'nilai' => $kini]);
                }

                return;
            }
            $naik = $t && array_search($t, self::TINGKAT, true) > array_search($i->tingkat, self::TINGKAT, true);
            if ($naik) {
                $lama = $i->tingkat;
                $i->forceFill(['tingkat' => $t, 'nilai' => $kini])->save();
                $this->catat($i, 'tingkat_naik', "Dari $lama menjadi $t, nilai ".Format::angka($kini).'.');
                $this->beri($i, "naik:$t");
            } elseif ((float) $i->nilai !== $kini) {
                // Nilai terakhir diperbarui tanpa audit per pembacaan; riwayat lengkap ada pada data sensor.
                DB::connection('operations')->table('insiden')->where('id', $i->id)->update(['nilai' => $kini, 'updated_at' => now()]);
                if (! $t && ! $i->daftarRiwayatInsiden()->where('peristiwa', 'kembali_normal')->where('created_at', '>=', now()->subHour())->exists()) {
                    $this->catat($i, 'kembali_normal', 'Nilai '.Format::angka($kini).' berada di luar batas bahaya. Petugas tetap perlu menutup insiden.');
                }
            }
        });
    }

    public function buat(array $d): Insiden
    {
        return Insiden::create($d);
    }

    /** Dipakai boot.php untuk semua insiden, baik dari layar maupun dari aturan. */
    public function lahir(Insiden $i): void
    {
        $this->catat($i, 'dibuat', $i->sumber === 'laporan_petugas' ? 'Dilaporkan petugas.' : 'Dipicu aturan otomatis.');
        $this->beri($i, 'baru');
    }

    public function beri(Insiden $i, string $kunci): void
    {
        $this->notif->kePemilikIzin('peringatan.insiden.lihat', $i->village_id, 'insiden', $this->judul($i), $i->uraian, "/modul/peringatan/insiden/{$i->id}", "insiden:{$i->id}:$kunci", in_array($i->tingkat, ['siaga', 'darurat'], true) ? 'bahaya' : 'peringatan');
    }

    private function judul(Insiden $i): string { return ($i->simulasi ? '[SIMULASI] ' : '').strtoupper($i->tingkat).": {$i->judul}"; }

    public function ubah(Insiden $i, string $status, string $catatan): void
    {
        $alur = ['aktif' => ['diterima', 'ditangani'], 'diterima' => ['ditangani', 'selesai'], 'ditangani' => ['selesai'], 'selesai' => []];
        if (! in_array($status, $alur[$i->status], true)) {
            throw ValidationException::withMessages(['status' => 'Perubahan status ini tidak berlaku.']);
        }
        $i->forceFill(['status' => $status] + ($i->diterima_pada ? [] : ['diterima_pada' => now(), 'diterima_oleh' => auth()->user()?->name]) + ($status === 'selesai' ? ['selesai_pada' => now(), 'hasil' => $catatan] : []))->save();
        $this->catat($i, $status, $catatan);
    }

    /** Tahap 1 ke Kepala Desa dan Sekretaris, tahap 2 ke administrator kecamatan. Insiden simulasi tidak keluar dari desa. */
    public function eskalasi(): int
    {
        $n = 0;
        foreach (Insiden::with('aturanPeringatan')->where('status', 'aktif')->whereIn('tingkat', ['waspada', 'siaga', 'darurat'])->where('eskalasi', '<', 2)->get() as $i) {
            $m = max(5, $i->aturanPeringatan?->menit_eskalasi ?? 30);
            $tahap = $i->eskalasi + 1;
            if ($i->created_at->gt(now()->subMinutes($m * $tahap)) || ($tahap === 2 && $i->simulasi)) {
                continue;
            }
            $ids = $tahap === 1 ? User::where(['village_id' => $i->village_id, 'active' => true])->whereHas('role', fn ($q) => $q->whereIn('key', ['kepala_desa', 'sekretaris_desa']))->pluck('id') : $this->kecamatan($i->village_id);
            $this->notif->kirim($ids, 'insiden', 'ESKALASI '.$this->judul($i), "Belum diterima petugas selama ".(int) $i->created_at->diffInMinutes(now(), true)." menit.", "/modul/peringatan/insiden/{$i->id}", "insiden:{$i->id}:eskalasi$tahap", $i->village_id, 'bahaya');
            $i->forceFill(['eskalasi' => $tahap])->save();
            $this->catat($i, "eskalasi_$tahap", count($ids).' penerima diberi tahu.');
            $n++;
        }

        return $n;
    }

    private function kecamatan(int $desa)
    {
        $v = Village::with('region')->find($desa);

        return User::where('active', true)->where('region_id', $v->region->parent_id)->whereHas('role', fn ($q) => $q->where('key', 'admin_kecamatan'))->pluck('id');
    }

    public function catat(Insiden $i, string $p, ?string $c): void
    {
        $i->daftarRiwayatInsiden()->create(['peristiwa' => $p, 'catatan' => $c, 'oleh' => auth()->user()?->name ?? 'Sistem']);
    }
}
