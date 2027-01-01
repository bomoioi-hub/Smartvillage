<?php

namespace Modules\Iot\Models;

use App\Modules\ModuleModel;

class Perangkat extends ModuleModel
{
    protected $table = 'perangkat';
    protected $hidden = ['token_hash'];
    protected $casts = [
        'interval_detik' => 'integer',
        'aktif' => 'boolean',
        'simulasi' => 'boolean',
        'terakhir_terlihat' => 'datetime',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function gudang() { return $this->belongsTo(\Modules\FoodStorage\Models\Gudang::class, 'gudang_id')->withTrashed(); }

    public function daftarAmbangSensor() { return $this->hasMany(\Modules\Iot\Models\AmbangSensor::class, 'perangkat_id'); }

    public function daftarPemeliharaanPerangkat() { return $this->hasMany(\Modules\Iot\Models\PemeliharaanPerangkat::class, 'perangkat_id'); }

    public function daftarDataSensor() { return $this->hasMany(\Modules\Iot\Models\DataSensor::class, 'perangkat_id'); }

    public function daftarSensorHarian() { return $this->hasMany(\Modules\Iot\Models\SensorHarian::class, 'perangkat_id'); }
}
