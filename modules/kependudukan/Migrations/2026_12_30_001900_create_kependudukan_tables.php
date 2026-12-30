<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('keluarga', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'keluarga_desa_fk')->restrictOnDelete();
            $t->text('no_kk');
            $t->string('no_kk_hash', 64)->nullable();
            $t->string('kepala_keluarga', 190);
            $t->text('alamat')->nullable();
            $t->string('dusun', 190)->nullable();
            $t->string('rw', 190)->nullable();
            $t->string('rt', 190)->nullable();
            $t->string('kode_pos', 190)->nullable();
            $t->enum('status', ['aktif', 'pindah', 'bubar'])->default('aktif');
            $t->enum('status_kesejahteraan', ['miskin', 'rentan', 'tidak_miskin', 'belum_didata'])->default('belum_didata');
            $t->string('sumber_kesejahteraan', 190)->nullable();
            $t->enum('penerima_bansos', ['ya', 'tidak', 'belum_didata'])->default('belum_didata');
            $t->enum('air_minum_layak', ['ya', 'tidak', 'belum_didata'])->default('belum_didata');
            $t->enum('sanitasi_layak', ['ya', 'tidak', 'belum_didata'])->default('belum_didata');
            $t->enum('listrik', ['ya', 'tidak', 'belum_didata'])->default('belum_didata');
            $t->string('external_id', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'no_kk_hash'], 'keluarga_no_kk_hash_unik');
            $t->unique(['village_id', 'external_id'], 'keluarga_ext_unik');
            $t->index(['village_id', 'status'], 'keluarga_status_idx');
        });

        Schema::connection('operations')->create('penduduk', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'penduduk_desa_fk')->restrictOnDelete();
            $t->text('nik')->nullable();
            $t->string('nik_hash', 64)->nullable()->index();
            $t->string('nama', 190);
            $t->enum('jenis_kelamin', ['L', 'P']);
            $t->string('tempat_lahir', 190)->nullable();
            $t->date('tanggal_lahir')->nullable();
            $t->enum('agama', ['islam', 'kristen', 'katolik', 'hindu', 'buddha', 'khonghucu', 'kepercayaan'])->nullable();
            $t->enum('status_perkawinan', ['belum_kawin', 'kawin', 'cerai_hidup', 'cerai_mati'])->nullable();
            $t->enum('kewarganegaraan', ['WNI', 'WNA'])->default('WNI');
            $t->enum('golongan_darah', ['A', 'B', 'AB', 'O', 'tidak_tahu'])->nullable();
            $t->string('foto', 190)->nullable();
            $t->foreignId('keluarga_id')->nullable()->constrained('keluarga', 'id', 'penduduk_keluarga_id_fk')->restrictOnDelete();
            $t->enum('hubungan_keluarga', ['kepala_keluarga', 'suami', 'istri', 'anak', 'menantu', 'cucu', 'orang_tua', 'mertua', 'famili_lain', 'pembantu', 'lainnya'])->nullable();
            $t->string('nama_ayah', 190)->nullable();
            $t->string('nama_ibu', 190)->nullable();
            $t->string('nama_pasangan', 190)->nullable();
            $t->string('dusun', 190)->nullable();
            $t->string('lingkungan', 190)->nullable();
            $t->string('rw', 190)->nullable();
            $t->string('rt', 190)->nullable();
            $t->text('alamat')->nullable();
            $t->string('kode_pos', 190)->nullable();
            $t->enum('status_domisili', ['sesuai_kk', 'berbeda_dengan_kk', 'merantau'])->nullable();
            $t->enum('pendidikan_terakhir', ['tidak_sekolah', 'belum_tamat_sd', 'sd_sederajat', 'smp_sederajat', 'sma_sederajat', 'diploma_1_2', 'diploma_3', 'sarjana', 'magister', 'doktor'])->nullable();
            $t->enum('pendidikan_sedang', ['tidak_sedang_sekolah', 'paud', 'sd', 'smp', 'sma', 'pendidikan_tinggi'])->nullable();
            $t->string('pekerjaan', 190)->nullable();
            $t->enum('status_pekerjaan', ['bekerja', 'mencari_kerja', 'sekolah', 'mengurus_rumah_tangga', 'pensiun', 'tidak_bekerja'])->nullable();
            $t->enum('bidang_pekerjaan', ['pertanian', 'perikanan', 'perdagangan', 'industri', 'jasa', 'pemerintahan', 'konstruksi', 'lainnya'])->nullable();
            $t->enum('status_usaha', ['tidak_ada', 'milik_sendiri', 'usaha_keluarga', 'kelompok'])->nullable();
            $t->string('jenis_usaha', 190)->nullable();
            $t->string('keterampilan', 190)->nullable();
            $t->enum('jaminan_kesehatan', ['bpjs_kesehatan', 'asuransi_lain', 'tidak_ada'])->nullable();
            $t->enum('status_penduduk', ['tetap', 'sementara', 'datang', 'pindah', 'meninggal'])->default('tetap');
            $t->date('tanggal_perubahan')->nullable();
            $t->string('dasar_perubahan', 190)->nullable();
            $t->enum('status_verifikasi', ['belum', 'terverifikasi_dokumen', 'terverifikasi_sumber', 'perlu_perbaikan'])->default('belum');
            $t->dateTime('diverifikasi_pada')->nullable();
            $t->string('telepon', 190)->nullable();
            $t->string('whatsapp', 190)->nullable();
            $t->string('email', 190)->nullable();
            $t->string('external_id', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nik_hash'], 'penduduk_nik_hash_unik');
            $t->unique(['village_id', 'external_id'], 'penduduk_ext_unik');
        });

        Schema::connection('operations')->create('dokumen_penduduk', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'dokumen_penduduk_desa_fk')->restrictOnDelete();
            $t->foreignId('penduduk_id')->constrained('penduduk', 'id', 'dokumen_penduduk_penduduk_id_fk')->restrictOnDelete();
            $t->enum('jenis', ['ktp', 'kk', 'akta_kelahiran', 'akta_perkawinan', 'akta_kematian', 'surat_pindah', 'pendukung']);
            $t->text('nomor')->nullable();
            $t->date('tanggal_terbit')->nullable();
            $t->string('berkas', 190)->nullable();
            $t->date('simpan_sampai')->nullable();
            $t->enum('status_verifikasi', ['belum', 'sesuai', 'tidak_sesuai'])->default('belum');
            $t->text('catatan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('riwayat_penduduk', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'riwayat_penduduk_desa_fk')->restrictOnDelete();
            $t->foreignId('penduduk_id')->constrained('penduduk', 'id', 'riwayat_penduduk_penduduk_id_fk')->cascadeOnDelete();
            $t->date('tanggal');
            $t->enum('jenis', ['tetap', 'sementara', 'datang', 'pindah', 'meninggal', 'verifikasi', 'koreksi']);
            $t->string('dasar', 190)->nullable();
            $t->string('keterangan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'riwayat_penduduk_tanggal_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('riwayat_penduduk');
        Schema::connection('operations')->dropIfExists('dokumen_penduduk');
        Schema::connection('operations')->dropIfExists('penduduk');
        Schema::connection('operations')->dropIfExists('keluarga');
    }
};
