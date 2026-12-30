<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('village_index_types', function (Blueprint $t) use ($master) {
            $t->id();
            $t->string('kode', 190);
            $t->string('nama', 190);
            $t->text('keterangan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['kode'], 'village_index_types_kode_unik');
        });

        Schema::connection('operations')->create('village_index_versions', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('type_id')->constrained('village_index_types', 'id', 'village_index_versions_type_id_fk')->restrictOnDelete();
            $t->string('kode', 190);
            $t->string('nama', 190);
            $t->string('regulasi', 190);
            $t->string('sumber_url', 190)->nullable();
            $t->integer('tahun_mulai');
            $t->integer('tahun_akhir')->nullable();
            $t->text('rumus');
            $t->decimal('skala_maks', 14, 4);
            $t->json('ambang')->nullable();
            $t->boolean('terkunci')->default(0);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['kode'], 'village_index_versions_kode_unik');
        });

        Schema::connection('operations')->create('village_index_dimensions', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('version_id')->constrained('village_index_versions', 'id', 'village_index_dimensions_version_id_fk')->restrictOnDelete();
            $t->integer('urutan');
            $t->string('kode', 190);
            $t->string('nama', 190);
            $t->decimal('skor_maks', 14, 4);
            $t->decimal('bobot', 14, 4)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('village_index_indicators', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('dimension_id')->constrained('village_index_dimensions', 'id', 'village_index_indicators_dimension_id_fk')->restrictOnDelete();
            $t->integer('urutan');
            $t->string('subdimensi', 190)->nullable();
            $t->string('indikator', 190);
            $t->text('pertanyaan');
            $t->json('opsi')->nullable();
            $t->decimal('skor_maks', 14, 4)->default(5);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('village_index_assessments', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'village_index_assessments_desa_fk')->restrictOnDelete();
            $t->foreignId('version_id')->constrained('village_index_versions', 'id', 'village_index_assessments_version_id_fk')->restrictOnDelete();
            $t->integer('tahun');
            $t->enum('jenis', ['resmi', 'internal', 'simulasi'])->default('internal');
            $t->decimal('nilai', 14, 4)->nullable();
            $t->enum('status_desa', ['mandiri', 'maju', 'berkembang', 'tertinggal', 'sangat_tertinggal', 'belum_dihitung'])->default('belum_dihitung');
            $t->enum('status', ['draf', 'menunggu_verifikasi', 'perlu_perbaikan', 'terverifikasi', 'ditolak'])->default('draf');
            $t->decimal('cakupan', 14, 2)->default(0);
            $t->string('sumber', 190);
            $t->json('salinan_metode')->nullable();
            $t->dateTime('dihitung_pada')->nullable();
            $t->text('catatan')->nullable();
            $t->string('kunci_impor', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'village_index_assessments_status_idx');
        });

        Schema::connection('operations')->create('village_index_scores', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'village_index_scores_desa_fk')->restrictOnDelete();
            $t->foreignId('assessment_id')->constrained('village_index_assessments', 'id', 'village_index_scores_assessment_id_fk')->cascadeOnDelete();
            $t->foreignId('dimension_id')->constrained('village_index_dimensions', 'id', 'village_index_scores_dimension_id_fk')->restrictOnDelete();
            $t->foreignId('indicator_id')->nullable()->constrained('village_index_indicators', 'id', 'village_index_scores_indicator_id_fk')->restrictOnDelete();
            $t->decimal('skor', 14, 4)->nullable();
            $t->decimal('nilai', 14, 4)->nullable();
            $t->string('sumber', 190)->nullable();
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('village_index_history', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'village_index_history_desa_fk')->restrictOnDelete();
            $t->foreignId('assessment_id')->constrained('village_index_assessments', 'id', 'village_index_history_assessment_id_fk')->cascadeOnDelete();
            $t->dateTime('waktu');
            $t->string('keputusan', 190);
            $t->decimal('nilai', 14, 4)->nullable();
            $t->enum('status_desa', ['mandiri', 'maju', 'berkembang', 'tertinggal', 'sangat_tertinggal', 'belum_dihitung'])->nullable();
            $t->string('oleh', 190)->nullable();
            $t->string('catatan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        // Batasan gabungan yang tidak dapat dinyatakan pada module.php.
        Schema::connection('operations')->table('village_index_dimensions', fn (Blueprint $t) => $t->unique(['version_id', 'kode'], 'index_dimensions_kode_unik'));
        Schema::connection('operations')->table('village_index_indicators', fn (Blueprint $t) => $t->unique(['dimension_id', 'urutan'], 'index_indicators_urutan_unik'));
        Schema::connection('operations')->table('village_index_assessments', fn (Blueprint $t) => $t->unique(['village_id', 'version_id', 'tahun', 'jenis'], 'index_assessments_periode_unik'));
        Schema::connection('operations')->table('village_index_scores', fn (Blueprint $t) => $t->unique(['assessment_id', 'dimension_id', 'indicator_id'], 'index_scores_unik'));
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('village_index_history');
        Schema::connection('operations')->dropIfExists('village_index_scores');
        Schema::connection('operations')->dropIfExists('village_index_assessments');
        Schema::connection('operations')->dropIfExists('village_index_indicators');
        Schema::connection('operations')->dropIfExists('village_index_dimensions');
        Schema::connection('operations')->dropIfExists('village_index_versions');
        Schema::connection('operations')->dropIfExists('village_index_types');
    }
};
