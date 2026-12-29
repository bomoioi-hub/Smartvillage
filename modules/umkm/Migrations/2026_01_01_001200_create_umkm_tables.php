<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('umkm', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'umkm_desa_fk')->restrictOnDelete();
            $t->string('nama_usaha', 190);
            $t->string('pemilik', 190);
            $t->enum('kategori', ['kuliner', 'kerajinan', 'pertanian', 'perdagangan', 'jasa', 'fesyen', 'lainnya']);
            $t->string('nib', 190)->nullable();
            $t->string('izin_lain', 190)->nullable();
            $t->string('telepon', 190)->nullable();
            $t->string('alamat', 190)->nullable();
            $t->text('deskripsi')->nullable();
            $t->string('foto', 190)->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->enum('status', ['diajukan', 'terverifikasi', 'nonaktif'])->default('diajukan');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'umkm_status_idx');
        });

        Schema::connection('operations')->create('produk_umkm', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'produk_umkm_desa_fk')->restrictOnDelete();
            $t->foreignId('umkm_id')->constrained('umkm', 'id', 'produk_umkm_umkm_id_fk')->restrictOnDelete();
            $t->string('external_id', 190)->nullable();
            $t->string('nama', 190);
            $t->decimal('harga', 18, 2);
            $t->string('satuan', 190)->default('pcs');
            $t->decimal('stok', 16, 3)->default(0);
            $t->string('foto', 190)->nullable();
            $t->text('deskripsi')->nullable();
            $t->boolean('unggulan')->default(0);
            $t->boolean('tampil')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'external_id'], 'produk_umkm_ext_unik');
        });

        Schema::connection('operations')->create('promosi_umkm', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'promosi_umkm_desa_fk')->restrictOnDelete();
            $t->foreignId('produk_umkm_id')->constrained('produk_umkm', 'id', 'promosi_umkm_produk_umkm_id_fk')->restrictOnDelete();
            $t->string('judul', 190);
            $t->decimal('diskon_persen', 14, 2);
            $t->date('mulai');
            $t->date('selesai');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'mulai'], 'promosi_umkm_tanggal_idx');
        });

        Schema::connection('operations')->create('penjualan_umkm', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'penjualan_umkm_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190)->nullable();
            $t->foreignId('produk_umkm_id')->constrained('produk_umkm', 'id', 'penjualan_umkm_produk_umkm_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->string('nama_pembeli', 190)->nullable();
            $t->text('kontak_pembeli')->nullable();
            $t->decimal('jumlah', 16, 3);
            $t->decimal('harga', 18, 2)->nullable();
            $t->decimal('total', 18, 2)->nullable();
            $t->enum('saluran', ['langsung', 'marketplace'])->default('langsung');
            $t->enum('status', ['baru', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('selesai');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'penjualan_umkm_nomor_unik');
            $t->index(['village_id', 'tanggal'], 'penjualan_umkm_tanggal_idx');
            $t->index(['village_id', 'status'], 'penjualan_umkm_status_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('penjualan_umkm');
        Schema::connection('operations')->dropIfExists('promosi_umkm');
        Schema::connection('operations')->dropIfExists('produk_umkm');
        Schema::connection('operations')->dropIfExists('umkm');
    }
};
