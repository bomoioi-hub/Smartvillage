<?php

namespace Modules\Iot\Services;

use App\Modules\ModuleManager;
use App\Services\NotifikasiService;
use App\Support\Format;
use App\Support\Tenancy;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Iot\Models\AmbangSensor;
use Modules\Iot\Models\Perangkat;
use Modules\Peringatan\Services\InsidenService;

class SensorService
{
    public function __construct(private Tenancy $t, private NotifikasiService $notif) {}

    /** Token hanya dikembalikan sekali; yang disimpan adalah hash-nya. */
    public function terbitkanToken(Perangkat $p): string
    {
        $token = Str::random(48);
        $p->forceFill(['token_hash' => hash('sha256', $token)])->save();

        return $token;
    }

    /** Device ID unik per desa, sehingga pasangan ID dan tokenlah yang menentukan perangkat dan desanya. */
    public function autentikasi(string $deviceId, string $token): ?Perangkat
    {
        if ($deviceId === '' || $token === '') {
            return null;
        }

        return $this->t->system(fn () => Perangkat::where(['device_id' => $deviceId, 'token_hash' => hash('sha256', $token), 'aktif' => true])->first());
    }

    /** @param array<string,mixed> $data parameter => nilai */
    public function terima(Perangkat $p, array $data, ?string $waktu = null): int
    {
        $w = $waktu ? Carbon::parse($waktu)->setTimezone(config('app.timezone')) : now();
        if ($w->gt(now()->addMinutes(5)) || $w->lt(now()->subDays(7))) {
            throw ValidationException::withMessages(['waktu' => 'Waktu pengukuran harus dalam 7 hari terakhir dan tidak mendahului jam server.']);
        }
        if (! $data || count($data) > 20) {
            throw ValidationException::withMessages(['data' => 'Kirim 1 sampai 20 parameter.']);
        }
        $baris = [];
        foreach ($data as $k => $v) {
            if (! preg_match('/^[a-z][a-z0-9_]{0,39}$/', (string) $k) || ! is_numeric($v) || abs((float) $v) > 9999999) {
                throw ValidationException::withMessages(['data' => 'Nama parameter memakai huruf kecil dan garis bawah, nilainya berupa angka.']);
            }
            $baris[] = ['village_id' => $p->village_id, 'perangkat_id' => $p->id, 'waktu' => $w, 'parameter' => $k, 'nilai' => round((float) $v, 4), 'created_at' => now(), 'updated_at' => now()];
        }
        $db = DB::connection('operations');
        $db->table('data_sensor')->insert($baris);
        $db->table('perangkat')->where('id', $p->id)->update(['terakhir_terlihat' => now()]);
        $this->ambang($p, $data);
        if (app(ModuleManager::class)->enabled('peringatan', $p->village_id)) {
            $this->t->runAs($p->village_id, fn () => app(InsidenService::class)->sensor($p, array_keys($data)));
        }

        return count($baris);
    }

    private function ambang(Perangkat $p, array $data): void
    {
        $this->t->runAs($p->village_id, function () use ($p, $data) {
            foreach (AmbangSensor::where('perangkat_id', $p->id)->whereIn('parameter', array_keys($data))->get() as $a) {
                $v = (float) $data[$a->parameter];
                $arah = $a->minimum !== null && $v < $a->minimum ? 'di bawah' : ($a->maksimum !== null && $v > $a->maksimum ? 'di atas' : null);
                if ($arah) {
                    // Satu peringatan per parameter per jam supaya notifikasi tidak membanjir.
                    $this->notif->kePemilikIzin('iot.perangkat.lihat', $p->village_id, 'iot', "{$p->nama}: ".str_replace('_', ' ', $a->parameter)." $arah batas", 'Nilai '.Format::angka($v)." {$a->satuan}, batas ".Format::angka($arah === 'di bawah' ? $a->minimum : $a->maksimum)." {$a->satuan}.", '/iot/pantau?perangkat='.$p->id, "iot:{$p->id}:{$a->parameter}:".now()->format('YmdH'), 'bahaya');
                }
            }
        });
    }

    /** Rekap harian lalu penghapusan data mentah yang melewati masa simpan. Data yang belum direkap tidak pernah dihapus. */
    public function rekap(int $retensi): array
    {
        $db = DB::connection('operations');
        $akhir = now()->startOfDay();
        $rekap = $db->affectingStatement('insert into sensor_harian (village_id, perangkat_id, tanggal, parameter, rata, minimum, maksimum, jumlah_data, created_at, updated_at)
            select d.village_id, d.perangkat_id, date(d.waktu) tgl, d.parameter, avg(d.nilai), min(d.nilai), max(d.nilai), count(*), now(), now() from data_sensor d
            where d.waktu < ? and not exists (select 1 from sensor_harian h where h.perangkat_id = d.perangkat_id and h.parameter = d.parameter and h.tanggal = date(d.waktu))
            group by d.village_id, d.perangkat_id, tgl, d.parameter', [$akhir]);
        $hapus = 0;
        do {
            $n = $db->affectingStatement('delete from data_sensor where waktu < ? and exists (select 1 from sensor_harian h where h.perangkat_id = data_sensor.perangkat_id and h.parameter = data_sensor.parameter and h.tanggal = date(data_sensor.waktu)) limit 5000', [now()->subDays(max(1, $retensi))->startOfDay()]);
            $hapus += $n;
        } while ($n === 5000);

        return ['direkap' => $rekap, 'dihapus' => $hapus];
    }
}
