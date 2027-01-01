<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('jenis_surat', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'jenis_surat_desa_fk')->restrictOnDelete();
            $t->string('kode', 190);
            $t->string('nama', 190);
            $t->string('judul_cetak', 190);
            $t->string('klasifikasi', 190)->nullable();
            $t->string('format_nomor', 190)->default('{urut}/{klasifikasi}/{desa}/{bulan}/{tahun}');
            $t->text('isi_templat');
            $t->text('isian')->nullable();
            $t->text('syarat')->nullable();
            $t->text('dasar_hukum')->nullable();
            $t->integer('masa_berlaku_hari')->nullable();
            $t->boolean('portal')->default(1);
            $t->boolean('aktif')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'kode'], 'jenis_surat_kode_unik');
        });

        Schema::connection('operations')->create('surat_desa', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'surat_desa_desa_fk')->restrictOnDelete();
            $t->string('nomor_permohonan', 190);
            $t->foreignId('jenis_surat_id')->constrained('jenis_surat', 'id', 'surat_desa_jenis_surat_id_fk')->restrictOnDelete();
            $t->foreignId('penduduk_id')->nullable()->constrained('penduduk', 'id', 'surat_desa_penduduk_id_fk')->restrictOnDelete();
            $t->string('pemohon', 190);
            $t->text('nik')->nullable();
            $t->text('kontak')->nullable();
            $t->string('keperluan', 190);
            $t->longText('data_isian')->nullable();
            $t->date('tanggal');
            $t->enum('saluran', ['loket', 'portal'])->default('loket');
            $t->enum('status', ['diajukan', 'diverifikasi', 'terbit', 'ditolak', 'dibatalkan'])->default('diajukan');
            $t->string('nomor_surat', 190)->nullable();
            $t->integer('nomor_urut')->nullable();
            $t->integer('tahun')->nullable();
            $t->dateTime('terbit_pada')->nullable();
            $t->date('berlaku_sampai')->nullable();
            $t->string('penandatangan', 190)->nullable();
            $t->string('jabatan_penandatangan', 190)->nullable();
            $t->integer('verifikator_id')->nullable();
            $t->integer('penyetuju_id')->nullable();
            $t->string('catatan', 190)->nullable();
            $t->longText('isi_terbit')->nullable();
            $t->string('sidik_isi', 64)->nullable();
            $t->string('token', 64)->nullable();
            $t->string('kode_lacak', 64)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor_permohonan'], 'surat_desa_nomor_permohonan_unik');
            $t->unique(['village_id', 'nomor_surat'], 'surat_desa_nomor_surat_unik');
            $t->unique(['village_id', 'token'], 'surat_desa_token_unik');
            $t->unique(['village_id', 'tahun', 'nomor_urut'], 'surat_desa_urut_unik');
            $t->index(['village_id', 'tanggal'], 'surat_desa_tanggal_idx');
            $t->index(['village_id', 'status'], 'surat_desa_status_idx');
        });

        Schema::connection('operations')->create('riwayat_surat', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'riwayat_surat_desa_fk')->restrictOnDelete();
            $t->foreignId('surat_desa_id')->constrained('surat_desa', 'id', 'riwayat_surat_surat_desa_id_fk')->cascadeOnDelete();
            $t->string('status', 190);
            $t->text('catatan')->nullable();
            $t->string('oleh', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'riwayat_surat_status_idx');
        });

        Schema::connection('operations')->create('agenda_surat', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'agenda_surat_desa_fk')->restrictOnDelete();
            $t->enum('arah', ['masuk', 'keluar']);
            $t->integer('nomor_agenda')->nullable();
            $t->date('tanggal_agenda');
            $t->string('nomor_surat', 190)->nullable();
            $t->date('tanggal_surat')->nullable();
            $t->string('pihak', 190);
            $t->string('perihal', 190);
            $t->text('ringkasan')->nullable();
            $t->enum('sifat', ['biasa', 'penting', 'segera', 'rahasia'])->default('biasa');
            $t->string('klasifikasi', 190)->nullable();
            $t->enum('status', ['baru', 'didisposisi', 'selesai'])->default('baru');
            $t->string('ekspedisi_penerima', 190)->nullable();
            $t->date('ekspedisi_tanggal')->nullable();
            $t->string('lokasi_arsip', 190)->nullable();
            $t->string('berkas', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal_agenda'], 'agenda_surat_tanggal_idx');
            $t->index(['village_id', 'arah', 'nomor_agenda'], 'agenda_surat_nomor_idx');
            $t->index(['village_id', 'status'], 'agenda_surat_status_idx');
        });

        Schema::connection('operations')->create('disposisi_surat', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'disposisi_surat_desa_fk')->restrictOnDelete();
            $t->foreignId('agenda_surat_id')->constrained('agenda_surat', 'id', 'disposisi_surat_agenda_surat_id_fk')->cascadeOnDelete();
            $t->string('kepada', 190);
            $t->text('instruksi');
            $t->date('tenggat')->nullable();
            $t->enum('status', ['belum', 'dikerjakan', 'selesai'])->default('belum');
            $t->text('laporan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'disposisi_surat_status_idx');
        });

        Schema::connection('operations')->create('produk_hukum', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'produk_hukum_desa_fk')->restrictOnDelete();
            $t->enum('jenis', ['peraturan_desa', 'peraturan_bersama', 'peraturan_kepala_desa', 'keputusan_kepala_desa', 'keputusan_bpd']);
            $t->string('nomor', 190)->nullable();
            $t->integer('tahun');
            $t->string('tentang', 190);
            $t->text('uraian')->nullable();
            $t->date('tanggal_musyawarah')->nullable();
            $t->date('tanggal_kesepakatan_bpd')->nullable();
            $t->date('tanggal_evaluasi')->nullable();
            $t->date('tanggal_ditetapkan')->nullable();
            $t->date('tanggal_diundangkan')->nullable();
            $t->string('nomor_lembaran', 190)->nullable();
            $t->date('dilaporkan_pada')->nullable();
            $t->enum('tahap', ['rancangan', 'konsultasi_publik', 'pembahasan_bpd', 'evaluasi', 'ditetapkan', 'diundangkan', 'dicabut'])->default('rancangan');
            $t->text('keterangan')->nullable();
            $t->string('berkas', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal_ditetapkan'], 'produk_hukum_tanggal_idx');
        });

        Schema::connection('operations')->create('notulen', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'notulen_desa_fk')->restrictOnDelete();
            $t->enum('jenis', ['musyawarah_desa', 'musrenbang', 'rapat_bpd', 'rapat_pemerintah_desa', 'berita_acara', 'lainnya']);
            $t->string('nomor', 190)->nullable();
            $t->date('tanggal');
            $t->string('tempat', 190)->nullable();
            $t->string('judul', 190);
            $t->string('pimpinan', 190)->nullable();
            $t->integer('peserta')->nullable();
            $t->integer('perempuan')->nullable();
            $t->text('pembahasan');
            $t->text('keputusan')->nullable();
            $t->text('tindak_lanjut')->nullable();
            $t->string('berkas', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'notulen_tanggal_idx');
        });

        Schema::connection('operations')->create('pejabat_desa', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pejabat_desa_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('lembaga', ['pemerintah_desa', 'bpd'])->default('pemerintah_desa');
            $t->string('jabatan', 190);
            $t->string('nip', 190)->nullable();
            $t->string('niap', 190)->nullable();
            $t->enum('jenis_kelamin', ['L', 'P']);
            $t->string('tempat_lahir', 190)->nullable();
            $t->date('tanggal_lahir')->nullable();
            $t->string('pendidikan', 190)->nullable();
            $t->string('nomor_sk', 190)->nullable();
            $t->date('tanggal_sk')->nullable();
            $t->date('akhir_jabatan')->nullable();
            $t->boolean('boleh_tanda_tangan')->default(0);
            $t->string('gambar_ttd', 190)->nullable();
            $t->boolean('aktif')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('riwayat_jabatan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'riwayat_jabatan_desa_fk')->restrictOnDelete();
            $t->foreignId('pejabat_desa_id')->constrained('pejabat_desa', 'id', 'riwayat_jabatan_pejabat_desa_id_fk')->cascadeOnDelete();
            $t->string('jabatan', 190);
            $t->string('nomor_sk', 190)->nullable();
            $t->date('mulai');
            $t->date('selesai')->nullable();
            $t->string('keterangan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'mulai'], 'riwayat_jabatan_tanggal_idx');
        });

        Schema::connection('operations')->create('wilayah_desa', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'wilayah_desa_desa_fk')->restrictOnDelete();
            $t->enum('tingkat', ['dusun', 'rw', 'rt']);
            $t->string('nama', 190);
            $t->string('dusun', 190)->nullable();
            $t->string('rw', 190)->nullable();
            $t->string('ketua', 190)->nullable();
            $t->string('telepon', 190)->nullable();
            $t->boolean('aktif')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('aset_desa', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'aset_desa_desa_fk')->restrictOnDelete();
            $t->string('kode_barang', 190)->nullable();
            $t->string('nama', 190);
            $t->enum('golongan', ['tanah', 'peralatan_mesin', 'gedung_bangunan', 'jalan_irigasi_jaringan', 'aset_lain', 'konstruksi']);
            $t->enum('asal', ['dibeli_sendiri', 'bantuan_pemerintah_pusat', 'bantuan_provinsi', 'bantuan_kabupaten', 'sumbangan']);
            $t->date('tanggal_perolehan');
            $t->integer('jumlah')->default(1);
            $t->decimal('nilai', 18, 2);
            $t->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $t->string('lokasi', 190)->nullable();
            $t->string('penanggung_jawab', 190)->nullable();
            $t->date('dihapus_tanggal')->nullable();
            $t->string('alasan_penghapusan', 190)->nullable();
            $t->string('foto', 190)->nullable();
            $t->text('keterangan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal_perolehan'], 'aset_desa_tanggal_idx');
        });

        Schema::connection('operations')->create('tanah_desa', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'tanah_desa_desa_fk')->restrictOnDelete();
            $t->enum('buku', ['tanah_kas_desa', 'tanah_di_desa']);
            $t->string('nama', 190);
            $t->string('nomor_bukti', 190)->nullable();
            $t->decimal('luas_m2', 14, 2);
            $t->enum('status_hak', ['hak_milik', 'hak_guna_bangunan', 'hak_pakai', 'hak_guna_usaha', 'hak_pengelolaan', 'wakaf', 'belum_bersertifikat', 'lainnya']);
            $t->enum('penggunaan', ['sawah', 'ladang', 'kebun', 'perumahan', 'perdagangan', 'perkantoran', 'fasilitas_umum', 'hutan', 'lainnya']);
            $t->string('lokasi', 190)->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->text('keterangan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('kas_desa', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'kas_desa_desa_fk')->restrictOnDelete();
            $t->enum('buku', ['kas_umum', 'kas_pembantu', 'kas_pembantu_kegiatan', 'bank']);
            $t->date('tanggal');
            $t->string('nomor_bukti', 190)->nullable();
            $t->string('kode_rekening', 190)->nullable();
            $t->string('uraian', 190);
            $t->decimal('penerimaan', 18, 2)->default(0);
            $t->decimal('pengeluaran', 18, 2)->default(0);
            $t->string('kegiatan', 190)->nullable();
            $t->string('berkas', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'kas_desa_tanggal_idx');
        });

        Schema::connection('operations')->create('kader_desa', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'kader_desa_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis_kelamin', ['L', 'P']);
            $t->integer('umur')->nullable();
            $t->string('pendidikan', 190)->nullable();
            $t->string('bidang', 190);
            $t->string('alamat', 190)->nullable();
            $t->string('keterangan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('usulan_penduduk', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'usulan_penduduk_desa_fk')->restrictOnDelete();
            $t->enum('jenis', ['kelahiran', 'kematian', 'kedatangan', 'kepindahan', 'perubahan_data']);
            $t->foreignId('penduduk_id')->nullable()->constrained('penduduk', 'id', 'usulan_penduduk_penduduk_id_fk')->restrictOnDelete();
            $t->foreignId('keluarga_id')->nullable()->constrained('keluarga', 'id', 'usulan_penduduk_keluarga_id_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->text('nik')->nullable();
            $t->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $t->string('tempat_lahir', 190)->nullable();
            $t->date('tanggal_lahir')->nullable();
            $t->string('nama_ayah', 190)->nullable();
            $t->string('nama_ibu', 190)->nullable();
            $t->string('pekerjaan', 190)->nullable();
            $t->text('alamat')->nullable();
            $t->string('dusun', 190)->nullable();
            $t->date('tanggal_peristiwa');
            $t->string('dasar', 190);
            $t->string('keterangan', 190)->nullable();
            $t->string('berkas', 190)->nullable();
            $t->enum('status', ['diajukan', 'disetujui', 'ditolak'])->default('diajukan');
            $t->integer('diputus_oleh')->nullable();
            $t->dateTime('diputus_pada')->nullable();
            $t->string('alasan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal_peristiwa'], 'usulan_penduduk_tanggal_idx');
            $t->index(['village_id', 'status'], 'usulan_penduduk_status_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('usulan_penduduk');
        Schema::connection('operations')->dropIfExists('kader_desa');
        Schema::connection('operations')->dropIfExists('kas_desa');
        Schema::connection('operations')->dropIfExists('tanah_desa');
        Schema::connection('operations')->dropIfExists('aset_desa');
        Schema::connection('operations')->dropIfExists('wilayah_desa');
        Schema::connection('operations')->dropIfExists('riwayat_jabatan');
        Schema::connection('operations')->dropIfExists('pejabat_desa');
        Schema::connection('operations')->dropIfExists('notulen');
        Schema::connection('operations')->dropIfExists('produk_hukum');
        Schema::connection('operations')->dropIfExists('disposisi_surat');
        Schema::connection('operations')->dropIfExists('agenda_surat');
        Schema::connection('operations')->dropIfExists('riwayat_surat');
        Schema::connection('operations')->dropIfExists('surat_desa');
        Schema::connection('operations')->dropIfExists('jenis_surat');
    }
};
