<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Jumlah penduduk per desa dihitung pada setiap daftar; indeks ini menghindari pembacaan seluruh baris. */
return new class extends Migration
{
    public function up(): void { Schema::connection('operations')->table('penduduk', fn (Blueprint $t) => $t->index(['village_id', 'deleted_at'], 'penduduk_desa_hapus_index')); }

    public function down(): void { Schema::connection('operations')->table('penduduk', fn (Blueprint $t) => $t->dropIndex('penduduk_desa_hapus_index')); }
};
