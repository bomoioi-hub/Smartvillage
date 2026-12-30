<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $master = config('database.connections.mysql.database');

        Schema::connection('operations')->create('village_ranking_scopes', function (Blueprint $t) use ($master) {
            $t->id();
            $t->string('nama', 190);
            $t->enum('jenis', ['kawasan', 'kelompok']);
            $t->string('dasar', 190)->nullable();
            $t->text('anggota');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('village_ranking_snapshots', function (Blueprint $t) use ($master) {
            $t->id();
            $t->string('nama', 190);
            $t->string('metrik', 190);
            $t->enum('jenis_skor', ['resmi', 'internal']);
            $t->string('metodologi', 190);
            $t->integer('tahun');
            $t->enum('tingkat', ['nasional', 'provinsi', 'kabupaten', 'kecamatan', 'kawasan', 'kelompok']);
            $t->string('wilayah_kode', 190)->nullable();
            $t->string('wilayah_nama', 190)->nullable();
            $t->integer('populasi');
            $t->integer('terdaftar')->nullable();
            $t->decimal('rata_rata', 14, 4)->nullable();
            $t->boolean('diterbitkan')->default(0);
            $t->dateTime('dihitung_pada');
            $t->foreignId('created_by')->nullable()->index();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::connection('operations')->create('village_rankings', function (Blueprint $t) use ($master) {
            $t->id();
            $t->foreignId('village_id')->constrained("$master.villages", 'id', 'village_rankings_desa_fk')->restrictOnDelete();
            $t->foreignId('snapshot_id')->constrained('village_ranking_snapshots', 'id', 'village_rankings_snapshot_id_fk')->cascadeOnDelete();
            $t->integer('peringkat');
            $t->decimal('skor', 14, 4);
            $t->string('status_desa', 190)->nullable();
            $t->decimal('skor_sebelumnya', 14, 4)->nullable();
            $t->decimal('perubahan_skor', 14, 4)->nullable();
            $t->decimal('perubahan_persen', 14, 4)->nullable();
            $t->integer('perubahan_peringkat')->nullable();
            $t->string('sumber', 190)->nullable();
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        // Batasan gabungan yang tidak dapat dinyatakan pada module.php.
        Schema::connection('operations')->table('village_ranking_snapshots', fn (Blueprint $t) => $t->index(['metrik', 'tahun', 'tingkat', 'wilayah_kode'], 'ranking_snapshots_cari_idx'));
        Schema::connection('operations')->table('village_rankings', fn (Blueprint $t) => $t->unique(['snapshot_id', 'village_id'], 'rankings_desa_unik'));
    }

    public function down(): void
    {
        Schema::connection('operations')->dropIfExists('village_rankings');
        Schema::connection('operations')->dropIfExists('village_ranking_snapshots');
        Schema::connection('operations')->dropIfExists('village_ranking_scopes');
    }
};
