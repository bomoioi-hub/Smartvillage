<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('sekolah', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'sekolah_desa_fk')->restrictOnDelete();
            $t->string('npsn', 190)->nullable();
            $t->string('nama', 190);
            $t->enum('jenjang', ['PAUD', 'SD', 'MI', 'SMP', 'MTs', 'SMA', 'SMK', 'MA']);
            $t->string('kepala_sekolah', 190)->nullable();
            $t->string('telepon', 190)->nullable();
            $t->string('alamat', 190)->nullable();
            $t->integer('penerima_mbg')->default(0);
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('kelas_agregat', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'kelas_agregat_desa_fk')->restrictOnDelete();
            $t->foreignId('sekolah_id')->constrained('sekolah', 'id', 'kelas_agregat_sekolah_id_fk')->restrictOnDelete();
            $t->string('tahun_ajaran', 190);
            $t->string('nama_kelas', 190);
            $t->integer('siswa_laki')->default(0);
            $t->integer('siswa_perempuan')->default(0);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('jadwal_makan', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'jadwal_makan_desa_fk')->restrictOnDelete();
            $t->foreignId('sekolah_id')->constrained('sekolah', 'id', 'jadwal_makan_sekolah_id_fk')->restrictOnDelete();
            $t->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu']);
            $t->time('jam');
            $t->integer('jumlah_porsi');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('jadwal_makan');
        Schema::connection('operations')->dropIfExists('kelas_agregat');
        Schema::connection('operations')->dropIfExists('sekolah');
    }
};
