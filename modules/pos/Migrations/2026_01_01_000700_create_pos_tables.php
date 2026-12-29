<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('shift_kasir', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'shift_kasir_desa_fk')->restrictOnDelete();
            $t->foreignId('unit_usaha_id')->constrained('unit_usaha', 'id', 'shift_kasir_unit_usaha_id_fk')->restrictOnDelete();
            $t->string('nama_kasir', 190);
            $t->dateTime('dibuka_pada');
            $t->dateTime('ditutup_pada')->nullable();
            $t->decimal('kas_awal', 18, 2)->default(0);
            $t->decimal('kas_sistem', 18, 2)->nullable();
            $t->decimal('kas_fisik', 18, 2)->nullable();
            $t->decimal('selisih', 18, 2)->nullable();
            $t->enum('status', ['buka', 'tutup'])->default('buka');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'dibuka_pada'], 'shift_kasir_tanggal_idx');
            $t->index(['village_id', 'status'], 'shift_kasir_status_idx');
        });

        Schema::connection('operations')->create('penjualan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'penjualan_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190);
            $t->foreignId('unit_usaha_id')->constrained('unit_usaha', 'id', 'penjualan_unit_usaha_id_fk')->restrictOnDelete();
            $t->foreignId('shift_kasir_id')->constrained('shift_kasir', 'id', 'penjualan_shift_kasir_id_fk')->restrictOnDelete();
            $t->dateTime('tanggal');
            $t->foreignId('pelanggan_id')->nullable()->constrained('mitra_bumdes', 'id', 'penjualan_pelanggan_id_fk')->restrictOnDelete();
            $t->decimal('subtotal', 18, 2);
            $t->decimal('diskon', 18, 2)->default(0);
            $t->decimal('total', 18, 2);
            $t->decimal('hpp', 18, 2)->default(0);
            $t->enum('metode', ['tunai', 'transfer', 'digital_manual', 'piutang']);
            $t->decimal('dibayar', 18, 2);
            $t->decimal('kembali', 18, 2)->default(0);
            $t->string('referensi_bayar', 190)->nullable();
            $t->enum('status', ['selesai', 'diretur_sebagian', 'diretur', 'dibatalkan'])->default('selesai');
            $t->string('alasan', 190)->nullable();
            $t->integer('disetujui_oleh')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'penjualan_nomor_unik');
            $t->index(['village_id', 'tanggal'], 'penjualan_tanggal_idx');
            $t->index(['village_id', 'status'], 'penjualan_status_idx');
        });

        Schema::connection('operations')->create('penjualan_item', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'penjualan_item_desa_fk')->restrictOnDelete();
            $t->foreignId('penjualan_id')->constrained('penjualan', 'id', 'penjualan_item_penjualan_id_fk')->cascadeOnDelete();
            $t->foreignId('produk_id')->constrained('produk', 'id', 'penjualan_item_produk_id_fk')->restrictOnDelete();
            $t->string('nama_produk', 190);
            $t->decimal('jumlah', 16, 3);
            $t->decimal('jumlah_retur', 16, 3)->default(0);
            $t->decimal('harga', 18, 2);
            $t->decimal('harga_pokok', 18, 2)->default(0);
            $t->decimal('subtotal', 18, 2);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('penjualan_item');
        Schema::connection('operations')->dropIfExists('penjualan');
        Schema::connection('operations')->dropIfExists('shift_kasir');
    }
};
