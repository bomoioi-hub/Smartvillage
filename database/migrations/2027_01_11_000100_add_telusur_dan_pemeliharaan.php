<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Kode Kemendesa pada wilayah, kelompok dan versi firmware perangkat, serta catatan pemeliharaan perangkat. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('regions', fn (Blueprint $t) => $t->string('kemendesa_code', 20)->nullable()->after('bps_code')->comment('Kode Kemendesa, berbeda dari kode Kemendagri dan BPS'));
        Schema::table('region_changes', fn (Blueprint $t) => $t->enum('jenis', ['baru', 'ganti_nama', 'ganti_kode', 'pemekaran', 'penggabungan', 'nonaktif', 'aktif', 'kode_bps', 'kode_kemendesa'])->change());
        Schema::connection('operations')->table('perangkat', function (Blueprint $t) {
            $t->string('kelompok', 190)->nullable();
            $t->string('versi_firmware', 190)->nullable();
        });
        $master = config('database.connections.mysql.database');
        Schema::connection('operations')->create('pemeliharaan_perangkat', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'pemeliharaan_perangkat_desa_fk')->restrictOnDelete();
            $t->foreignId('perangkat_id')->constrained('perangkat', 'id', 'pemeliharaan_perangkat_perangkat_id_fk')->cascadeOnDelete();
            $t->date('tanggal');
            $t->enum('jenis', ['pemeriksaan', 'kalibrasi', 'penggantian_baterai', 'penggantian_suku_cadang', 'pembaruan_firmware']);
            $t->string('tindakan', 190);
            $t->string('petugas', 190);
            $t->decimal('biaya', 18, 2)->default(0);
            $t->date('berikutnya')->nullable();
            $t->text('keterangan')->nullable();
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'tanggal'], 'pemeliharaan_perangkat_tanggal_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('pemeliharaan_perangkat');
        Schema::connection('operations')->table('perangkat', fn (Blueprint $t) => $t->dropColumn(['kelompok', 'versi_firmware']));
        Schema::table('regions', fn (Blueprint $t) => $t->dropColumn('kemendesa_code'));
    }
};
