<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('buku_pustaka', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'buku_pustaka_desa_fk')->restrictOnDelete();
            $t->string('kode', 190);
            $t->string('judul', 190);
            $t->string('pengarang', 190)->nullable();
            $t->string('penerbit', 190)->nullable();
            $t->integer('tahun')->nullable();
            $t->string('isbn', 190)->nullable();
            $t->enum('kategori', ['umum', 'anak', 'pertanian', 'kesehatan', 'agama', 'keterampilan', 'fiksi', 'referensi']);
            $t->integer('jumlah')->default(1);
            $t->string('rak', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'kode'], 'buku_pustaka_kode_unik');
        });

        Schema::connection('operations')->create('anggota_pustaka', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'anggota_pustaka_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190);
            $t->text('nama');
            $t->text('kontak')->nullable();
            $t->enum('golongan', ['anak', 'pelajar', 'umum'])->default('umum');
            $t->boolean('aktif')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'anggota_pustaka_nomor_unik');
        });

        Schema::connection('operations')->create('pinjaman_buku', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pinjaman_buku_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190)->nullable();
            $t->foreignId('buku_pustaka_id')->constrained('buku_pustaka', 'id', 'pinjaman_buku_buku_pustaka_id_fk')->restrictOnDelete();
            $t->foreignId('anggota_pustaka_id')->constrained('anggota_pustaka', 'id', 'pinjaman_buku_anggota_pustaka_id_fk')->restrictOnDelete();
            $t->date('tanggal_pinjam');
            $t->date('jatuh_tempo');
            $t->date('tanggal_kembali')->nullable();
            $t->enum('status', ['dipinjam', 'dikembalikan', 'hilang'])->default('dipinjam');
            $t->text('catatan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'pinjaman_buku_nomor_unik');
            $t->index(['village_id', 'tanggal_pinjam'], 'pinjaman_buku_tanggal_idx');
            $t->index(['village_id', 'status'], 'pinjaman_buku_status_idx');
        });

        Schema::connection('operations')->create('kegiatan_literasi', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'kegiatan_literasi_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis', ['membaca', 'menulis', 'literasi_digital', 'literasi_keuangan', 'keaksaraan']);
            $t->date('tanggal');
            $t->string('tempat', 190)->nullable();
            $t->integer('peserta_laki')->default(0);
            $t->integer('peserta_perempuan')->default(0);
            $t->text('hasil')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'kegiatan_literasi_tanggal_idx');
        });

        Schema::connection('operations')->create('guru_sekolah', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'guru_sekolah_desa_fk')->restrictOnDelete();
            $t->foreignId('sekolah_id')->constrained('sekolah', 'id', 'guru_sekolah_sekolah_id_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->string('tugas', 190);
            $t->enum('kepegawaian', ['asn', 'honorer', 'yayasan', 'relawan']);
            $t->enum('pendidikan', ['SMA', 'D1', 'D2', 'D3', 'S1', 'S2', 'S3'])->nullable();
            $t->text('kontak')->nullable();
            $t->boolean('aktif')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('anak_putus_sekolah', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'anak_putus_sekolah_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190)->nullable();
            $t->text('nama');
            $t->text('kontak_wali')->nullable();
            $t->integer('umur');
            $t->enum('jenis_kelamin', ['L', 'P']);
            $t->enum('jenjang_terakhir', ['belum_sekolah', 'SD', 'SMP', 'SMA']);
            $t->enum('penyebab', ['ekonomi', 'jarak', 'disabilitas', 'bekerja', 'menikah', 'kesehatan', 'lainnya']);
            $t->text('rencana')->nullable();
            $t->enum('status', ['terdata', 'didampingi', 'kembali_sekolah', 'pendidikan_kesetaraan'])->default('terdata');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'anak_putus_sekolah_nomor_unik');
            $t->index(['village_id', 'status'], 'anak_putus_sekolah_status_idx');
        });

        Schema::connection('operations')->create('beasiswa_desa', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'beasiswa_desa_desa_fk')->restrictOnDelete();
            $t->string('program', 190);
            $t->integer('tahun');
            $t->string('sumber_dana', 190);
            $t->text('penerima');
            $t->enum('jenjang', ['PAUD', 'SD', 'SMP', 'SMA', 'perguruan_tinggi']);
            $t->decimal('nilai', 18, 2);
            $t->enum('status', ['diusulkan', 'disalurkan', 'dibatalkan'])->default('diusulkan');
            $t->text('catatan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'beasiswa_desa_status_idx');
        });

        Schema::connection('operations')->create('pendidikan_nonformal', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pendidikan_nonformal_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis', ['paket_a', 'paket_b', 'paket_c', 'kursus', 'keagamaan', 'pelatihan_kerja']);
            $t->string('penyelenggara', 190);
            $t->integer('peserta')->default(0);
            $t->date('mulai')->nullable();
            $t->date('selesai')->nullable();
            $t->boolean('aktif')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('pendidikan_nonformal');
        Schema::connection('operations')->dropIfExists('beasiswa_desa');
        Schema::connection('operations')->dropIfExists('anak_putus_sekolah');
        Schema::connection('operations')->dropIfExists('guru_sekolah');
        Schema::connection('operations')->dropIfExists('kegiatan_literasi');
        Schema::connection('operations')->dropIfExists('pinjaman_buku');
        Schema::connection('operations')->dropIfExists('anggota_pustaka');
        Schema::connection('operations')->dropIfExists('buku_pustaka');
    }
};
