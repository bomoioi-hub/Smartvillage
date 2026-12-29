<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('komoditas', function (Blueprint $t) use ($master) {
            $t->id();
            $t->string('kode', 190);
            $t->string('nama', 190);
            $t->enum('kategori', ['pangan_pokok', 'sayur', 'buah', 'protein_hewani', 'protein_nabati', 'bumbu', 'perkebunan', 'lainnya']);
            $t->string('satuan', 190)->default('kg');
            $t->enum('metode_keluar', ['FIFO', 'FEFO'])->default('FEFO');
            $t->integer('umur_simpan_hari')->nullable();
            $t->foreignId('olahan_id')->nullable()->constrained('komoditas', 'id', 'komoditas_olahan_id_fk')->restrictOnDelete();
            $t->decimal('rendemen_persen', 14, 2)->nullable();
            $t->string('sumber_rendemen', 190)->nullable();
            $t->decimal('energi_kkal', 14, 2)->nullable();
            $t->decimal('protein_g', 14, 2)->nullable();
            $t->decimal('lemak_g', 14, 2)->nullable();
            $t->decimal('karbohidrat_g', 14, 2)->nullable();
            $t->string('sumber_data', 190)->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['kode'], 'komoditas_kode_unik');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('komoditas');
    }
};
