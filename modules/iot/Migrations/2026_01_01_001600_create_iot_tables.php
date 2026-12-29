<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('perangkat', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'perangkat_desa_fk')->restrictOnDelete();
            $t->string('device_id', 190);
            $t->string('nama', 190);
            $t->enum('jenis', ['suhu', 'kelembapan_udara', 'kelembapan_tanah', 'ketinggian_air', 'gudang', 'kualitas_air', 'lingkungan']);
            $t->foreignId('gudang_id')->nullable()->constrained('gudang', 'id', 'perangkat_gudang_id_fk')->restrictOnDelete();
            $t->string('token_hash', 64)->nullable();
            $t->integer('interval_detik')->default(300);
            $t->boolean('aktif')->default(1);
            $t->dateTime('terakhir_terlihat')->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'device_id'], 'perangkat_device_id_unik');
        });

        Schema::connection('operations')->create('ambang_sensor', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'ambang_sensor_desa_fk')->restrictOnDelete();
            $t->foreignId('perangkat_id')->constrained('perangkat', 'id', 'ambang_sensor_perangkat_id_fk')->cascadeOnDelete();
            $t->string('parameter', 190);
            $t->decimal('minimum', 14, 2)->nullable();
            $t->decimal('maksimum', 14, 2)->nullable();
            $t->string('satuan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('data_sensor', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'data_sensor_desa_fk')->restrictOnDelete();
            $t->foreignId('perangkat_id')->constrained('perangkat', 'id', 'data_sensor_perangkat_id_fk')->cascadeOnDelete();
            $t->dateTime('waktu');
            $t->string('parameter', 190);
            $t->decimal('nilai', 14, 4);
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'waktu'], 'data_sensor_tanggal_idx');
        });

        Schema::connection('operations')->create('sensor_harian', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'sensor_harian_desa_fk')->restrictOnDelete();
            $t->foreignId('perangkat_id')->constrained('perangkat', 'id', 'sensor_harian_perangkat_id_fk')->cascadeOnDelete();
            $t->date('tanggal');
            $t->string('parameter', 190);
            $t->decimal('rata', 14, 4);
            $t->decimal('minimum', 14, 4);
            $t->decimal('maksimum', 14, 4);
            $t->integer('jumlah_data');
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'sensor_harian_tanggal_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('sensor_harian');
        Schema::connection('operations')->dropIfExists('data_sensor');
        Schema::connection('operations')->dropIfExists('ambang_sensor');
        Schema::connection('operations')->dropIfExists('perangkat');
    }
};
