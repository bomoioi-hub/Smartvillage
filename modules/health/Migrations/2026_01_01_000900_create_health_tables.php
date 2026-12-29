<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('fasilitas_kesehatan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'fasilitas_kesehatan_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis', ['puskesmas', 'pustu', 'polindes', 'klinik', 'rumah_sakit']);
            $t->string('telepon', 190)->nullable();
            $t->string('alamat', 190)->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('ibu', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'ibu_desa_fk')->restrictOnDelete();
            $t->foreignId('posyandu_id')->constrained('posyandu', 'id', 'ibu_posyandu_id_fk')->restrictOnDelete();
            $t->text('nama');
            $t->text('nik')->nullable();
            $t->date('tanggal_lahir')->nullable();
            $t->enum('status', ['hamil', 'menyusui', 'selesai']);
            $t->date('hpht')->nullable();
            $t->date('perkiraan_lahir')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'ibu_status_idx');
        });

        Schema::connection('operations')->create('pemeriksaan_ibu', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pemeriksaan_ibu_desa_fk')->restrictOnDelete();
            $t->foreignId('ibu_id')->constrained('ibu', 'id', 'pemeriksaan_ibu_ibu_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->decimal('berat_kg', 14, 2)->nullable();
            $t->string('tekanan_darah', 190)->nullable();
            $t->decimal('lila_cm', 14, 2)->nullable();
            $t->decimal('tinggi_fundus_cm', 14, 2)->nullable();
            $t->integer('tablet_fe')->nullable();
            $t->text('catatan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'pemeriksaan_ibu_tanggal_idx');
        });

        Schema::connection('operations')->create('rujukan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'rujukan_desa_fk')->restrictOnDelete();
            $t->foreignId('balita_id')->nullable()->constrained('balita', 'id', 'rujukan_balita_id_fk')->restrictOnDelete();
            $t->foreignId('ibu_id')->nullable()->constrained('ibu', 'id', 'rujukan_ibu_id_fk')->restrictOnDelete();
            $t->foreignId('fasilitas_kesehatan_id')->constrained('fasilitas_kesehatan', 'id', 'rujukan_fasilitas_kesehatan_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->text('alasan');
            $t->enum('status', ['diajukan', 'diterima', 'selesai'])->default('diajukan');
            $t->text('hasil')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'rujukan_tanggal_idx');
            $t->index(['village_id', 'status'], 'rujukan_status_idx');
        });

        Schema::connection('operations')->create('intervensi', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'intervensi_desa_fk')->restrictOnDelete();
            $t->foreignId('balita_id')->constrained('balita', 'id', 'intervensi_balita_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->string('jenis', 190);
            $t->string('pelaksana', 190)->nullable();
            $t->text('hasil')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'intervensi_tanggal_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('intervensi');
        Schema::connection('operations')->dropIfExists('rujukan');
        Schema::connection('operations')->dropIfExists('pemeriksaan_ibu');
        Schema::connection('operations')->dropIfExists('ibu');
        Schema::connection('operations')->dropIfExists('fasilitas_kesehatan');
    }
};
