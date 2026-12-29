<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('hasil_ai', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'hasil_ai_desa_fk')->restrictOnDelete();
            $t->string('jenis', 190);
            $t->string('judul', 190);
            $t->string('metode', 190)->nullable();
            $t->string('sumber', 190);
            $t->string('periode', 190)->nullable();
            $t->integer('jumlah_data');
            $t->decimal('mae', 14, 4)->nullable();
            $t->decimal('mape', 14, 2)->nullable();
            $t->enum('status', ['berhasil', 'data_kurang', 'gagal']);
            $t->json('hasil')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'status'], 'hasil_ai_status_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('hasil_ai');
    }
};
