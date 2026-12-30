<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Kolom untuk portal berita gabungan. Berita lama masuk kategori umum. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('operations')->table('berita', function (Blueprint $t) {
            $t->enum('kategori', ['umum', 'pemerintahan', 'pembangunan', 'pertanian', 'ekonomi', 'kesehatan', 'pendidikan', 'lingkungan', 'sosial_budaya'])->default('umum')->after('jenis');
            $t->string('ringkasan', 190)->nullable()->after('judul');
            $t->string('penulis', 190)->nullable()->after('gambar');
            $t->boolean('utama')->default(false)->after('status');
            $t->index(['status', 'terbit_pada'], 'berita_terbit_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->table('berita', function (Blueprint $t) {
            $t->dropIndex('berita_terbit_idx');
            $t->dropColumn(['kategori', 'ringkasan', 'penulis', 'utama']);
        });
    }
};
