<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('kelompok_tani', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'kelompok_tani_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->string('ketua', 190)->nullable();
            $t->integer('tahun_berdiri')->nullable();
            $t->enum('kelas', ['pemula', 'lanjut', 'madya', 'utama'])->nullable();
            $t->string('alamat', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nama'], 'kelompok_tani_nama_unik');
        });

        Schema::connection('operations')->create('petani', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'petani_desa_fk')->restrictOnDelete();
            $t->foreignId('kelompok_tani_id')->nullable()->constrained('kelompok_tani', 'id', 'petani_kelompok_tani_id_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->text('nik')->nullable();
            $t->enum('jenis_kelamin', ['L', 'P']);
            $t->string('telepon', 190)->nullable();
            $t->string('alamat', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('lahan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'lahan_desa_fk')->restrictOnDelete();
            $t->foreignId('petani_id')->constrained('petani', 'id', 'lahan_petani_id_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('jenis_lahan', ['sawah_irigasi', 'sawah_tadah_hujan', 'tegalan', 'kebun', 'pekarangan']);
            $t->enum('status_kelola', ['milik', 'sewa', 'bagi_hasil', 'pinjam']);
            $t->decimal('luas_ha', 14, 4);
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->json('batas')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('tanam', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'tanam_desa_fk')->restrictOnDelete();
            $t->string('kode', 190);
            $t->foreignId('lahan_id')->constrained('lahan', 'id', 'tanam_lahan_id_fk')->restrictOnDelete();
            $t->foreignId('komoditas_id')->constrained('komoditas', 'id', 'tanam_komoditas_id_fk')->restrictOnDelete();
            $t->date('tanggal_tanam');
            $t->date('estimasi_panen');
            $t->decimal('luas_tanam_ha', 14, 4);
            $t->decimal('estimasi_produksi_kg', 16, 3)->nullable();
            $t->enum('kondisi', ['baik', 'cukup', 'terganggu', 'gagal'])->default('baik');
            $t->enum('status', ['rencana', 'tumbuh', 'panen', 'selesai', 'gagal'])->default('tumbuh');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'kode'], 'tanam_kode_unik');
            $t->index(['village_id', 'tanggal_tanam'], 'tanam_tanggal_idx');
            $t->index(['village_id', 'status'], 'tanam_status_idx');
        });

        Schema::connection('operations')->create('panen', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'panen_desa_fk')->restrictOnDelete();
            $t->foreignId('tanam_id')->constrained('tanam', 'id', 'panen_tanam_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->decimal('jumlah_kg', 16, 3);
            $t->enum('mutu', ['A', 'B', 'C']);
            $t->decimal('harga_kg', 18, 2)->default(0);
            $t->decimal('pendapatan', 18, 2)->default(0);
            $t->string('foto', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'panen_tanggal_idx');
        });

        Schema::connection('operations')->create('saprodi', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'saprodi_desa_fk')->restrictOnDelete();
            $t->foreignId('tanam_id')->constrained('tanam', 'id', 'saprodi_tanam_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->enum('jenis', ['benih', 'pupuk', 'pestisida', 'tenaga_kerja', 'sewa_alat', 'lainnya']);
            $t->string('nama', 190);
            $t->decimal('jumlah', 16, 3);
            $t->string('satuan', 190)->default('kg');
            $t->decimal('biaya', 18, 2);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'saprodi_tanggal_idx');
        });

        Schema::connection('operations')->create('hama', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'hama_desa_fk')->restrictOnDelete();
            $t->foreignId('lahan_id')->constrained('lahan', 'id', 'hama_lahan_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->string('jenis_hama', 190);
            $t->enum('tingkat', ['ringan', 'sedang', 'berat', 'puso']);
            $t->text('tindakan')->nullable();
            $t->string('foto', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'hama_tanggal_idx');
        });

        Schema::connection('operations')->create('cuaca', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'cuaca_desa_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->decimal('curah_hujan_mm', 14, 2);
            $t->decimal('suhu_min', 14, 2)->nullable();
            $t->decimal('suhu_maks', 14, 2)->nullable();
            $t->decimal('kelembapan', 14, 2)->nullable();
            $t->string('sumber', 190);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'tanggal'], 'cuaca_tanggal_unik');
            $t->index(['village_id', 'tanggal'], 'cuaca_tanggal_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('cuaca');
        Schema::connection('operations')->dropIfExists('hama');
        Schema::connection('operations')->dropIfExists('saprodi');
        Schema::connection('operations')->dropIfExists('panen');
        Schema::connection('operations')->dropIfExists('tanam');
        Schema::connection('operations')->dropIfExists('lahan');
        Schema::connection('operations')->dropIfExists('petani');
        Schema::connection('operations')->dropIfExists('kelompok_tani');
    }
};
