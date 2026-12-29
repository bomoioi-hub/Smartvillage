<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('bumdes', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'bumdes_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->string('nomor_badan_hukum', 190)->nullable();
            $t->string('nomor_perdes', 190)->nullable();
            $t->date('tanggal_berdiri')->nullable();
            $t->decimal('modal_awal', 18, 2)->default(0);
            $t->decimal('persen_pades', 14, 2)->default(30);
            $t->string('telepon', 190)->nullable();
            $t->string('alamat', 190)->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nama'], 'bumdes_nama_unik');
        });

        Schema::connection('operations')->create('unit_usaha', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'unit_usaha_desa_fk')->restrictOnDelete();
            $t->foreignId('bumdes_id')->constrained('bumdes', 'id', 'unit_usaha_bumdes_id_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis', ['perdagangan', 'jasa', 'simpan_pinjam', 'produksi', 'wisata', 'persewaan']);
            $t->string('penanggung_jawab', 190)->nullable();
            $t->boolean('aktif')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('pengurus_bumdes', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pengurus_bumdes_desa_fk')->restrictOnDelete();
            $t->foreignId('bumdes_id')->constrained('bumdes', 'id', 'pengurus_bumdes_bumdes_id_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->string('jabatan', 190);
            $t->enum('jenis', ['penasihat', 'pengawas', 'pelaksana', 'karyawan']);
            $t->date('mulai')->nullable();
            $t->string('telepon', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('kategori_produk', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'kategori_produk_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nama'], 'kategori_produk_nama_unik');
        });

        Schema::connection('operations')->create('produk', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'produk_desa_fk')->restrictOnDelete();
            $t->foreignId('unit_usaha_id')->constrained('unit_usaha', 'id', 'produk_unit_usaha_id_fk')->restrictOnDelete();
            $t->foreignId('kategori_produk_id')->nullable()->constrained('kategori_produk', 'id', 'produk_kategori_produk_id_fk')->restrictOnDelete();
            $t->string('barcode', 190);
            $t->string('nama', 190);
            $t->string('satuan', 190)->default('pcs');
            $t->decimal('harga_beli', 18, 2)->default(0);
            $t->decimal('harga_jual', 18, 2);
            $t->decimal('stok', 16, 3)->default(0);
            $t->decimal('stok_minimum', 16, 3)->default(5);
            $t->string('foto', 190)->nullable();
            $t->text('deskripsi')->nullable();
            $t->boolean('tampil_katalog')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'barcode'], 'produk_barcode_unik');
        });

        Schema::connection('operations')->create('mitra_bumdes', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'mitra_bumdes_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis', ['supplier', 'pelanggan']);
            $t->string('telepon', 190)->nullable();
            $t->string('alamat', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('pembelian', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pembelian_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190);
            $t->foreignId('unit_usaha_id')->constrained('unit_usaha', 'id', 'pembelian_unit_usaha_id_fk')->restrictOnDelete();
            $t->foreignId('mitra_id')->nullable()->constrained('mitra_bumdes', 'id', 'pembelian_mitra_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->enum('metode', ['tunai', 'utang']);
            $t->decimal('total', 18, 2);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'pembelian_nomor_unik');
            $t->index(['village_id', 'tanggal'], 'pembelian_tanggal_idx');
        });

        Schema::connection('operations')->create('pembelian_item', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pembelian_item_desa_fk')->restrictOnDelete();
            $t->foreignId('pembelian_id')->constrained('pembelian', 'id', 'pembelian_item_pembelian_id_fk')->cascadeOnDelete();
            $t->foreignId('produk_id')->constrained('produk', 'id', 'pembelian_item_produk_id_fk')->restrictOnDelete();
            $t->decimal('jumlah', 16, 3);
            $t->decimal('harga', 18, 2);
            $t->decimal('subtotal', 18, 2);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('mutasi_produk', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'mutasi_produk_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190);
            $t->date('tanggal');
            $t->foreignId('produk_id')->constrained('produk', 'id', 'mutasi_produk_produk_id_fk')->restrictOnDelete();
            $t->enum('jenis', ['pembelian', 'penjualan', 'retur', 'pembatalan', 'opname', 'pesanan']);
            $t->decimal('jumlah', 16, 3);
            $t->decimal('saldo', 16, 3);
            $t->decimal('nilai', 18, 2);
            $t->string('keterangan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'mutasi_produk_tanggal_idx');
        });

        Schema::connection('operations')->create('akun', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'akun_desa_fk')->restrictOnDelete();
            $t->string('kode', 190);
            $t->string('nama', 190);
            $t->enum('jenis', ['aset', 'kewajiban', 'modal', 'pendapatan', 'beban']);
            $t->enum('arus_kas', ['operasi', 'investasi', 'pendanaan'])->default('operasi');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'kode'], 'akun_kode_unik');
        });

        Schema::connection('operations')->create('jurnal', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'jurnal_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190);
            $t->foreignId('unit_usaha_id')->constrained('unit_usaha', 'id', 'jurnal_unit_usaha_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->string('keterangan', 190);
            $t->string('sumber', 190)->nullable();
            $t->decimal('total', 18, 2);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'jurnal_nomor_unik');
            $t->index(['village_id', 'tanggal'], 'jurnal_tanggal_idx');
        });

        Schema::connection('operations')->create('jurnal_detail', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'jurnal_detail_desa_fk')->restrictOnDelete();
            $t->foreignId('jurnal_id')->constrained('jurnal', 'id', 'jurnal_detail_jurnal_id_fk')->cascadeOnDelete();
            $t->foreignId('akun_id')->constrained('akun', 'id', 'jurnal_detail_akun_id_fk')->restrictOnDelete();
            $t->decimal('debit', 18, 2)->default(0);
            $t->decimal('kredit', 18, 2)->default(0);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('utang_piutang', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'utang_piutang_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190);
            $t->foreignId('unit_usaha_id')->constrained('unit_usaha', 'id', 'utang_piutang_unit_usaha_id_fk')->restrictOnDelete();
            $t->enum('jenis', ['utang', 'piutang']);
            $t->foreignId('mitra_id')->nullable()->constrained('mitra_bumdes', 'id', 'utang_piutang_mitra_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->date('jatuh_tempo')->nullable();
            $t->decimal('jumlah', 18, 2);
            $t->decimal('terbayar', 18, 2)->default(0);
            $t->enum('status', ['belum_lunas', 'lunas'])->default('belum_lunas');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'utang_piutang_nomor_unik');
            $t->index(['village_id', 'tanggal'], 'utang_piutang_tanggal_idx');
            $t->index(['village_id', 'status'], 'utang_piutang_status_idx');
        });

        Schema::connection('operations')->create('aset_bumdes', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'aset_bumdes_desa_fk')->restrictOnDelete();
            $t->foreignId('unit_usaha_id')->constrained('unit_usaha', 'id', 'aset_bumdes_unit_usaha_id_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis', ['kendaraan', 'bangunan', 'peralatan', 'inventaris']);
            $t->date('tanggal_perolehan');
            $t->decimal('nilai_perolehan', 18, 2);
            $t->decimal('nilai_residu', 18, 2)->default(0);
            $t->integer('umur_bulan')->default(48);
            $t->decimal('akumulasi_penyusutan', 18, 2)->default(0);
            $t->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('pemeliharaan_aset', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pemeliharaan_aset_desa_fk')->restrictOnDelete();
            $t->foreignId('aset_bumdes_id')->constrained('aset_bumdes', 'id', 'pemeliharaan_aset_aset_bumdes_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->string('uraian', 190);
            $t->decimal('biaya', 18, 2)->default(0);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'pemeliharaan_aset_tanggal_idx');
        });

        Schema::connection('operations')->create('pesanan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pesanan_desa_fk')->restrictOnDelete();
            $t->string('nomor', 190);
            $t->foreignId('produk_id')->constrained('produk', 'id', 'pesanan_produk_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->string('nama_pemesan', 190);
            $t->text('telepon');
            $t->text('alamat_kirim');
            $t->decimal('jumlah', 16, 3);
            $t->decimal('total', 18, 2);
            $t->enum('pembayaran', ['belum', 'lunas'])->default('belum');
            $t->enum('status', ['baru', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('baru');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nomor'], 'pesanan_nomor_unik');
            $t->index(['village_id', 'tanggal'], 'pesanan_tanggal_idx');
            $t->index(['village_id', 'status'], 'pesanan_status_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('pesanan');
        Schema::connection('operations')->dropIfExists('pemeliharaan_aset');
        Schema::connection('operations')->dropIfExists('aset_bumdes');
        Schema::connection('operations')->dropIfExists('utang_piutang');
        Schema::connection('operations')->dropIfExists('jurnal_detail');
        Schema::connection('operations')->dropIfExists('jurnal');
        Schema::connection('operations')->dropIfExists('akun');
        Schema::connection('operations')->dropIfExists('mutasi_produk');
        Schema::connection('operations')->dropIfExists('pembelian_item');
        Schema::connection('operations')->dropIfExists('pembelian');
        Schema::connection('operations')->dropIfExists('mitra_bumdes');
        Schema::connection('operations')->dropIfExists('produk');
        Schema::connection('operations')->dropIfExists('kategori_produk');
        Schema::connection('operations')->dropIfExists('pengurus_bumdes');
        Schema::connection('operations')->dropIfExists('unit_usaha');
        Schema::connection('operations')->dropIfExists('bumdes');
    }
};
