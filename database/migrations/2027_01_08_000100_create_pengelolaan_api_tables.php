<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Catatan pemakaian API dan webhook keluar. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_api', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->unsignedBigInteger('token_id')->nullable();
            $t->string('metode', 8);
            // Hanya jalur, tanpa parameter kueri, karena pencarian dapat memuat nama orang.
            $t->string('jalur', 190);
            $t->unsignedSmallInteger('status');
            $t->unsignedInteger('durasi_ms');
            $t->string('ip', 45)->nullable();
            $t->timestamp('created_at')->index();
        });
        Schema::create('webhook', function (Blueprint $t) {
            $t->id();
            $t->foreignId('village_id')->constrained('villages')->cascadeOnDelete();
            $t->string('nama', 120);
            $t->string('url', 500);
            $t->json('peristiwa');
            $t->text('rahasia');
            $t->boolean('aktif')->default(true);
            $t->unsignedInteger('gagal_beruntun')->default(0);
            $t->foreignId('created_by')->nullable();
            $t->timestamps();
        });
        Schema::create('webhook_kiriman', function (Blueprint $t) {
            $t->id();
            $t->foreignId('webhook_id')->constrained('webhook')->cascadeOnDelete();
            $t->uuid('kunci')->unique();
            $t->string('peristiwa', 120);
            $t->json('isi');
            $t->enum('status', ['menunggu', 'terkirim', 'gagal'])->default('menunggu');
            $t->unsignedTinyInteger('percobaan')->default(0);
            $t->unsignedSmallInteger('kode_http')->nullable();
            $t->string('pesan', 300)->nullable();
            $t->timestamp('coba_pada')->nullable();
            $t->timestamps();
            $t->index(['status', 'coba_pada']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_kiriman');
        Schema::dropIfExists('webhook');
        Schema::dropIfExists('log_api');
    }
};
