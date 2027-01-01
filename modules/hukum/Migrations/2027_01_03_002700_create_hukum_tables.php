<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('regulasi', function (Blueprint $t) use ($master) {
            $t->id();
            $t->string('nama_singkat', 190);
            $t->enum('jenis', ['uud', 'uu_perppu', 'pp', 'perpres', 'perda_provinsi', 'perda_kabupaten', 'peraturan_menteri', 'peraturan_lembaga', 'peraturan_kepala_daerah', 'peraturan_desa', 'putusan_pengadilan']);
            $t->string('nomor', 190);
            $t->integer('tahun');
            $t->string('tentang', 190);
            $t->date('tanggal_berlaku')->nullable();
            $t->enum('status', ['berlaku', 'diubah', 'dicabut_sebagian', 'dicabut', 'belum_diperiksa'])->default('belum_diperiksa');
            $t->date('status_diperiksa_pada')->nullable();
            $t->string('sumber_url', 190);
            $t->text('catatan')->nullable();
            $t->integer('versi_teks')->default(0);
            $t->integer('jumlah_ketentuan')->default(0);
            $t->string('sidik_teks', 64)->nullable();
            $t->dateTime('teks_dimuat_pada')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['nama_singkat'], 'regulasi_nama_singkat_unik');
            $t->index(['status'], 'regulasi_status_idx');
        });

        Schema::connection('operations')->create('ketentuan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('regulasi_id')->constrained('regulasi', 'id', 'ketentuan_regulasi_id_fk')->cascadeOnDelete();
            $t->integer('versi');
            $t->integer('urutan');
            $t->string('bab', 190)->nullable();
            $t->string('pasal', 190);
            $t->string('ayat', 190)->nullable();
            $t->text('teks');
            $t->string('sidik', 64)->nullable();
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['regulasi_id', 'versi', 'urutan'], 'ketentuan_urut_idx');
        });

        Schema::connection('operations')->create('hubungan_regulasi', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('regulasi_id')->constrained('regulasi', 'id', 'hubungan_regulasi_regulasi_id_fk')->cascadeOnDelete();
            $t->enum('jenis', ['mengubah', 'mencabut', 'mencabut_sebagian', 'melaksanakan', 'menguji']);
            $t->foreignId('terhadap_id')->constrained('regulasi', 'id', 'hubungan_regulasi_terhadap_id_fk')->cascadeOnDelete();
            $t->string('pasal_dasar', 190)->nullable();
            $t->string('catatan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('naskah_hukum', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'naskah_hukum_desa_fk')->restrictOnDelete();
            $t->string('judul', 190);
            $t->enum('jenis', ['peraturan_desa', 'peraturan_bersama', 'peraturan_kepala_desa', 'keputusan_kepala_desa']);
            $t->foreignId('produk_hukum_id')->nullable()->constrained('produk_hukum', 'id', 'naskah_hukum_produk_hukum_id_fk')->restrictOnDelete();
            $t->text('teks');
            $t->enum('status', ['draf', 'diperiksa_sistem', 'selesai_ditinjau'])->default('draf');
            $t->dateTime('diperiksa_pada')->nullable();
            $t->text('cakupan_pembanding')->nullable();
            $t->string('peninjau', 190)->nullable();
            $t->dateTime('ditinjau_pada')->nullable();
            $t->text('catatan_peninjau')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'naskah_hukum_status_idx');
        });

        Schema::connection('operations')->create('temuan_hukum', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'temuan_hukum_desa_fk')->restrictOnDelete();
            $t->foreignId('naskah_hukum_id')->constrained('naskah_hukum', 'id', 'temuan_hukum_naskah_hukum_id_fk')->cascadeOnDelete();
            $t->string('bagian', 190);
            $t->text('kutipan')->nullable();
            $t->enum('kategori', ['potensi_konflik_vertikal', 'potensi_konflik_horizontal', 'potensi_kelebihan_kewenangan', 'tumpang_tindih', 'ketidakjelasan', 'struktur', 'rujukan']);
            $t->foreignId('ketentuan_id')->nullable()->constrained('ketentuan', 'id', 'temuan_hukum_ketentuan_id_fk')->restrictOnDelete();
            $t->text('uraian');
            $t->string('metode', 190);
            $t->decimal('kemiripan', 14, 4)->nullable();
            $t->enum('keyakinan', ['rendah', 'sedang', 'tinggi']);
            $t->enum('keputusan', ['belum', 'diterima', 'ditolak'])->default('belum');
            $t->text('catatan')->nullable();
            $t->integer('diputus_oleh')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('temuan_hukum');
        Schema::connection('operations')->dropIfExists('naskah_hukum');
        Schema::connection('operations')->dropIfExists('hubungan_regulasi');
        Schema::connection('operations')->dropIfExists('ketentuan');
        Schema::connection('operations')->dropIfExists('regulasi');
    }
};
