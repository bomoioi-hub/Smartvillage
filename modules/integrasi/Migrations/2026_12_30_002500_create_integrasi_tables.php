<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('data_source_references', function (Blueprint $t) use ($master) {
            $t->id();
            $t->string('nama', 190);
            $t->string('pemilik', 190);
            $t->string('regulasi', 190)->nullable();
            $t->string('url', 190);
            $t->date('diperiksa_pada');
            $t->text('catatan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('api_providers', function (Blueprint $t) use ($master) {
            $t->id();
            $t->string('kode', 190);
            $t->string('nama', 190);
            $t->string('pemilik', 190);
            $t->enum('adapter', ['bmkg', 'bps', 'json', 'berkas']);
            $t->string('base_url', 190)->nullable();
            $t->string('dokumentasi_url', 190)->nullable();
            $t->enum('ketersediaan', ['api_resmi_terverifikasi', 'memerlukan_api_key', 'memerlukan_kerja_sama', 'memerlukan_otorisasi', 'data_publik_tersedia', 'import_file', 'belum_tersedia', 'tidak_aktif']);
            $t->enum('autentikasi', ['tanpa', 'bearer', 'header', 'query', 'path'])->default('tanpa');
            $t->string('nama_parameter_kunci', 190)->nullable();
            $t->integer('timeout_detik')->default(15);
            $t->integer('batas_per_menit')->default(30);
            $t->integer('percobaan')->default(3);
            $t->integer('cache_menit')->default(60);
            $t->string('versi_data', 190)->nullable();
            $t->boolean('aktif')->default(0);
            $t->enum('status_layanan', ['belum_diuji', 'terhubung', 'gagal', 'diputus_sementara'])->default('belum_diuji');
            $t->dateTime('terakhir_diuji')->nullable();
            $t->string('pesan', 190)->nullable();
            $t->text('catatan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['kode'], 'api_providers_kode_unik');
        });

        Schema::connection('operations')->create('api_endpoints', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('provider_id')->constrained('api_providers', 'id', 'api_endpoints_provider_id_fk')->restrictOnDelete();
            $t->string('kode', 190);
            $t->string('nama', 190);
            $t->enum('metode_http', ['GET'])->default('GET');
            $t->string('jalur', 190);
            $t->enum('dataset', ['cuaca', 'statistik_bps', 'idm', 'indeks_desa', 'sdgs']);
            $t->string('jalur_data', 190)->nullable();
            $t->string('kolom_wajib', 190)->nullable();
            $t->boolean('aktif')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('api_credentials', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('provider_id')->constrained('api_providers', 'id', 'api_credentials_provider_id_fk')->cascadeOnDelete();
            $t->text('kunci');
            $t->string('petunjuk', 190);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('api_data_mappings', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('endpoint_id')->constrained('api_endpoints', 'id', 'api_data_mappings_endpoint_id_fk')->restrictOnDelete();
            $t->string('kolom_sumber', 190);
            $t->string('kolom_lokal', 190);
            $t->enum('transformasi', ['tanpa', 'angka', 'persen_ke_rasio', 'rasio_ke_persen', 'tanggal', 'huruf_kecil'])->default('tanpa');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('api_sync_jobs', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('endpoint_id')->constrained('api_endpoints', 'id', 'api_sync_jobs_endpoint_id_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jadwal', ['manual', 'per_12_jam', 'harian', 'mingguan', 'bulanan'])->default('manual');
            $t->enum('mode', ['incremental', 'penuh'])->default('incremental');
            $t->boolean('perlu_persetujuan')->default(1);
            $t->boolean('aktif')->default(0);
            $t->dateTime('berikutnya')->nullable();
            $t->dateTime('terakhir')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('api_sync_logs', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('job_id')->nullable()->constrained('api_sync_jobs', 'id', 'api_sync_logs_job_id_fk')->cascadeOnDelete();
            $t->foreignId('provider_id')->nullable()->constrained('api_providers', 'id', 'api_sync_logs_provider_id_fk')->cascadeOnDelete();
            $t->dateTime('mulai');
            $t->dateTime('selesai')->nullable();
            $t->enum('pemicu', ['manual', 'terjadwal', 'uji'])->default('manual');
            $t->enum('status', ['berjalan', 'berhasil', 'sebagian', 'gagal']);
            $t->integer('permintaan')->default(0);
            $t->integer('percobaan')->default(1);
            $t->integer('baru')->default(0);
            $t->integer('berubah')->default(0);
            $t->integer('tetap')->default(0);
            $t->integer('konflik')->default(0);
            $t->integer('tidak_valid')->default(0);
            $t->text('pesan')->nullable();
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['mulai'], 'api_sync_logs_tanggal_idx');
            $t->index(['status'], 'api_sync_logs_status_idx');
        });

        Schema::connection('operations')->create('api_import_batches', function (Blueprint $t) use ($master) {
            $t->id();
            $t->string('nama', 190);
            $t->enum('dataset', ['cuaca', 'statistik_bps', 'idm', 'indeks_desa', 'sdgs']);
            $t->enum('asal', ['berkas', 'api'])->default('berkas');
            $t->foreignId('log_id')->nullable()->constrained('api_sync_logs', 'id', 'api_import_batches_log_id_fk')->cascadeOnDelete();
            $t->string('sumber', 190);
            $t->integer('tahun')->nullable();
            $t->string('checksum', 64)->nullable();
            $t->enum('status', ['pratinjau', 'diterapkan', 'ditolak'])->default('pratinjau');
            $t->integer('jumlah')->default(0);
            $t->json('ringkasan')->nullable();
            $t->string('diputuskan_oleh', 190)->nullable();
            $t->dateTime('diputuskan_pada')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['status'], 'api_import_batches_status_idx');
        });

        Schema::connection('operations')->create('api_import_rows', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('batch_id')->constrained('api_import_batches', 'id', 'api_import_rows_batch_id_fk')->cascadeOnDelete();
            $t->integer('nomor');
            $t->string('kode_wilayah', 190)->nullable();
            $t->integer('desa_id')->nullable();
            $t->json('data')->nullable();
            $t->enum('tindakan', ['baru', 'berubah', 'tetap', 'konflik', 'tidak_valid']);
            $t->string('pesan', 190)->nullable();
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('api_data_conflicts', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('batch_id')->constrained('api_import_batches', 'id', 'api_data_conflicts_batch_id_fk')->cascadeOnDelete();
            $t->enum('dataset', ['cuaca', 'statistik_bps', 'idm', 'indeks_desa', 'sdgs']);
            $t->string('kode_wilayah', 190);
            $t->integer('desa_id');
            $t->json('data_lokal')->nullable();
            $t->json('data_sumber')->nullable();
            $t->enum('status', ['terbuka', 'pakai_sumber', 'pakai_lokal'])->default('terbuka');
            $t->string('diselesaikan_oleh', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['status'], 'api_data_conflicts_status_idx');
        });

        Schema::connection('operations')->create('data_eksternal', function (Blueprint $t) use ($master) {
            $t->id();
            $t->enum('dataset', ['cuaca', 'statistik_bps', 'idm', 'indeks_desa', 'sdgs']);
            $t->string('kode_wilayah', 190);
            $t->string('kunci', 190);
            $t->string('periode', 190)->nullable();
            $t->decimal('nilai', 14, 4)->nullable();
            $t->string('satuan', 190)->nullable();
            $t->json('isi')->nullable();
            $t->string('sumber', 190);
            $t->string('versi_data', 190)->nullable();
            $t->dateTime('diambil_pada');
            $t->string('checksum', 190);
            $t->enum('status_validasi', ['valid', 'tidak_valid'])->default('valid');
            $t->enum('status_verifikasi', ['belum', 'terverifikasi'])->default('belum');
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        // Batasan gabungan yang tidak dapat dinyatakan pada module.php.
        Schema::connection('operations')->table('api_endpoints', fn (Blueprint $t) => $t->unique(['provider_id', 'kode'], 'api_endpoints_kode_unik'));
        Schema::connection('operations')->table('api_data_mappings', fn (Blueprint $t) => $t->unique(['endpoint_id', 'kolom_lokal'], 'api_mappings_kolom_unik'));
        Schema::connection('operations')->table('api_import_rows', fn (Blueprint $t) => $t->index(['batch_id', 'tindakan'], 'api_import_rows_tindakan_idx'));
        Schema::connection('operations')->table('api_import_batches', fn (Blueprint $t) => $t->index(['checksum'], 'api_import_batches_checksum_idx'));
        Schema::connection('operations')->table('data_eksternal', fn (Blueprint $t) => $t->unique(['dataset', 'kode_wilayah', 'kunci'], 'data_eksternal_kunci_unik'));
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('data_eksternal');
        Schema::connection('operations')->dropIfExists('api_data_conflicts');
        Schema::connection('operations')->dropIfExists('api_import_rows');
        Schema::connection('operations')->dropIfExists('api_import_batches');
        Schema::connection('operations')->dropIfExists('api_sync_logs');
        Schema::connection('operations')->dropIfExists('api_sync_jobs');
        Schema::connection('operations')->dropIfExists('api_data_mappings');
        Schema::connection('operations')->dropIfExists('api_credentials');
        Schema::connection('operations')->dropIfExists('api_endpoints');
        Schema::connection('operations')->dropIfExists('api_providers');
        Schema::connection('operations')->dropIfExists('data_source_references');
    }
};
