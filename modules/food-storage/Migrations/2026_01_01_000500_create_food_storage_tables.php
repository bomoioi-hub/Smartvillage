<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('gudang', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'gudang_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->decimal('kapasitas_kg', 16, 3);
            $t->string('penanggung_jawab', 190)->nullable();
            $t->enum('kondisi', ['baik', 'perlu_perbaikan', 'rusak'])->default('baik');
            $t->string('alamat', 190)->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nama'], 'gudang_nama_unik');
        });

        Schema::connection('operations')->create('mitra_lumbung', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'mitra_lumbung_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis', ['petani', 'supplier', 'penerima', 'bumdes', 'dapur_mbg']);
            $t->foreignId('petani_id')->nullable()->constrained('petani', 'id', 'mitra_lumbung_petani_id_fk')->restrictOnDelete();
            $t->string('telepon', 190)->nullable();
            $t->string('alamat', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('batas_stok', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'batas_stok_desa_fk')->restrictOnDelete();
            $t->foreignId('gudang_id')->constrained('gudang', 'id', 'batas_stok_gudang_id_fk')->restrictOnDelete();
            $t->foreignId('komoditas_id')->constrained('komoditas', 'id', 'batas_stok_komoditas_id_fk')->restrictOnDelete();
            $t->decimal('stok_minimum', 16, 3);
            $t->decimal('stok_maksimum', 16, 3)->nullable();
            $t->integer('hari_peringatan')->default(14);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('batch_stok', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'batch_stok_desa_fk')->restrictOnDelete();
            $t->string('nomor_batch', 190);
            $t->foreignId('gudang_id')->constrained('gudang', 'id', 'batch_stok_gudang_id_fk')->restrictOnDelete();
            $t->foreignId('komoditas_id')->constrained('komoditas', 'id', 'batch_stok_komoditas_id_fk')->restrictOnDelete();
            $t->foreignId('mitra_id')->nullable()->constrained('mitra_lumbung', 'id', 'batch_stok_mitra_id_fk')->restrictOnDelete();
            $t->foreignId('panen_id')->nullable()->constrained('panen', 'id', 'batch_stok_panen_id_fk')->restrictOnDelete();
            $t->date('tanggal_masuk');
            $t->date('kedaluwarsa')->nullable();
            $t->enum('mutu', ['A', 'B', 'C']);
            $t->decimal('jumlah_awal', 16, 3);
            $t->decimal('sisa', 16, 3);
            $t->decimal('harga_beli', 18, 2)->default(0);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor_batch'], 'batch_stok_nomor_batch_unik');
            $t->index(['village_id', 'tanggal_masuk'], 'batch_stok_tanggal_idx');
        });

        Schema::connection('operations')->create('mutasi_stok', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'mutasi_stok_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190);
            $t->date('tanggal');
            $t->enum('jenis', ['masuk', 'keluar', 'transfer_masuk', 'transfer_keluar', 'opname']);
            $t->foreignId('gudang_id')->constrained('gudang', 'id', 'mutasi_stok_gudang_id_fk')->restrictOnDelete();
            $t->foreignId('komoditas_id')->constrained('komoditas', 'id', 'mutasi_stok_komoditas_id_fk')->restrictOnDelete();
            $t->foreignId('batch_id')->constrained('batch_stok', 'id', 'mutasi_stok_batch_id_fk')->restrictOnDelete();
            $t->foreignId('mitra_id')->nullable()->constrained('mitra_lumbung', 'id', 'mutasi_stok_mitra_id_fk')->restrictOnDelete();
            $t->decimal('jumlah', 16, 3);
            $t->decimal('saldo', 16, 3);
            $t->decimal('harga', 18, 2)->default(0);
            $t->string('keterangan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'mutasi_stok_tanggal_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('mutasi_stok');
        Schema::connection('operations')->dropIfExists('batch_stok');
        Schema::connection('operations')->dropIfExists('batas_stok');
        Schema::connection('operations')->dropIfExists('mitra_lumbung');
        Schema::connection('operations')->dropIfExists('gudang');
    }
};
