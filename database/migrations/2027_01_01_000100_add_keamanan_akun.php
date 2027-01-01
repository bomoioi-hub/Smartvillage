<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Autentikasi dua langkah dan pencarian riwayat masuk. Hanya menambah kolom dan indeks. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->text('mfa_rahasia')->nullable()->after('password');
            $t->text('mfa_cadangan')->nullable()->after('mfa_rahasia')->comment('Hash kode cadangan');
            $t->timestamp('mfa_aktif_pada')->nullable()->after('mfa_cadangan');
            $t->unsignedBigInteger('mfa_langkah_terakhir')->nullable()->after('mfa_aktif_pada')->comment('Mencegah kode yang sama dipakai dua kali');
        });
        Schema::table('audit_log', fn (Blueprint $t) => $t->index(['objek', 'aksi', 'created_at'], 'audit_objek_aksi_idx'));
    }

    public function down(): void
    {
        Schema::table('audit_log', fn (Blueprint $t) => $t->dropIndex('audit_objek_aksi_idx'));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['mfa_rahasia', 'mfa_cadangan', 'mfa_aktif_pada', 'mfa_langkah_terakhir']));
    }
};
