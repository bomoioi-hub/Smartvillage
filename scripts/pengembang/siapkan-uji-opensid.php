<?php

/**
 * Menyiapkan basis data OpenSID tiruan untuk pengujian integrasi, memakai definisi tabel asli dari kode sumber OpenSID.
 * Isinya data rekaan. Skrip menolak berjalan bila nama basis data tidak berakhiran _uji.
 *
 *   php scripts/pengembang/siapkan-uji-opensid.php C:\sumber\OpenSID
 *   php scripts/pengembang/siapkan-uji-opensid.php --simulasi
 *
 * Mode --simulasi tidak memerlukan kode sumber OpenSID: tabelnya dibuat dari daftar kolom yang dibaca adapter.
 * Mode ini cukup untuk tes kontrak adapter, tetapi bukan bukti kecocokan dengan OpenSID sungguhan.
 *
 * Variabel lingkungan: OPENSID_UJI_HOST, OPENSID_UJI_PORT, OPENSID_UJI_DB, OPENSID_UJI_ADMIN, OPENSID_UJI_ADMIN_SANDI, OPENSID_UJI_SANDI (kata sandi akun baca).
 */

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$simulasi = ($argv[1] ?? '') === '--simulasi';
$sumber = rtrim($argv[1] ?? '', '/\\').'/donjo-app/models/migrations';
$db = getenv('OPENSID_UJI_DB') ?: 'opensid_uji';
if ((! $simulasi && ! is_dir("$sumber/struktur_tabel")) || ! str_ends_with($db, '_uji')) {
    exit("Berikan folder kode sumber OpenSID, dan pakai nama basis data berakhiran _uji.\n");
}
$k = ['driver' => 'mysql', 'host' => getenv('OPENSID_UJI_HOST') ?: '127.0.0.1', 'port' => getenv('OPENSID_UJI_PORT') ?: 3306, 'username' => getenv('OPENSID_UJI_ADMIN') ?: 'root', 'password' => getenv('OPENSID_UJI_ADMIN_SANDI') ?: '', 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_general_ci', 'prefix' => '', 'strict' => false, 'database' => null];
Config::set('database.connections.uji', $k);
DB::connection('uji')->statement("drop database if exists `$db`");
DB::connection('uji')->statement("create database `$db` character set utf8mb4 collate utf8mb4_general_ci");
Config::set('database.connections.uji.database', $db);
DB::purge('uji');
Config::set('database.default', 'uji');
DB::setDefaultConnection('uji');

// Sama dengan makro timesWithUserstamps pada AppServiceProvider OpenSID.
Blueprint::macro('timesWithUserstamps', function (): void {
    $this->timestamp('created_at')->nullable()->useCurrent();
    $this->integer('created_by')->nullable();
    $this->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
    $this->integer('updated_by')->nullable();
});

if ($simulasi) {
    $n = require __DIR__.'/skema-simulasi-opensid.php';
} else {
    $n = 0;
    foreach (glob("$sumber/struktur_tabel/*_create_*_table.php") as $f) {
        (require $f)->up();
        $n++;
    }
    // Tabel dan kolom yang ditambahkan migrasi bulanan OpenSID setelah struktur dasar.
    foreach (['Migrasi_2025010171.php' => ["Schema::create('keuangan_template'", "Schema::create('keuangan'"], 'Migrasi_2025110171.php' => ["Schema::table('pembangunan'"]] as $f => $awal) {
        $isi = file_get_contents("$sumber/$f");
        foreach ($awal as $a) {
            for ($i = strpos($isi, $a); $i !== false; $i = strpos($isi, $a, $i + 1)) {
                eval('use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;'.substr($isi, $i, strpos($isi, '});', $i) + 3 - $i));
            }
        }
    }
}

$desa = fn (string $nama) => DB::table('config')->insertGetId(['app_key' => bin2hex(random_bytes(8)), 'nama_desa' => $nama, 'kode_desa' => '9900000'.random_int(100, 999), 'nama_kecamatan' => 'Uji', 'kode_kecamatan' => '990000', 'nama_kabupaten' => 'Uji', 'kode_kabupaten' => '9900', 'nama_propinsi' => 'Uji', 'kode_propinsi' => '99']);
$kepala = $desa('Rekaan Satu');
$lain = $desa('Rekaan Dua');
DB::table('setting_aplikasi')->insert(['config_id' => $kepala, 'key' => 'current_version', 'value' => '2607.0.1', 'judul' => 'Versi']);
foreach (['tweb_penduduk_agama' => ['ISLAM', 'KRISTEN'], 'tweb_penduduk_pendidikan_kk' => ['TIDAK SEKOLAH', 'TAMAT SD'], 'tweb_penduduk_pekerjaan' => ['BELUM BEKERJA', 'PETANI']] as $t => $isi) {
    foreach ($isi as $i => $nama) {
        DB::table($t)->insert(['id' => $i + 1, 'nama' => $nama]);
    }
}
$orang = [];
foreach ([$kepala => 12, $lain => 5] as $c => $jml) {
    $w = DB::table('tweb_wil_clusterdesa')->insertGetId(['config_id' => $c, 'dusun' => 'Dusun Uji', 'rt' => '1', 'rw' => '1']);
    for ($i = 0; $i < $jml; $i++) {
        $orang[$c][] = DB::table('tweb_penduduk')->insertGetId(['config_id' => $c, 'nama' => "ORANG REKAAN $c-$i", 'nik' => sprintf('99%02d%012d', $c, $i), 'sex' => $i % 3 ? 1 : 2, 'tanggallahir' => (2020 - $i * 5).'-01-01', 'id_cluster' => $w, 'status_dasar' => $i === 11 ? 2 : 1, 'agama_id' => 1 + $i % 2, 'pendidikan_kk_id' => 1 + $i % 2, 'pekerjaan_id' => 1 + $i % 2]);
    }
    foreach (array_slice($orang[$c], 0, 3) as $i => $o) {
        DB::table('tweb_keluarga')->insert(['config_id' => $c, 'no_kk' => sprintf('98%02d%012d', $c, $i), 'nik_kepala' => $o, 'id_cluster' => $w]);
    }
    $j = DB::table('ref_jabatan')->insertGetId(['config_id' => $c, 'nama' => 'Kepala Desa']);
    DB::table('tweb_desa_pamong')->insert(['config_id' => $c, 'pamong_nama' => "Kades Rekaan $c", 'gelar_belakang' => 'S.P.', 'pamong_status' => 1, 'jabatan_id' => $j, 'pamong_nik' => '9900000000000001', 'urut' => 1]);
    $s = DB::table('tweb_surat_format')->insertGetId(['config_id' => $c, 'nama' => 'Keterangan Usaha', 'url_surat' => 'usaha-'.$c, 'kode_surat' => 'S-1']);
    DB::table('log_surat')->insert(['config_id' => $c, 'id_format_surat' => $s, 'id_pend' => $orang[$c][0], 'id_user' => 1, 'tanggal' => '2026-10-01 08:00:00', 'no_surat' => '1', 'verifikasi_operator' => 1, 'status' => 1]);
    DB::table('permohonan_surat')->insert(['config_id' => $c, 'id_pemohon' => $orang[$c][0], 'id_surat' => $s, 'isian_form' => '{}', 'status' => 1, 'created_at' => '2026-10-02 08:00:00', 'updated_at' => '2026-10-02 08:00:00']);
    DB::table('surat_masuk')->insert(['config_id' => $c, 'nomor_urut' => 1, 'tanggal_penerimaan' => '2026-09-01', 'nomor_surat' => 'M/1', 'pengirim' => 'Kecamatan', 'isi_singkat' => 'Undangan']);
    DB::table('surat_keluar')->insert(['config_id' => $c, 'nomor_urut' => 1, 'tanggal_surat' => '2026-09-02', 'nomor_surat' => 'K/1', 'tujuan' => 'Kecamatan', 'isi_singkat' => 'Balasan']);
    DB::table('inventaris_tanah')->insert(['config_id' => $c, 'nama_barang' => 'Tanah kantor desa', 'kode_barang' => 'T-1', 'register' => '1', 'luas' => 500, 'tahun_pengadaan' => 2010, 'letak' => 'Dusun Uji', 'hak' => 'Pakai', 'no_sertifikat' => '-', 'tanggal_sertifikat' => '2010-01-01', 'penggunaan' => 'Kantor', 'asal' => 'Hibah', 'harga' => 100000000, 'keterangan' => '-', 'visible' => 1, 'status' => 0]);
    DB::table('pembangunan')->insert(['config_id' => $c, 'judul' => 'Rabat beton', 'slug' => "rabat-$c", 'sumber_dana' => '["Dana Desa"]', 'anggaran' => 50000000, 'tahun_anggaran' => 2026, 'pelaksana_kegiatan' => 'TPK', 'lokasi' => 'Dusun Uji', 'status' => 1]);
}
DB::table('keuangan_template')->insert([['uuid' => '4', 'parent_uuid' => null, 'uraian' => 'Pendapatan'], ['uuid' => '4.2', 'parent_uuid' => '4', 'uraian' => 'Transfer'], ['uuid' => '4.2.1', 'parent_uuid' => '4.2', 'uraian' => 'Dana Desa'], ['uuid' => '4.2.1.01', 'parent_uuid' => '4.2.1', 'uraian' => 'Dana Desa']]);
foreach (['4' => 900, '4.2' => 900, '4.2.1' => 900, '4.2.1.01' => 900] as $u => $v) {
    DB::table('keuangan')->insert(['config_id' => $kepala, 'template_uuid' => $u, 'tahun' => 2026, 'anggaran' => $v * 1000000, 'realisasi' => $v * 500000]);
}
$sandi = getenv('OPENSID_UJI_SANDI') ?: exit("Isi OPENSID_UJI_SANDI.\n");
foreach (['uji_baca' => 'select', 'uji_tulis' => 'select, insert, update'] as $u => $hak) {
    foreach (['localhost', '127.0.0.1'] as $h) {
        // MySQL tidak mengenal "create or replace user" milik MariaDB.
        DB::statement("drop user if exists '$u'@'$h'");
        DB::statement("create user '$u'@'$h' identified by ".DB::getPdo()->quote($sandi));
        DB::statement("grant $hak on `$db`.* to '$u'@'$h'");
    }
}
echo "$n tabel OpenSID dibuat pada $db, versi server ".DB::selectOne('select version() v')->v.".\n";
