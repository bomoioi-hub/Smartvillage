<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('posyandu', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'posyandu_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('strata', ['pratama', 'madya', 'purnama', 'mandiri'])->nullable();
            $t->string('alamat', 190)->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['village_id', 'nama'], 'posyandu_nama_unik');
        });

        Schema::connection('operations')->create('kader', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'kader_desa_fk')->restrictOnDelete();
            $t->foreignId('posyandu_id')->constrained('posyandu', 'id', 'kader_posyandu_id_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->string('telepon', 190)->nullable();
            $t->boolean('aktif')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('jadwal_posyandu', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'jadwal_posyandu_desa_fk')->restrictOnDelete();
            $t->foreignId('posyandu_id')->constrained('posyandu', 'id', 'jadwal_posyandu_posyandu_id_fk')->restrictOnDelete();
            $t->dateTime('waktu');
            $t->string('kegiatan', 190);
            $t->string('keterangan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'waktu'], 'jadwal_posyandu_tanggal_idx');
        });

        Schema::connection('operations')->create('balita', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'balita_desa_fk')->restrictOnDelete();
            $t->foreignId('posyandu_id')->constrained('posyandu', 'id', 'balita_posyandu_id_fk')->restrictOnDelete();
            $t->text('nama');
            $t->text('nik')->nullable();
            $t->enum('jenis_kelamin', ['L', 'P']);
            $t->date('tanggal_lahir');
            $t->text('nama_ibu');
            $t->decimal('berat_lahir_kg', 14, 2)->nullable();
            $t->decimal('panjang_lahir_cm', 14, 2)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('pemeriksaan_balita', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pemeriksaan_balita_desa_fk')->restrictOnDelete();
            $t->foreignId('balita_id')->constrained('balita', 'id', 'pemeriksaan_balita_balita_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->decimal('berat_kg', 14, 2);
            $t->decimal('tinggi_cm', 14, 2);
            $t->enum('cara_ukur', ['telentang', 'berdiri']);
            $t->decimal('lingkar_kepala_cm', 14, 2)->nullable();
            $t->decimal('lila_cm', 14, 2)->nullable();
            $t->integer('usia_bulan')->nullable();
            $t->decimal('z_bbu', 14, 2)->nullable();
            $t->decimal('z_tbu', 14, 2)->nullable();
            $t->decimal('z_bbtb', 14, 2)->nullable();
            $t->string('indikasi_bbu', 190)->nullable();
            $t->string('indikasi_tbu', 190)->nullable();
            $t->string('indikasi_bbtb', 190)->nullable();
            $t->boolean('perlu_tinjauan')->default(0);
            $t->integer('ditinjau_oleh')->nullable();
            $t->text('catatan_tinjauan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'pemeriksaan_balita_tanggal_idx');
        });

        Schema::connection('operations')->create('imunisasi', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'imunisasi_desa_fk')->restrictOnDelete();
            $t->foreignId('balita_id')->constrained('balita', 'id', 'imunisasi_balita_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->string('jenis_vaksin', 190);
            $t->integer('dosis_ke')->default(1);
            $t->string('petugas', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'imunisasi_tanggal_idx');
        });

        Schema::connection('operations')->create('pmt', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pmt_desa_fk')->restrictOnDelete();
            $t->foreignId('balita_id')->constrained('balita', 'id', 'pmt_balita_id_fk')->restrictOnDelete();
            $t->date('tanggal');
            $t->string('jenis', 190);
            $t->string('jumlah', 190);
            $t->string('keterangan', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'pmt_tanggal_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('pmt');
        Schema::connection('operations')->dropIfExists('imunisasi');
        Schema::connection('operations')->dropIfExists('pemeriksaan_balita');
        Schema::connection('operations')->dropIfExists('balita');
        Schema::connection('operations')->dropIfExists('jadwal_posyandu');
        Schema::connection('operations')->dropIfExists('kader');
        Schema::connection('operations')->dropIfExists('posyandu');
    }
};
