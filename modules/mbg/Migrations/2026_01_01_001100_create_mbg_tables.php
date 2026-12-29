<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('dapur', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'dapur_desa_fk')->restrictOnDelete();
            $t->string('kode_sppg', 190);
            $t->string('nama', 190);
            $t->integer('kapasitas_porsi');
            $t->string('penanggung_jawab', 190)->nullable();
            $t->string('nomor_slhs', 190)->nullable();
            $t->string('alamat', 190)->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'kode_sppg'], 'dapur_kode_sppg_unik');
        });

        Schema::connection('operations')->create('petugas_dapur', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'petugas_dapur_desa_fk')->restrictOnDelete();
            $t->foreignId('dapur_id')->constrained('dapur', 'id', 'petugas_dapur_dapur_id_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('tugas', ['kepala', 'ahli_gizi', 'akuntan', 'juru_masak', 'pengemasan', 'distribusi', 'kebersihan']);
            $t->string('telepon', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('pemasok_mbg', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pemasok_mbg_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis', ['petani', 'lumbung', 'bumdes', 'umkm', 'luar_desa']);
            $t->string('telepon', 190)->nullable();
            $t->string('alamat', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('menu_mbg', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'menu_mbg_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis_pangan', ['matang_panas', 'matang_dingin', 'kering', 'segar'])->default('matang_panas');
            $t->enum('sasaran', ['paud', 'sd', 'smp', 'sma', 'balita', 'ibu']);
            $t->text('keterangan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nama'], 'menu_mbg_nama_unik');
        });

        Schema::connection('operations')->create('menu_bahan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'menu_bahan_desa_fk')->restrictOnDelete();
            $t->foreignId('menu_mbg_id')->constrained('menu_mbg', 'id', 'menu_bahan_menu_mbg_id_fk')->cascadeOnDelete();
            $t->foreignId('komoditas_id')->constrained('komoditas', 'id', 'menu_bahan_komoditas_id_fk')->restrictOnDelete();
            $t->decimal('gram_per_porsi', 14, 2);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('penerimaan_bahan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'penerimaan_bahan_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190);
            $t->foreignId('dapur_id')->constrained('dapur', 'id', 'penerimaan_bahan_dapur_id_fk')->restrictOnDelete();
            $t->foreignId('pemasok_mbg_id')->constrained('pemasok_mbg', 'id', 'penerimaan_bahan_pemasok_mbg_id_fk')->restrictOnDelete();
            $t->foreignId('komoditas_id')->constrained('komoditas', 'id', 'penerimaan_bahan_komoditas_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->decimal('jumlah_kg', 16, 3);
            $t->decimal('harga_total', 18, 2);
            $t->decimal('suhu_terima', 14, 2)->nullable();
            $t->enum('hasil_periksa', ['diterima', 'diterima_bersyarat', 'ditolak'])->default('diterima');
            $t->enum('lokasi_simpan', ['kering', 'chiller', 'freezer'])->default('kering');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'penerimaan_bahan_nomor_unik');
            $t->index(['village_id', 'tanggal'], 'penerimaan_bahan_tanggal_idx');
        });

        Schema::connection('operations')->create('aturan_pangan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->string('nama', 190);
            $t->enum('jenis_pangan', ['matang_panas', 'matang_dingin', 'kering', 'segar']);
            $t->decimal('suhu_min', 14, 2)->nullable();
            $t->decimal('suhu_maks', 14, 2)->nullable();
            $t->integer('batas_menit')->nullable();
            $t->integer('batas_menit_tanpa_suhu')->nullable();
            $t->string('dasar', 190);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('produksi', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'produksi_desa_fk')->restrictOnDelete();
            $t->string('nomor_batch', 190)->nullable();
            $t->foreignId('dapur_id')->constrained('dapur', 'id', 'produksi_dapur_id_fk')->restrictOnDelete();
            $t->foreignId('menu_mbg_id')->constrained('menu_mbg', 'id', 'produksi_menu_mbg_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->dateTime('jam_mulai')->nullable();
            $t->dateTime('jam_selesai')->nullable();
            $t->dateTime('jam_siap')->nullable();
            $t->decimal('suhu_simpan', 14, 2)->nullable();
            $t->integer('jumlah_porsi');
            $t->decimal('biaya_bahan', 18, 2)->default(0);
            $t->decimal('biaya_operasional', 18, 2)->default(0);
            $t->foreignId('petugas_dapur_id')->nullable()->constrained('petugas_dapur', 'id', 'produksi_petugas_dapur_id_fk')->restrictOnDelete();
            $t->string('foto', 190)->nullable();
            $t->enum('tahap', ['rencana', 'pengolahan', 'pengemasan', 'siap', 'selesai'])->default('rencana');
            $t->enum('status_periksa', ['belum', 'lulus', 'tidak_lulus'])->default('belum');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor_batch'], 'produksi_nomor_batch_unik');
            $t->index(['village_id', 'tanggal'], 'produksi_tanggal_idx');
        });

        Schema::connection('operations')->create('surat_jalan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'surat_jalan_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190);
            $t->foreignId('produksi_id')->constrained('produksi', 'id', 'surat_jalan_produksi_id_fk')->restrictOnDelete();
            $t->foreignId('sekolah_id')->constrained('sekolah', 'id', 'surat_jalan_sekolah_id_fk')->restrictOnDelete();
            $t->integer('jumlah_porsi');
            $t->string('pengantar', 190)->nullable();
            $t->dateTime('jam_berangkat')->nullable();
            $t->dateTime('jam_diterima')->nullable();
            $t->dateTime('target_tiba');
            $t->string('nama_penerima', 190)->nullable();
            $t->integer('porsi_diterima')->nullable();
            $t->string('foto_terima', 190)->nullable();
            $t->string('tanda_tangan', 190)->nullable();
            $t->decimal('suhu_terima', 14, 2)->nullable();
            $t->enum('status', ['disiapkan', 'dikirim', 'diterima', 'ditolak'])->default('disiapkan');
            $t->string('catatan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'surat_jalan_nomor_unik');
            $t->index(['village_id', 'jam_berangkat'], 'surat_jalan_tanggal_idx');
            $t->index(['village_id', 'status'], 'surat_jalan_status_idx');
        });

        Schema::connection('operations')->create('evaluasi_mbg', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'evaluasi_mbg_desa_fk')->restrictOnDelete();
            $t->foreignId('surat_jalan_id')->constrained('surat_jalan', 'id', 'evaluasi_mbg_surat_jalan_id_fk')->restrictOnDelete();
            $t->foreignId('sekolah_id')->constrained('sekolah', 'id', 'evaluasi_mbg_sekolah_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->integer('nilai_rasa');
            $t->integer('nilai_mutu');
            $t->integer('sisa_porsi')->default(0);
            $t->text('keluhan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'evaluasi_mbg_tanggal_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('evaluasi_mbg');
        Schema::connection('operations')->dropIfExists('surat_jalan');
        Schema::connection('operations')->dropIfExists('produksi');
        Schema::connection('operations')->dropIfExists('aturan_pangan');
        Schema::connection('operations')->dropIfExists('penerimaan_bahan');
        Schema::connection('operations')->dropIfExists('menu_bahan');
        Schema::connection('operations')->dropIfExists('menu_mbg');
        Schema::connection('operations')->dropIfExists('pemasok_mbg');
        Schema::connection('operations')->dropIfExists('petugas_dapur');
        Schema::connection('operations')->dropIfExists('dapur');
    }
};
