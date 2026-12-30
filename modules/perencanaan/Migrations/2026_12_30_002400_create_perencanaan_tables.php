<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('village_recommendations', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'village_recommendations_desa_fk')->restrictOnDelete();
            $t->integer('tahun');
            $t->enum('asal', ['sdgs', 'indeks_desa', 'idm', 'kualitas_data', 'peringkat']);
            $t->string('masalah', 190);
            $t->string('indikator', 190);
            $t->string('nilai_kini', 190);
            $t->string('target', 190);
            $t->string('sumber', 190);
            $t->text('alasan');
            $t->enum('prioritas', ['tinggi', 'sedang', 'rendah']);
            $t->text('program');
            $t->string('target_tahunan', 190)->nullable();
            $t->string('anggaran', 190)->nullable();
            $t->enum('keyakinan', ['tinggi', 'sedang', 'rendah']);
            $t->string('perlu_verifikasi', 190);
            $t->string('metode', 190);
            $t->enum('status', ['usulan', 'diterima', 'ditunda', 'ditolak'])->default('usulan');
            $t->text('tanggapan')->nullable();
            $t->string('ditanggapi_oleh', 190)->nullable();
            $t->string('sidik', 190);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'village_recommendations_status_idx');
        });

        Schema::connection('operations')->create('village_scenarios', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'village_scenarios_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('metode', ['indeks_desa', 'idm', 'sdgs']);
            $t->integer('acuan_id');
            $t->integer('tahun_dasar');
            $t->integer('jangka_tahun')->default(3);
            $t->decimal('nilai_awal', 14, 4)->nullable();
            $t->decimal('nilai_akhir', 14, 4)->nullable();
            $t->string('status_awal', 190)->nullable();
            $t->string('status_akhir', 190)->nullable();
            $t->string('status_target', 190)->nullable();
            $t->decimal('anggaran', 18, 2)->default(0);
            $t->text('catatan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('village_scenario_details', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'village_scenario_details_desa_fk')->restrictOnDelete();
            $t->foreignId('scenario_id')->constrained('village_scenarios', 'id', 'village_scenario_details_scenario_id_fk')->cascadeOnDelete();
            $t->integer('indikator_id');
            $t->string('nama', 190);
            $t->decimal('nilai_awal', 14, 4)->nullable();
            $t->decimal('nilai_target', 14, 4);
            $t->decimal('dampak', 14, 4)->nullable();
            $t->string('program', 190)->nullable();
            $t->decimal('anggaran', 18, 2)->default(0);
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        // Batasan gabungan yang tidak dapat dinyatakan pada module.php.
        Schema::connection('operations')->table('village_recommendations', fn (Blueprint $t) => $t->unique(['village_id', 'sidik'], 'recommendations_sidik_unik'));
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('village_scenario_details');
        Schema::connection('operations')->dropIfExists('village_scenarios');
        Schema::connection('operations')->dropIfExists('village_recommendations');
    }
};
