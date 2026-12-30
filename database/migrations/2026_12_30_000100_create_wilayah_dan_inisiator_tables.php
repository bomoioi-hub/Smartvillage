<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** v1.2.0: versi referensi wilayah, staging impor, riwayat perubahan, registrasi desa, dan profil inisiator. Hanya menambah. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('region_versions', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 60)->unique();
            $t->string('nama', 190);
            $t->string('regulasi', 190);
            $t->string('sumber_url')->nullable();
            $t->string('checksum', 64)->nullable();
            $t->unsignedInteger('jumlah')->default(0);
            $t->json('rincian')->nullable();
            $t->string('catatan', 500)->nullable();
            $t->foreignId('disetujui_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('diterapkan_pada')->nullable();
            $t->timestamps();
        });
        Schema::table('regions', function (Blueprint $t) {
            $t->enum('kind', ['provinsi', 'kabupaten', 'kota', 'kecamatan', 'desa', 'kelurahan', 'desa_adat', 'dusun', 'rw', 'rt'])->nullable()->after('level');
            $t->string('bps_code', 20)->nullable()->after('code')->index()->comment('Kode BPS berbeda dari kode Kemendagri');
            $t->boolean('active')->default(true)->after('name');
            $t->foreignId('version_id')->nullable()->after('active')->constrained('region_versions')->nullOnDelete();
            $t->index('name');
        });
        DB::table('regions')->update(['kind' => DB::raw("case when level = 'kabupaten' and name like 'Kota %' then 'kota' else level end")]);
        Schema::create('region_import_batches', function (Blueprint $t) {
            $t->id();
            $t->foreignId('version_id')->constrained('region_versions')->cascadeOnDelete();
            $t->enum('lingkup', ['penuh', 'sebagian'])->default('sebagian');
            $t->enum('status', ['pratinjau', 'diterapkan', 'ditolak'])->default('pratinjau');
            $t->json('ringkasan')->nullable();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('diputuskan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('diputuskan_pada')->nullable();
            $t->timestamps();
        });
        Schema::create('region_import_rows', function (Blueprint $t) {
            $t->id();
            $t->foreignId('batch_id')->constrained('region_import_batches')->cascadeOnDelete();
            $t->string('code', 30);
            $t->string('name', 120);
            $t->string('kind', 20)->nullable();
            $t->string('bps_code', 20)->nullable();
            $t->enum('tindakan', ['baru', 'ubah_nama', 'ubah_kode', 'nonaktif', 'tetap', 'tidak_valid', 'duplikat']);
            $t->unsignedBigInteger('region_id')->nullable();
            $t->string('lama', 190)->nullable();
            $t->string('pesan', 190)->nullable();
            $t->index(['batch_id', 'tindakan']);
        });
        Schema::create('region_changes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('region_id')->constrained('regions')->restrictOnDelete();
            $t->enum('jenis', ['baru', 'ganti_nama', 'ganti_kode', 'pemekaran', 'penggabungan', 'nonaktif', 'aktif', 'kode_bps']);
            $t->string('dari', 190)->nullable();
            $t->string('ke', 190)->nullable();
            $t->foreignId('terkait_id')->nullable()->constrained('regions')->restrictOnDelete();
            $t->foreignId('version_id')->nullable()->constrained('region_versions')->nullOnDelete();
            $t->string('dasar', 190)->nullable();
            $t->date('tanggal');
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
            $t->index(['jenis', 'tanggal']);
        });
        Schema::create('village_registrations', function (Blueprint $t) {
            $t->id();
            $t->string('nomor', 30)->unique();
            $t->foreignId('region_id')->constrained('regions')->restrictOnDelete();
            $t->string('bps_code', 20)->nullable();
            $t->string('head_name', 120)->nullable();
            $t->string('address')->nullable();
            $t->string('email', 120)->nullable();
            $t->string('phone', 40)->nullable();
            $t->string('dokumen')->nullable();
            $t->enum('status', ['draft', 'menunggu_verifikasi', 'perlu_perbaikan', 'disetujui', 'ditolak', 'nonaktif'])->default('draft')->index();
            $t->string('catatan', 500)->nullable();
            // Kolom unik ini terisi hanya selama pengajuan masih berlaku, sehingga satu wilayah tidak dapat diajukan dua kali.
            $t->unsignedBigInteger('kunci_aktif')->nullable()->unique();
            $t->foreignId('village_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });
        Schema::create('village_registration_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('registration_id')->constrained('village_registrations')->cascadeOnDelete();
            $t->string('dari', 30)->nullable();
            $t->string('ke', 30);
            $t->string('catatan', 500)->nullable();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });
        Schema::create('initiators', function (Blueprint $t) {
            $t->id();
            $t->unsignedTinyInteger('urutan')->default(1);
            $t->string('gelar_depan', 60)->nullable();
            $t->string('nama', 120);
            $t->string('gelar_belakang', 80)->nullable();
            $t->string('foto')->nullable();
            $t->string('institusi', 160);
            $t->string('keahlian', 190)->nullable();
            $t->text('biografi')->nullable();
            $t->text('publikasi')->nullable();
            $t->json('tautan')->nullable();
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });
        // Data individu OpenSID hanya dibaca bila desa mencatat dasar otorisasinya.
        Schema::table('opensid_koneksi', function (Blueprint $t) {
            $t->boolean('izin_individu')->default(false);
            $t->string('dasar_individu', 190)->nullable();
            $t->string('kode_desa', 20)->nullable()->comment('Kode desa menurut OpenSID, untuk dicocokkan dengan kode Kemendagri');
        });
    }

    public function down(): void
    {
        Schema::table('opensid_koneksi', fn (Blueprint $t) => $t->dropColumn(['izin_individu', 'dasar_individu', 'kode_desa']));
        foreach (['initiators', 'village_registration_logs', 'village_registrations', 'region_changes', 'region_import_rows', 'region_import_batches'] as $x) {
            Schema::dropIfExists($x);
        }
        Schema::table('regions', function (Blueprint $t) {
            $t->dropConstrainedForeignId('version_id');
            $t->dropIndex(['name']);
            $t->dropColumn(['kind', 'bps_code', 'active']);
        });
        Schema::dropIfExists('region_versions');
    }
};
