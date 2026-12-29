<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('kebutuhan_pangan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'kebutuhan_pangan_desa_fk')->restrictOnDelete();
            $t->foreignId('komoditas_id')->constrained('komoditas', 'id', 'kebutuhan_pangan_komoditas_id_fk')->restrictOnDelete();
            $t->integer('tahun');
            $t->integer('jumlah_penduduk');
            $t->decimal('konsumsi_kg_kapita_tahun', 14, 2);
            $t->string('sumber', 190);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('harga_pangan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'harga_pangan_desa_fk')->restrictOnDelete();
            $t->foreignId('komoditas_id')->constrained('komoditas', 'id', 'harga_pangan_komoditas_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->decimal('harga', 18, 2);
            $t->string('lokasi', 190);
            $t->string('sumber', 190);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'harga_pangan_tanggal_idx');
        });

        Schema::connection('operations')->create('distribusi_pangan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'distribusi_pangan_desa_fk')->restrictOnDelete();
            $t->foreignId('komoditas_id')->constrained('komoditas', 'id', 'distribusi_pangan_komoditas_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->enum('arah', ['masuk_desa', 'keluar_desa', 'bantuan_warga']);
            $t->decimal('jumlah_kg', 16, 3);
            $t->string('tujuan', 190);
            $t->string('keterangan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'distribusi_pangan_tanggal_idx');
        });

        Schema::connection('operations')->create('konsumsi_pangan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'konsumsi_pangan_desa_fk')->restrictOnDelete();
            $t->foreignId('komoditas_id')->constrained('komoditas', 'id', 'konsumsi_pangan_komoditas_id_fk')->restrictOnDelete();
            $t->date('periode');
            $t->decimal('jumlah_kg', 16, 3);
            $t->integer('jumlah_responden')->nullable();
            $t->string('metode', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'periode'], 'konsumsi_pangan_tanggal_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('konsumsi_pangan');
        Schema::connection('operations')->dropIfExists('distribusi_pangan');
        Schema::connection('operations')->dropIfExists('harga_pangan');
        Schema::connection('operations')->dropIfExists('kebutuhan_pangan');
    }
};
