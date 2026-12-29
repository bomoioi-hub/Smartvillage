<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('proyek', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'proyek_desa_fk')->restrictOnDelete();
            $t->string('external_id', 190)->nullable();
            $t->string('nama', 190);
            $t->integer('tahun_anggaran');
            $t->enum('jenis', ['jalan', 'jembatan', 'irigasi', 'gedung', 'air_bersih', 'sanitasi', 'lainnya']);
            $t->string('sumber_dana', 190);
            $t->decimal('anggaran', 18, 2);
            $t->decimal('realisasi', 18, 2)->default(0);
            $t->string('pelaksana', 190)->nullable();
            $t->string('lokasi', 190)->nullable();
            $t->date('mulai')->nullable();
            $t->date('target_selesai')->nullable();
            $t->date('tanggal_selesai')->nullable();
            $t->decimal('progres_fisik', 14, 2)->default(0);
            $t->enum('status', ['perencanaan', 'berjalan', 'selesai', 'terhenti'])->default('perencanaan');
            $t->text('manfaat')->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'external_id'], 'proyek_ext_unik');
            $t->index(['village_id', 'mulai'], 'proyek_tanggal_idx');
            $t->index(['village_id', 'status'], 'proyek_status_idx');
        });

        Schema::connection('operations')->create('progres_proyek', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'progres_proyek_desa_fk')->restrictOnDelete();
            $t->foreignId('proyek_id')->constrained('proyek', 'id', 'progres_proyek_proyek_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->enum('tahap', ['sebelum', 'proses', 'sesudah']);
            $t->decimal('progres_fisik', 14, 2);
            $t->decimal('realisasi_dana', 18, 2);
            $t->string('foto', 190)->nullable();
            $t->text('catatan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'progres_proyek_tanggal_idx');
        });

        Schema::connection('operations')->create('pengawasan_proyek', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pengawasan_proyek_desa_fk')->restrictOnDelete();
            $t->foreignId('proyek_id')->constrained('proyek', 'id', 'pengawasan_proyek_proyek_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->string('pengawas', 190);
            $t->text('temuan');
            $t->text('rekomendasi')->nullable();
            $t->enum('status', ['terbuka', 'ditindaklanjuti', 'selesai'])->default('terbuka');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'pengawasan_proyek_tanggal_idx');
            $t->index(['village_id', 'status'], 'pengawasan_proyek_status_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('pengawasan_proyek');
        Schema::connection('operations')->dropIfExists('progres_proyek');
        Schema::connection('operations')->dropIfExists('proyek');
    }
};
