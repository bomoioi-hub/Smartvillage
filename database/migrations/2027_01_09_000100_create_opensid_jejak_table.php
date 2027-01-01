<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Keadaan sebelum tiap sinkronisasi, agar impor terakhir dapat dibatalkan. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opensid_jejak', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sinkron_id')->constrained('opensid_sinkron')->cascadeOnDelete();
            $t->string('entitas', 60);
            $t->string('external_id', 80);
            $t->unsignedBigInteger('lokal_id');
            $t->enum('aksi', ['baru', 'berubah', 'dihapus']);
            // Terenkripsi karena dapat memuat nama aparatur.
            $t->longText('sebelum')->nullable();
            $t->char('hash_sesudah', 64)->nullable();
            $t->string('hash_sumber_lama', 64)->nullable();
            $t->string('hash_lokal_lama', 64)->nullable();
        });
        Schema::table('opensid_sinkron', fn (Blueprint $t) => $t->timestamp('dibatalkan_pada')->nullable());
        Schema::table('opensid_koneksi', fn (Blueprint $t) => $t->json('skema')->nullable());
    }

    public function down(): void
    {
        Schema::table('opensid_koneksi', fn (Blueprint $t) => $t->dropColumn('skema'));
        Schema::table('opensid_sinkron', fn (Blueprint $t) => $t->dropColumn('dibatalkan_pada'));
        Schema::dropIfExists('opensid_jejak');
    }
};
