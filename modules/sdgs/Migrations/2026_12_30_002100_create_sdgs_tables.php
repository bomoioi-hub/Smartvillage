<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('sdgs_indicator_versions', function (Blueprint $t) use ($master) {
            $t->id();
            $t->string('kode', 190);
            $t->string('nama', 190);
            $t->string('regulasi', 190);
            $t->string('sumber_url', 190)->nullable();
            $t->integer('tahun_mulai');
            $t->integer('tahun_akhir')->nullable();
            $t->text('metode');
            $t->text('catatan')->nullable();
            $t->boolean('terkunci')->default(0);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['kode'], 'sdgs_indicator_versions_kode_unik');
        });

        Schema::connection('operations')->create('sdgs_goals', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('versi_id')->constrained('sdgs_indicator_versions', 'id', 'sdgs_goals_versi_id_fk')->restrictOnDelete();
            $t->integer('nomor');
            $t->string('kode', 190);
            $t->string('nama', 190);
            $t->string('pilar', 190)->nullable();
            $t->string('ikon', 190)->default('flag');
            $t->text('deskripsi')->nullable();
            $t->decimal('bobot', 14, 4)->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('sdgs_indicators', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('goal_id')->constrained('sdgs_goals', 'id', 'sdgs_indicators_goal_id_fk')->restrictOnDelete();
            $t->string('kode', 190);
            $t->string('nama', 190);
            $t->string('subindikator', 190)->nullable();
            $t->string('satuan', 190);
            $t->enum('arah', ['naik', 'turun', 'ada']);
            $t->decimal('target', 14, 4);
            $t->decimal('batas_terburuk', 14, 4)->nullable();
            $t->decimal('bobot', 14, 4)->default(1);
            $t->text('rumus')->nullable();
            $t->string('sumber_data', 190)->nullable();
            $t->string('sumber_target', 190)->nullable();
            $t->string('pemetaan', 190)->nullable();
            $t->boolean('aktif')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('sdgs_assessments', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'sdgs_assessments_desa_fk')->restrictOnDelete();
            $t->foreignId('versi_id')->constrained('sdgs_indicator_versions', 'id', 'sdgs_assessments_versi_id_fk')->restrictOnDelete();
            $t->integer('tahun');
            $t->enum('jenis', ['resmi', 'internal', 'simulasi'])->default('internal');
            $t->enum('status', ['draf', 'menunggu_verifikasi', 'perlu_perbaikan', 'terverifikasi', 'ditolak'])->default('draf');
            $t->decimal('skor', 14, 4)->nullable();
            $t->decimal('cakupan', 14, 2)->default(0);
            $t->boolean('final')->default(0);
            $t->string('sumber', 190);
            $t->dateTime('dihitung_pada')->nullable();
            $t->text('catatan')->nullable();
            $t->string('kunci_impor', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'sdgs_assessments_status_idx');
        });

        Schema::connection('operations')->create('sdgs_assessment_details', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'sdgs_assessment_details_desa_fk')->restrictOnDelete();
            $t->foreignId('assessment_id')->constrained('sdgs_assessments', 'id', 'sdgs_assessment_details_assessment_id_fk')->cascadeOnDelete();
            $t->foreignId('indicator_id')->constrained('sdgs_indicators', 'id', 'sdgs_assessment_details_indicator_id_fk')->restrictOnDelete();
            $t->decimal('nilai', 14, 4)->nullable();
            $t->decimal('target', 14, 4)->default(0);
            $t->decimal('skor', 14, 4)->nullable();
            $t->boolean('tidak_berlaku')->default(0);
            $t->string('sumber', 190)->nullable();
            $t->string('periode_data', 190)->nullable();
            $t->enum('metode', ['manual', 'impor', 'otomatis'])->default('manual');
            $t->string('catatan', 190)->nullable();
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('sdgs_scores', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'sdgs_scores_desa_fk')->restrictOnDelete();
            $t->foreignId('assessment_id')->constrained('sdgs_assessments', 'id', 'sdgs_scores_assessment_id_fk')->cascadeOnDelete();
            $t->foreignId('goal_id')->constrained('sdgs_goals', 'id', 'sdgs_scores_goal_id_fk')->restrictOnDelete();
            $t->decimal('skor', 14, 4)->nullable();
            $t->decimal('cakupan', 14, 2)->default(0);
            $t->integer('terisi')->default(0);
            $t->integer('total')->default(0);
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('sdgs_targets', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'sdgs_targets_desa_fk')->restrictOnDelete();
            $t->foreignId('indicator_id')->constrained('sdgs_indicators', 'id', 'sdgs_targets_indicator_id_fk')->restrictOnDelete();
            $t->integer('tahun');
            $t->decimal('target', 14, 4);
            $t->string('dasar', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('sdgs_evidence', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'sdgs_evidence_desa_fk')->restrictOnDelete();
            $t->foreignId('assessment_id')->constrained('sdgs_assessments', 'id', 'sdgs_evidence_assessment_id_fk')->cascadeOnDelete();
            $t->foreignId('indicator_id')->constrained('sdgs_indicators', 'id', 'sdgs_evidence_indicator_id_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->string('berkas', 190);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('sdgs_verifications', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'sdgs_verifications_desa_fk')->restrictOnDelete();
            $t->foreignId('assessment_id')->constrained('sdgs_assessments', 'id', 'sdgs_verifications_assessment_id_fk')->cascadeOnDelete();
            $t->dateTime('waktu');
            $t->enum('keputusan', ['draf', 'menunggu_verifikasi', 'perlu_perbaikan', 'terverifikasi', 'ditolak']);
            $t->decimal('skor', 14, 4)->nullable();
            $t->string('oleh', 190)->nullable();
            $t->string('catatan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        // Batasan gabungan yang tidak dapat dinyatakan pada module.php.
        Schema::connection('operations')->table('sdgs_goals', fn (Blueprint $t) => $t->unique(['versi_id', 'nomor'], 'sdgs_goals_nomor_unik'));
        Schema::connection('operations')->table('sdgs_indicators', fn (Blueprint $t) => $t->unique(['goal_id', 'kode'], 'sdgs_indicators_kode_unik'));
        Schema::connection('operations')->table('sdgs_assessments', fn (Blueprint $t) => $t->unique(['village_id', 'versi_id', 'tahun', 'jenis'], 'sdgs_assessments_periode_unik'));
        Schema::connection('operations')->table('sdgs_assessment_details', fn (Blueprint $t) => $t->unique(['assessment_id', 'indicator_id'], 'sdgs_details_indikator_unik'));
        Schema::connection('operations')->table('sdgs_scores', fn (Blueprint $t) => $t->unique(['assessment_id', 'goal_id'], 'sdgs_scores_tujuan_unik'));
        Schema::connection('operations')->table('sdgs_targets', fn (Blueprint $t) => $t->unique(['village_id', 'indicator_id', 'tahun'], 'sdgs_targets_tahun_unik'));
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('sdgs_verifications');
        Schema::connection('operations')->dropIfExists('sdgs_evidence');
        Schema::connection('operations')->dropIfExists('sdgs_targets');
        Schema::connection('operations')->dropIfExists('sdgs_scores');
        Schema::connection('operations')->dropIfExists('sdgs_assessment_details');
        Schema::connection('operations')->dropIfExists('sdgs_assessments');
        Schema::connection('operations')->dropIfExists('sdgs_indicators');
        Schema::connection('operations')->dropIfExists('sdgs_goals');
        Schema::connection('operations')->dropIfExists('sdgs_indicator_versions');
    }
};
