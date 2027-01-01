<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('aturan_peringatan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'aturan_peringatan_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('kategori', ['banjir', 'kebakaran', 'kekeringan', 'cuaca', 'pangan', 'kesehatan', 'keamanan_pangan', 'lingkungan', 'infrastruktur', 'lainnya']);
            $t->enum('sumber', ['sensor', 'stok_pangan'])->default('sensor');
            $t->foreignId('perangkat_id')->nullable()->constrained('perangkat', 'id', 'aturan_peringatan_perangkat_id_fk')->restrictOnDelete();
            $t->string('parameter', 190)->nullable();
            $t->foreignId('komoditas_id')->nullable()->constrained('komoditas', 'id', 'aturan_peringatan_komoditas_id_fk')->restrictOnDelete();
            $t->enum('arah', ['di_atas', 'di_bawah'])->default('di_atas');
            $t->decimal('batas_informasi', 14, 4)->nullable();
            $t->decimal('batas_waspada', 14, 4)->nullable();
            $t->decimal('batas_siaga', 14, 4)->nullable();
            $t->decimal('batas_darurat', 14, 4)->nullable();
            $t->integer('berturut')->default(2);
            $t->integer('menit_eskalasi')->default(30);
            $t->text('dasar');
            $t->boolean('aktif')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::connection('operations')->create('insiden', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'insiden_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190)->nullable();
            $t->string('judul', 190);
            $t->enum('kategori', ['banjir', 'kebakaran', 'kekeringan', 'cuaca', 'pangan', 'kesehatan', 'keamanan_pangan', 'lingkungan', 'infrastruktur', 'lainnya']);
            $t->enum('tingkat', ['informasi', 'waspada', 'siaga', 'darurat'])->default('waspada');
            $t->dateTime('mulai');
            $t->string('lokasi', 190)->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->text('uraian');
            $t->text('imbauan')->nullable();
            $t->boolean('publik')->default(0);
            $t->enum('sumber', ['laporan_petugas', 'sensor', 'stok_pangan'])->default('laporan_petugas');
            $t->boolean('simulasi')->default(0);
            $t->foreignId('aturan_peringatan_id')->nullable()->constrained('aturan_peringatan', 'id', 'insiden_aturan_peringatan_id_fk')->restrictOnDelete();
            $t->decimal('nilai', 14, 4)->nullable();
            $t->enum('status', ['aktif', 'diterima', 'ditangani', 'selesai'])->default('aktif');
            $t->integer('eskalasi')->default(0);
            $t->dateTime('diterima_pada')->nullable();
            $t->string('diterima_oleh', 190)->nullable();
            $t->dateTime('selesai_pada')->nullable();
            $t->text('hasil')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'insiden_nomor_unik');
            $t->index(['village_id', 'mulai'], 'insiden_tanggal_idx');
            $t->index(['village_id', 'status'], 'insiden_status_idx');
        });

        Schema::connection('operations')->create('riwayat_insiden', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'riwayat_insiden_desa_fk')->restrictOnDelete();
            $t->foreignId('insiden_id')->constrained('insiden', 'id', 'riwayat_insiden_insiden_id_fk')->cascadeOnDelete();
            $t->string('peristiwa', 190);
            $t->text('catatan')->nullable();
            $t->string('oleh', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('riwayat_insiden');
        Schema::connection('operations')->dropIfExists('insiden');
        Schema::connection('operations')->dropIfExists('aturan_peringatan');
    }
};
