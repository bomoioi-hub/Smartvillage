<?php

namespace Modules\Iot\Http;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Support\Tenancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Iot\Models\AmbangSensor;
use Modules\Iot\Models\DataSensor;
use Modules\Iot\Models\Perangkat;
use Modules\Iot\Models\SensorHarian;
use Modules\Iot\Services\SensorService;

class IotController extends Controller
{
    public function __construct(private SensorService $s, private Tenancy $t) {}

    public static function daring(Perangkat $p): bool { return $p->terakhir_terlihat && $p->terakhir_terlihat->gt(now()->subSeconds(max(120, $p->interval_detik * 3))); }

    public function pantau(Request $r)
    {
        $this->izin('iot.perangkat.lihat');
        $semua = Perangkat::with('gudang', 'village')->orderBy('nama')->get()->each(fn ($p) => $p->daring = self::daring($p));
        $pilih = $semua->firstWhere('id', (int) $r->input('perangkat')) ?? $semua->first();

        return view('iot::pantau', ['semua' => $semua, 'pilih' => $pilih, 'ambang' => $pilih ? AmbangSensor::where('perangkat_id', $pilih->id)->get()->keyBy('parameter') : collect()]);
    }

    public function data(Request $r, int $id)
    {
        $this->izin('iot.data_sensor.lihat');
        $p = Perangkat::findOrFail($id);
        $rentang = $r->validate(['rentang' => 'nullable|in:jam,hari,minggu,riwayat'])['rentang'] ?? 'hari';
        if ($rentang === 'riwayat') {
            $d = SensorHarian::where('perangkat_id', $id)->orderBy('tanggal')->limit(3000)->get()->groupBy('parameter')->map(fn ($g) => $g->map(fn ($x) => [$x->tanggal->toDateString(), $x->rata]));
        } else {
            $sejak = ['jam' => now()->subHour(), 'hari' => now()->subDay(), 'minggu' => now()->subWeek()][$rentang];
            $d = DataSensor::where('perangkat_id', $id)->where('waktu', '>=', $sejak)->orderByDesc('waktu')->limit(6000)->get(['waktu', 'parameter', 'nilai'])->reverse()->groupBy('parameter')->map(fn ($g) => $g->values()->map(fn ($x) => [$x->waktu->format('Y-m-d H:i:s'), $x->nilai]));
        }

        return response()->json(['daring' => self::daring($p), 'terakhir' => $p->terakhir_terlihat?->format('Y-m-d H:i:s'), 'seri' => $d]);
    }

    public function token(int $id, AuditService $audit)
    {
        $this->izin('iot.perangkat.setujui');
        $p = Perangkat::findOrFail($id);
        $token = $this->t->runAs($p->village_id, fn () => $this->s->terbitkanToken($p));
        $audit->catat('terbitkan_token', 'iot.perangkat', $id, null, $p->village_id);

        return back()->with('token_perangkat', $token)->with('sukses', 'Token baru diterbitkan. Token lama tidak berlaku lagi.');
    }

    /** Titik masuk telemetri untuk ESP32, Arduino, jembatan MQTT, dan simulator. */
    public function telemetri(Request $r)
    {
        $p = $this->s->autentikasi((string) $r->header('X-Device-Id'), (string) $r->header('X-Device-Token'));
        if (! $p) {
            return response()->json(['message' => 'Device ID atau token tidak sah.'], 401);
        }
        abort_unless(app(\App\Modules\ModuleManager::class)->enabled('iot', $p->village_id), 403, 'Modul IoT tidak aktif.');
        $d = $r->validate(['data' => 'required|array', 'waktu' => 'nullable|date', 'firmware' => ['nullable', 'string', 'max:40', 'regex:/^[A-Za-z0-9._+-]+$/']]);
        if (($d['firmware'] ?? null) && $d['firmware'] !== $p->versi_firmware) {
            DB::connection('operations')->table('perangkat')->where('id', $p->id)->update(['versi_firmware' => $d['firmware']]);
        }

        return response()->json(['diterima' => $this->s->terima($p, $d['data'], $d['waktu'] ?? null), 'waktu_server' => now()->toIso8601String(), 'interval_detik' => $p->interval_detik], 201);
    }
}
