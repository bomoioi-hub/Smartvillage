<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Basis data smart_village_master: wilayah, pengguna, hak akses, konfigurasi, integrasi, audit. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('parent_id')->nullable()->constrained('regions')->restrictOnDelete();
            $t->enum('level', ['provinsi', 'kabupaten', 'kecamatan', 'desa', 'dusun', 'rw', 'rt']);
            $t->string('code', 30)->unique();
            $t->string('name', 120);
            $t->string('path', 190)->default('')->index();
            $t->timestamps();
            $t->index(['level', 'name']);
        });
        Schema::create('villages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('region_id')->unique()->constrained('regions')->restrictOnDelete();
            $t->string('slug', 120)->unique();
            $t->string('name', 120);
            $t->string('logo')->nullable();
            $t->string('head_name', 120)->nullable();
            $t->string('address')->nullable();
            $t->string('phone', 40)->nullable();
            $t->string('email', 120)->nullable();
            $t->string('website')->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->text('history')->nullable();
            $t->text('vision')->nullable();
            $t->text('mission')->nullable();
            $t->boolean('active')->default(true);
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
        });
        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('key', 60)->unique();
            $t->string('name', 100);
            $t->enum('scope', ['nasional', 'provinsi', 'kabupaten', 'kecamatan', 'desa']);
            $t->boolean('is_system')->default(false);
            $t->timestamps();
        });
        Schema::create('permissions', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120)->unique();
        });
        Schema::create('permission_role', function (Blueprint $t) {
            $t->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $t->foreignId('role_id')->constrained()->cascadeOnDelete();
            $t->primary(['role_id', 'permission_id']);
        });
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('username', 60)->unique();
            $t->string('email')->nullable()->unique();
            $t->string('phone', 40)->nullable();
            $t->string('password');
            $t->foreignId('role_id')->constrained()->restrictOnDelete();
            $t->foreignId('region_id')->nullable()->constrained('regions')->restrictOnDelete();
            $t->foreignId('village_id')->nullable()->constrained()->restrictOnDelete();
            $t->string('ref_type', 40)->nullable()->comment('Pembatasan tambahan: sekolah atau unit_usaha');
            $t->unsignedBigInteger('ref_id')->nullable();
            $t->boolean('active')->default(true);
            $t->boolean('must_change_password')->default(false);
            $t->timestamp('last_login_at')->nullable();
            $t->rememberToken();
            $t->foreignId('created_by')->nullable();
            $t->foreignId('updated_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['village_id', 'role_id']);
        });
        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });
        Schema::create('modul', function (Blueprint $t) {
            $t->string('kunci', 40)->primary();
            $t->string('nama', 100);
            $t->string('versi', 20)->default('1.0.0');
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });
        Schema::create('modul_desa', function (Blueprint $t) {
            $t->foreignId('village_id')->constrained()->cascadeOnDelete();
            $t->string('modul_kunci', 40);
            $t->boolean('aktif')->default(true);
            $t->primary(['village_id', 'modul_kunci']);
            $t->foreign('modul_kunci')->references('kunci')->on('modul')->cascadeOnDelete();
        });
        Schema::create('pengaturan', function (Blueprint $t) {
            $t->string('kunci', 80)->primary();
            $t->text('nilai')->nullable();
            $t->timestamps();
        });
        Schema::create('opensid_koneksi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('village_id')->unique()->constrained()->cascadeOnDelete();
            $t->enum('metode', ['http', 'database']);
            $t->string('base_url')->nullable();
            $t->string('db_host')->nullable();
            $t->unsignedSmallInteger('db_port')->nullable();
            $t->string('db_name')->nullable();
            $t->string('db_username')->nullable();
            $t->text('db_password')->nullable()->comment('Terenkripsi dengan APP_KEY');
            $t->unsignedInteger('config_id')->nullable()->comment('config.id pada OpenSID, untuk basis data gabungan');
            $t->unsignedSmallInteger('interval_menit')->default(1440);
            $t->enum('kebijakan_konflik', ['opensid', 'tinjau'])->default('opensid');
            $t->boolean('aktif')->default(true);
            $t->enum('status', ['belum_diuji', 'terhubung', 'gagal'])->default('belum_diuji');
            $t->string('versi_opensid', 60)->nullable();
            $t->text('pesan')->nullable();
            $t->timestamp('terakhir_berhasil')->nullable();
            $t->timestamps();
        });
        Schema::create('opensid_sinkron', function (Blueprint $t) {
            $t->id();
            $t->foreignId('village_id')->constrained()->cascadeOnDelete();
            $t->enum('pemicu', ['manual', 'terjadwal']);
            $t->enum('status', ['berjalan', 'berhasil', 'sebagian', 'gagal']);
            $t->unsignedTinyInteger('percobaan')->default(1);
            $t->json('rincian')->nullable();
            $t->text('pesan')->nullable();
            $t->foreignId('user_id')->nullable();
            $t->timestamp('mulai');
            $t->timestamp('selesai')->nullable();
            $t->index(['village_id', 'mulai']);
        });
        Schema::create('opensid_pemetaan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('village_id')->constrained()->cascadeOnDelete();
            $t->string('entitas', 60);
            $t->string('external_id', 80);
            $t->unsignedBigInteger('lokal_id');
            $t->char('hash_sumber', 64);
            $t->char('hash_lokal', 64);
            $t->timestamps();
            $t->unique(['village_id', 'entitas', 'external_id'], 'pemetaan_unik');
        });
        Schema::create('opensid_konflik', function (Blueprint $t) {
            $t->id();
            $t->foreignId('village_id')->constrained()->cascadeOnDelete();
            $t->string('entitas', 60);
            $t->string('external_id', 80);
            $t->unsignedBigInteger('lokal_id');
            $t->json('data_opensid');
            $t->json('data_lokal');
            $t->enum('status', ['terbuka', 'pakai_opensid', 'pakai_lokal'])->default('terbuka');
            $t->foreignId('diselesaikan_oleh')->nullable();
            $t->timestamps();
            $t->index(['village_id', 'status']);
        });
        Schema::create('audit_log', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->nullable()->index();
            $t->unsignedBigInteger('village_id')->nullable();
            $t->string('aksi', 40);
            $t->string('objek', 100);
            $t->string('objek_id', 60)->nullable();
            $t->json('perubahan')->nullable();
            $t->string('ip', 45)->nullable();
            $t->string('agen')->nullable();
            $t->timestamp('created_at')->useCurrent();
            $t->index(['village_id', 'created_at']);
            $t->index(['objek', 'objek_id']);
        });
        Schema::create('notifikasi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('village_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('jenis', 40);
            $t->enum('tingkat', ['info', 'peringatan', 'bahaya'])->default('info');
            $t->string('judul', 190);
            $t->text('isi')->nullable();
            $t->string('url')->nullable();
            $t->string('kunci', 120)->nullable()->comment('Mencegah notifikasi ganda');
            $t->timestamp('dibaca_pada')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'kunci']);
            $t->index(['user_id', 'dibaca_pada']);
        });
        Schema::create('backup', function (Blueprint $t) {
            $t->id();
            $t->string('berkas', 190)->unique();
            $t->enum('pemicu', ['manual', 'terjadwal', 'pra_restore']);
            $t->unsignedBigInteger('ukuran')->default(0);
            $t->char('sha256', 64)->nullable();
            $t->enum('status', ['berhasil', 'gagal']);
            $t->text('pesan')->nullable();
            $t->timestamp('diverifikasi_pada')->nullable();
            $t->foreignId('user_id')->nullable();
            $t->timestamps();
        });
        Schema::create('jobs', function (Blueprint $t) {
            $t->id();
            $t->string('queue')->index();
            $t->longText('payload');
            $t->unsignedTinyInteger('attempts');
            $t->unsignedInteger('reserved_at')->nullable();
            $t->unsignedInteger('available_at');
            $t->unsignedInteger('created_at');
        });
        Schema::create('failed_jobs', function (Blueprint $t) {
            $t->id();
            $t->string('uuid')->unique();
            $t->text('connection');
            $t->text('queue');
            $t->longText('payload');
            $t->longText('exception');
            $t->timestamp('failed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        foreach (['failed_jobs', 'jobs', 'backup', 'notifikasi', 'audit_log', 'opensid_konflik', 'opensid_pemetaan', 'opensid_sinkron', 'opensid_koneksi', 'pengaturan', 'modul_desa', 'modul', 'sessions', 'users', 'permission_role', 'permissions', 'roles', 'villages', 'regions'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
