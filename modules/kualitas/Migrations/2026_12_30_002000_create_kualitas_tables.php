<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('nilai_mutu', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'nilai_mutu_desa_fk')->restrictOnDelete();
            $t->enum('cakupan', ['individu', 'keluarga', 'rt', 'rw', 'dusun', 'desa']);
            $t->string('kunci', 190);
            $t->foreignId('penduduk_id')->nullable()->constrained('penduduk', 'id', 'nilai_mutu_penduduk_id_fk')->cascadeOnDelete();
            $t->string('periode', 190);
            $t->decimal('completeness', 14, 2)->nullable();
            $t->decimal('accuracy', 14, 2)->nullable();
            $t->decimal('consistency', 14, 2)->nullable();
            $t->decimal('uniqueness', 14, 2)->nullable();
            $t->decimal('validity', 14, 2)->nullable();
            $t->decimal('timeliness', 14, 2)->nullable();
            $t->decimal('skor', 14, 2)->nullable();
            $t->decimal('bobot_terukur', 14, 2)->nullable();
            $t->enum('kelas', ['sangat_baik', 'baik', 'cukup', 'kurang', 'kritis', 'belum_terverifikasi']);
            $t->integer('jumlah_data')->default(1);
            $t->dateTime('dihitung_pada');
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'dihitung_pada'], 'nilai_mutu_tanggal_idx');
        });

        Schema::connection('operations')->create('temuan_mutu', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'temuan_mutu_desa_fk')->restrictOnDelete();
            $t->foreignId('penduduk_id')->nullable()->constrained('penduduk', 'id', 'temuan_mutu_penduduk_id_fk')->cascadeOnDelete();
            $t->foreignId('keluarga_id')->nullable()->constrained('keluarga', 'id', 'temuan_mutu_keluarga_id_fk')->cascadeOnDelete();
            $t->string('aturan', 190);
            $t->string('jenis_kasus', 190);
            $t->enum('dimensi', ['completeness', 'accuracy', 'consistency', 'uniqueness', 'validity', 'timeliness']);
            $t->enum('tingkat', ['tinggi', 'sedang', 'rendah']);
            $t->string('pesan', 190);
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('dugaan_duplikat', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'dugaan_duplikat_desa_fk')->restrictOnDelete();
            $t->foreignId('penduduk_a_id')->constrained('penduduk', 'id', 'dugaan_duplikat_penduduk_a_id_fk')->cascadeOnDelete();
            $t->foreignId('penduduk_b_id')->constrained('penduduk', 'id', 'dugaan_duplikat_penduduk_b_id_fk')->cascadeOnDelete();
            $t->decimal('skor', 14, 2);
            $t->enum('kategori', ['identik', 'tinggi', 'sedang', 'rendah']);
            $t->json('rincian')->nullable();
            $t->enum('status', ['baru', 'diperiksa', 'bukan_duplikat', 'koreksi_diajukan', 'disetujui'])->default('baru');
            $t->text('catatan')->nullable();
            $t->string('diperiksa_oleh', 190)->nullable();
            $t->dateTime('diperiksa_pada')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'dugaan_duplikat_status_idx');
        });

        Schema::connection('operations')->create('kasus_data', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'kasus_data_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190);
            $t->enum('jenis', ['nik_tidak_valid', 'nik_duplikat', 'kk_bermasalah', 'data_tidak_lengkap', 'data_tidak_konsisten', 'kode_wilayah_tidak_valid', 'konflik_opensid', 'dokumen_tidak_lengkap', 'data_tidak_mutakhir', 'belum_diverifikasi', 'anomali_tanggal']);
            $t->enum('prioritas', ['rendah', 'sedang', 'tinggi', 'mendesak'])->default('sedang');
            $t->enum('status', ['open', 'assigned', 'in_review', 'waiting_for_evidence', 'proposed_correction', 'approved', 'rejected', 'resolved', 'closed'])->default('open');
            $t->text('uraian');
            $t->foreignId('penduduk_id')->nullable()->constrained('penduduk', 'id', 'kasus_data_penduduk_id_fk')->restrictOnDelete();
            $t->foreignId('duplikat_id')->nullable()->constrained('dugaan_duplikat', 'id', 'kasus_data_duplikat_id_fk')->restrictOnDelete();
            $t->integer('petugas_id')->nullable();
            $t->string('petugas', 190)->nullable();
            $t->date('tenggat')->nullable();
            $t->string('kolom_koreksi', 190)->nullable();
            $t->text('nilai_usulan')->nullable();
            $t->string('dasar_usulan', 190)->nullable();
            $t->enum('jalur_koreksi', ['lokal', 'opensid', 'dukcapil'])->nullable();
            $t->dateTime('selesai_pada')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'kasus_data_nomor_unik');
            $t->index(['village_id', 'status'], 'kasus_data_status_idx');
        });

        Schema::connection('operations')->create('riwayat_kasus', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'riwayat_kasus_desa_fk')->restrictOnDelete();
            $t->foreignId('kasus_id')->constrained('kasus_data', 'id', 'riwayat_kasus_kasus_id_fk')->cascadeOnDelete();
            $t->dateTime('waktu');
            $t->string('dari', 190)->nullable();
            $t->string('ke', 190);
            $t->string('oleh', 190)->nullable();
            $t->string('catatan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('bukti_kasus', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'bukti_kasus_desa_fk')->restrictOnDelete();
            $t->foreignId('kasus_id')->constrained('kasus_data', 'id', 'bukti_kasus_kasus_id_fk')->cascadeOnDelete();
            $t->string('nama', 190);
            $t->string('berkas', 190);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        // Batasan gabungan yang tidak dapat dinyatakan pada module.php.
        Schema::connection('operations')->table('nilai_mutu', fn (Blueprint $t) => $t->unique(['village_id', 'cakupan', 'kunci', 'periode'], 'nilai_mutu_acuan_unik'));
        Schema::connection('operations')->table('dugaan_duplikat', fn (Blueprint $t) => $t->unique(['penduduk_a_id', 'penduduk_b_id'], 'dugaan_duplikat_pasangan_unik'));
        Schema::connection('operations')->table('temuan_mutu', fn (Blueprint $t) => $t->index(['village_id', 'aturan'], 'temuan_mutu_aturan_idx'));
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('bukti_kasus');
        Schema::connection('operations')->dropIfExists('riwayat_kasus');
        Schema::connection('operations')->dropIfExists('kasus_data');
        Schema::connection('operations')->dropIfExists('dugaan_duplikat');
        Schema::connection('operations')->dropIfExists('temuan_mutu');
        Schema::connection('operations')->dropIfExists('nilai_mutu');
    }
};
