<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('aparatur', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'aparatur_desa_fk')->restrictOnDelete();
            $t->string('external_id', 190)->nullable();
            $t->string('nama', 190);
            $t->string('jabatan', 190)->nullable();
            $t->string('nomor_sk', 190)->nullable();
            $t->string('masa_jabatan', 190)->nullable();
            $t->boolean('aktif')->default(1);
            $t->integer('urutan')->default(0);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'external_id'], 'aparatur_ext_unik');
        });

        Schema::connection('operations')->create('statistik_penduduk', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'statistik_penduduk_desa_fk')->restrictOnDelete();
            $t->enum('kelompok', ['ringkasan', 'jenis_kelamin', 'umur', 'dusun', 'agama', 'pendidikan', 'pekerjaan']);
            $t->string('kunci', 190);
            $t->string('label', 190);
            $t->integer('laki')->default(0);
            $t->integer('perempuan')->default(0);
            $t->integer('jumlah')->default(0);
            $t->date('per_tanggal');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('layanan_surat', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'layanan_surat_desa_fk')->restrictOnDelete();
            $t->string('external_id', 190)->nullable();
            $t->date('tanggal');
            $t->string('jenis_surat', 190);
            $t->string('nomor_surat', 190)->nullable();
            $t->string('penandatangan', 190)->nullable();
            $t->enum('status', ['konsep', 'verifikasi', 'selesai', 'ditolak']);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'external_id'], 'layanan_surat_ext_unik');
            $t->index(['village_id', 'tanggal'], 'layanan_surat_tanggal_idx');
            $t->index(['village_id', 'status'], 'layanan_surat_status_idx');
        });

        Schema::connection('operations')->create('permohonan_surat', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'permohonan_surat_desa_fk')->restrictOnDelete();
            $t->string('external_id', 190)->nullable();
            $t->date('tanggal');
            $t->string('jenis_surat', 190);
            $t->string('nomor_antrean', 190)->nullable();
            $t->enum('status', ['belum_lengkap', 'sedang_diperiksa', 'menunggu_tanda_tangan', 'siap_diambil', 'sudah_diambil', 'dibatalkan']);
            $t->date('tanggal_ubah')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'external_id'], 'permohonan_surat_ext_unik');
            $t->index(['village_id', 'tanggal'], 'permohonan_surat_tanggal_idx');
            $t->index(['village_id', 'status'], 'permohonan_surat_status_idx');
        });

        Schema::connection('operations')->create('surat_masuk', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'surat_masuk_desa_fk')->restrictOnDelete();
            $t->string('external_id', 190)->nullable();
            $t->date('tanggal');
            $t->string('nomor_surat', 190)->nullable();
            $t->string('pengirim', 190)->nullable();
            $t->text('ringkasan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'external_id'], 'surat_masuk_ext_unik');
            $t->index(['village_id', 'tanggal'], 'surat_masuk_tanggal_idx');
        });

        Schema::connection('operations')->create('surat_keluar', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'surat_keluar_desa_fk')->restrictOnDelete();
            $t->string('external_id', 190)->nullable();
            $t->date('tanggal');
            $t->string('nomor_surat', 190)->nullable();
            $t->string('tujuan', 190)->nullable();
            $t->text('ringkasan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'external_id'], 'surat_keluar_ext_unik');
            $t->index(['village_id', 'tanggal'], 'surat_keluar_tanggal_idx');
        });

        Schema::connection('operations')->create('inventaris', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'inventaris_desa_fk')->restrictOnDelete();
            $t->string('external_id', 190)->nullable();
            $t->enum('golongan', ['tanah', 'peralatan', 'gedung', 'jalan', 'aset_tetap_lain', 'konstruksi']);
            $t->string('nama_barang', 190);
            $t->string('kode_barang', 190)->nullable();
            $t->integer('tahun')->nullable();
            $t->string('asal', 190)->nullable();
            $t->decimal('harga', 18, 2)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'external_id'], 'inventaris_ext_unik');
        });

        Schema::connection('operations')->create('anggaran', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'anggaran_desa_fk')->restrictOnDelete();
            $t->string('external_id', 190)->nullable();
            $t->integer('tahun');
            $t->enum('jenis', ['pendapatan', 'belanja', 'pembiayaan']);
            $t->string('kode', 190)->nullable();
            $t->string('uraian', 190);
            $t->decimal('anggaran', 18, 2)->default(0);
            $t->decimal('realisasi', 18, 2)->default(0);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'external_id'], 'anggaran_ext_unik');
        });

        Schema::connection('operations')->create('agenda', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'agenda_desa_fk')->restrictOnDelete();
            $t->string('judul', 190);
            $t->dateTime('mulai');
            $t->dateTime('selesai')->nullable();
            $t->string('lokasi', 190)->nullable();
            $t->string('penyelenggara', 190)->nullable();
            $t->text('keterangan')->nullable();
            $t->boolean('publik')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'mulai'], 'agenda_tanggal_idx');
        });

        Schema::connection('operations')->create('berita', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'berita_desa_fk')->restrictOnDelete();
            $t->enum('jenis', ['berita', 'pengumuman', 'potensi'])->default('berita');
            $t->string('judul', 190);
            $t->text('isi');
            $t->string('gambar', 190)->nullable();
            $t->date('terbit_pada');
            $t->enum('status', ['draf', 'terbit'])->default('draf');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'terbit_pada'], 'berita_tanggal_idx');
            $t->index(['village_id', 'status'], 'berita_status_idx');
        });

        Schema::connection('operations')->create('galeri', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'galeri_desa_fk')->restrictOnDelete();
            $t->string('judul', 190);
            $t->string('foto', 190);
            $t->string('keterangan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('dokumen_publik', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'dokumen_publik_desa_fk')->restrictOnDelete();
            $t->enum('jenis', ['perdes', 'perkades', 'sk', 'sop', 'persyaratan_layanan', 'laporan', 'lainnya']);
            $t->string('judul', 190);
            $t->string('nomor', 190)->nullable();
            $t->integer('tahun')->nullable();
            $t->text('isi_teks');
            $t->string('berkas', 190)->nullable();
            $t->enum('akses', ['publik', 'internal'])->default('publik');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('dokumen_publik');
        Schema::connection('operations')->dropIfExists('galeri');
        Schema::connection('operations')->dropIfExists('berita');
        Schema::connection('operations')->dropIfExists('agenda');
        Schema::connection('operations')->dropIfExists('anggaran');
        Schema::connection('operations')->dropIfExists('inventaris');
        Schema::connection('operations')->dropIfExists('surat_keluar');
        Schema::connection('operations')->dropIfExists('surat_masuk');
        Schema::connection('operations')->dropIfExists('permohonan_surat');
        Schema::connection('operations')->dropIfExists('layanan_surat');
        Schema::connection('operations')->dropIfExists('statistik_penduduk');
        Schema::connection('operations')->dropIfExists('aparatur');
    }
};
