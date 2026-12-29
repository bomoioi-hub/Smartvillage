<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('kategori_pengaduan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'kategori_pengaduan_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->integer('target_hari')->default(7);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nama'], 'kategori_pengaduan_nama_unik');
        });

        Schema::connection('operations')->create('pengaduan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pengaduan_desa_fk')->restrictOnDelete();
            $t->string('nomor_tiket', 190)->nullable();
            $t->string('kode_lacak', 64)->nullable();
            $t->foreignId('kategori_pengaduan_id')->constrained('kategori_pengaduan', 'id', 'pengaduan_kategori_pengaduan_id_fk')->restrictOnDelete();
            $t->string('judul', 190);
            $t->text('deskripsi');
            $t->text('nama_pelapor')->nullable();
            $t->text('kontak_pelapor')->nullable();
            $t->string('foto', 190)->nullable();
            $t->string('video', 190)->nullable();
            $t->string('lokasi', 190)->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->integer('penanggung_jawab_id')->nullable();
            $t->date('tenggat')->nullable();
            $t->dateTime('selesai_pada')->nullable();
            $t->integer('nilai')->nullable();
            $t->string('ulasan', 190)->nullable();
            $t->enum('status', ['diterima', 'diverifikasi', 'didisposisikan', 'diproses', 'selesai', 'ditolak'])->default('diterima');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor_tiket'], 'pengaduan_nomor_tiket_unik');
            $t->index(['village_id', 'status'], 'pengaduan_status_idx');
        });

        Schema::connection('operations')->create('riwayat_pengaduan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'riwayat_pengaduan_desa_fk')->restrictOnDelete();
            $t->foreignId('pengaduan_id')->constrained('pengaduan', 'id', 'riwayat_pengaduan_pengaduan_id_fk')->cascadeOnDelete();
            $t->string('status', 190);
            $t->text('catatan')->nullable();
            $t->boolean('publik')->default(1);
            $t->string('oleh', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'riwayat_pengaduan_status_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('riwayat_pengaduan');
        Schema::connection('operations')->dropIfExists('pengaduan');
        Schema::connection('operations')->dropIfExists('kategori_pengaduan');
    }
};
