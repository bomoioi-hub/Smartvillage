<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('survei', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'survei_desa_fk')->restrictOnDelete();
            $t->string('judul', 190);
            $t->text('pengantar');
            $t->date('mulai');
            $t->date('sampai');
            $t->enum('status', ['draf', 'terbit', 'ditutup'])->default('draf');
            $t->boolean('hasil_publik')->default(0);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'survei_status_idx');
        });

        Schema::connection('operations')->create('pertanyaan_survei', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pertanyaan_survei_desa_fk')->restrictOnDelete();
            $t->foreignId('survei_id')->constrained('survei', 'id', 'pertanyaan_survei_survei_id_fk')->cascadeOnDelete();
            $t->integer('urutan')->default(1);
            $t->string('pertanyaan', 190);
            $t->enum('jenis', ['pilihan', 'skala', 'isian'])->default('pilihan');
            $t->text('pilihan')->nullable();
            $t->boolean('wajib')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('jawaban_survei', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'jawaban_survei_desa_fk')->restrictOnDelete();
            $t->foreignId('survei_id')->constrained('survei', 'id', 'jawaban_survei_survei_id_fk')->cascadeOnDelete();
            $t->json('isi');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('usulan_warga', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'usulan_warga_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190)->nullable();
            $t->string('judul', 190);
            $t->enum('bidang', ['pemerintahan', 'pembangunan', 'pembinaan', 'pemberdayaan', 'lingkungan', 'lainnya']);
            $t->text('uraian');
            $t->string('lokasi', 190)->nullable();
            $t->text('pengusul')->nullable();
            $t->text('kontak')->nullable();
            $t->integer('dukungan')->default(0);
            $t->enum('status', ['masuk', 'dipertimbangkan', 'diterima', 'tidak_dilanjutkan'])->default('masuk');
            $t->text('tanggapan')->nullable();
            $t->boolean('publik')->default(0);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'usulan_warga_nomor_unik');
            $t->index(['village_id', 'status'], 'usulan_warga_status_idx');
        });

        Schema::connection('operations')->create('musyawarah_desa', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'musyawarah_desa_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis', ['musyawarah_desa', 'musrenbang', 'musyawarah_dusun', 'lainnya']);
            $t->dateTime('waktu');
            $t->string('tempat', 190);
            $t->text('pokok_bahasan');
            $t->integer('hadir_laki')->nullable();
            $t->integer('hadir_perempuan')->nullable();
            $t->text('kesimpulan')->nullable();
            $t->foreignId('notulen_id')->nullable()->constrained('notulen', 'id', 'musyawarah_desa_notulen_id_fk')->restrictOnDelete();
            $t->boolean('publik')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'waktu'], 'musyawarah_desa_tanggal_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('musyawarah_desa');
        Schema::connection('operations')->dropIfExists('usulan_warga');
        Schema::connection('operations')->dropIfExists('jawaban_survei');
        Schema::connection('operations')->dropIfExists('pertanyaan_survei');
        Schema::connection('operations')->dropIfExists('survei');
    }
};
