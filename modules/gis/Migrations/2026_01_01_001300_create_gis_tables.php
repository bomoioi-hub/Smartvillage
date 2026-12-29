<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('objek_peta', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'objek_peta_desa_fk')->restrictOnDelete();
            $t->string('nama', 190);
            $t->enum('lapisan', ['batas_desa', 'batas_dusun', 'batas_rw', 'batas_rt', 'kantor_desa', 'jalan', 'jembatan', 'irigasi', 'fasilitas_umum', 'lainnya']);
            $t->json('geometri');
            $t->decimal('luas_m2', 14, 2)->nullable();
            $t->decimal('panjang_m', 14, 2)->nullable();
            $t->string('warna', 190)->default('#0f766e');
            $t->text('keterangan')->nullable();
            $t->boolean('publik')->default(1);
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('objek_peta');
    }
};
