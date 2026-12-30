<?php
$ds = 'cuaca,statistik_bps,idm,indeks_desa,sdgs';
return ['key' => 'integrasi', 'nama' => 'API Integration Hub', 'ikon' => 'plug', 'urutan' => 88, 'menu' => [
    ['label' => 'Katalog dan Konektor', 'ikon' => 'plug', 'route' => 'integrasi.index', 'izin' => 'integrasi.api_providers.lihat'],
    ['label' => 'Sinkronisasi', 'ikon' => 'arrow-repeat', 'route' => 'integrasi.sinkron', 'izin' => 'integrasi.api_sync_logs.lihat'],
    ['label' => 'Impor Data Resmi', 'ikon' => 'file-earmark-arrow-up', 'route' => 'integrasi.impor', 'izin' => 'integrasi.api_import_batches.lihat'],
], 'resources' => [
    'data_source_references' => ['label' => 'Rujukan Sumber Data', 'ikon' => 'bookmark-check', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'nama' => 'str|Nama sumber|!*', 'pemilik' => 'str|Pemilik|!*', 'regulasi' => 'str|Regulasi atau dokumen|*', 'url' => 'str|Tautan|!', 'diperiksa_pada' => 'date|Diperiksa pada|!*', 'catatan' => 'text|Catatan|',
    ]],
    'api_providers' => ['label' => 'Penyedia Layanan', 'ikon' => 'hdd-network', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'kode' => 'str|Kode|!*u', 'nama' => 'str|Nama layanan|!*', 'pemilik' => 'str|Pemilik|!*', 'adapter' => 'enum:bmkg,bps,json,berkas|Jenis konektor|!*?', 'base_url' => 'str|Base URL||| Hanya HTTPS dengan nama host publik.', 'dokumentasi_url' => 'str|Dokumentasi resmi|', 'ketersediaan' => 'enum:api_resmi_terverifikasi,memerlukan_api_key,memerlukan_kerja_sama,memerlukan_otorisasi,data_publik_tersedia,import_file,belum_tersedia,tidak_aktif|Ketersediaan|!*?',
        'autentikasi' => 'enum:tanpa,bearer,header,query,path|Autentikasi|!|tanpa', 'nama_parameter_kunci' => 'str|Nama header atau parameter kunci|', 'timeout_detik' => 'int|Timeout (detik)|!|15', 'batas_per_menit' => 'int|Batas permintaan per menit|!|30', 'percobaan' => 'int|Percobaan maksimum|!|3', 'cache_menit' => 'int|Cache (menit)|!|60', 'versi_data' => 'str|Versi data|', 'aktif' => 'bool|Aktif|*?|0', 'status_layanan' => 'enum:belum_diuji,terhubung,gagal,diputus_sementara|Status layanan|~*?|belum_diuji', 'terakhir_diuji' => 'datetime|Terakhir diuji|~', 'pesan' => 'str|Pesan terakhir|~', 'catatan' => 'text|Catatan|',
    ]],
    'api_endpoints' => ['label' => 'Endpoint', 'ikon' => 'signpost', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'provider_id' => 'fk:integrasi.api_providers|Penyedia|!*?', 'kode' => 'str|Kode|!*', 'nama' => 'str|Nama|!*', 'metode_http' => 'enum:GET|Metode HTTP|!|GET', 'jalur' => 'str|Jalur|!*||Boleh memuat {kode_kemendagri}, {kode_bps}, {kode_bps_provinsi}, {tahun}, dan {kunci}.', 'dataset' => "enum:$ds|Dataset|!*?", 'jalur_data' => 'str|Letak data dalam respons||| Notasi titik, misalnya data.0.items.', 'kolom_wajib' => 'str|Kolom wajib pada respons||| Pisahkan dengan koma.', 'aktif' => 'bool|Aktif|*|1',
    ]],
    'api_credentials' => ['label' => 'Kredensial API', 'judul' => 'petunjuk', 'tenant' => false, 'sembunyi' => true, 'sistem' => true, 'fields' => ['provider_id' => 'fk:integrasi.api_providers|Penyedia|!^', 'kunci' => 'enc|Kunci API|!', 'petunjuk' => 'str|Empat karakter terakhir|!*']],
    'api_data_mappings' => ['label' => 'Pemetaan Kolom', 'ikon' => 'shuffle', 'judul' => 'kolom_lokal', 'tenant' => false, 'fields' => [
        'endpoint_id' => 'fk:integrasi.api_endpoints|Endpoint|!*?', 'kolom_sumber' => 'str|Kolom sumber|!*', 'kolom_lokal' => 'str|Kolom lokal|!*', 'transformasi' => 'enum:tanpa,angka,persen_ke_rasio,rasio_ke_persen,tanggal,huruf_kecil|Transformasi|!*|tanpa',
    ]],
    'api_sync_jobs' => ['label' => 'Jadwal Sinkronisasi', 'ikon' => 'calendar-event', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'endpoint_id' => 'fk:integrasi.api_endpoints|Endpoint|!*?', 'nama' => 'str|Nama|!*', 'jadwal' => 'enum:manual,per_12_jam,harian,mingguan,bulanan|Jadwal|!*?|manual', 'mode' => 'enum:incremental,penuh|Mode|!*|incremental', 'perlu_persetujuan' => 'bool|Perlu persetujuan sebelum diterapkan|*|1', 'aktif' => 'bool|Aktif|*?|0', 'berikutnya' => 'datetime|Jadwal berikutnya|~*', 'terakhir' => 'datetime|Terakhir berjalan|~*',
    ]],
    'api_sync_logs' => ['label' => 'Riwayat Sinkronisasi', 'ikon' => 'clock-history', 'judul' => 'mulai', 'tanggal' => 'mulai', 'tenant' => false, 'sistem' => true, 'ringan' => true, 'fields' => [
        'job_id' => 'fk:integrasi.api_sync_jobs|Pekerjaan|*?^', 'provider_id' => 'fk:integrasi.api_providers|Penyedia|*?^', 'mulai' => 'datetime|Mulai|!*', 'selesai' => 'datetime|Selesai|', 'pemicu' => 'enum:manual,terjadwal,uji|Pemicu|!*|manual', 'status' => 'enum:berjalan,berhasil,sebagian,gagal|Status|!*?', 'permintaan' => 'int|Permintaan|!*|0', 'percobaan' => 'int|Percobaan|!*|1', 'baru' => 'int|Baru|!*|0', 'berubah' => 'int|Berubah|!*|0', 'tetap' => 'int|Tetap|!*|0', 'konflik' => 'int|Konflik|!*|0', 'tidak_valid' => 'int|Tidak valid|!*|0', 'pesan' => 'text|Pesan|',
    ]],
    'api_import_batches' => ['label' => 'Riwayat Impor', 'ikon' => 'file-earmark-arrow-up', 'judul' => 'nama', 'tenant' => false, 'sistem' => true, 'fields' => [
        'nama' => 'str|Nama|!*', 'dataset' => "enum:$ds|Dataset|!*?", 'asal' => 'enum:berkas,api|Asal|!*?|berkas', 'log_id' => 'fk:integrasi.api_sync_logs|Riwayat sinkronisasi|^', 'sumber' => 'str|Sumber data|!*', 'tahun' => 'int|Periode data|*', 'checksum' => 'hash|Checksum|', 'status' => 'enum:pratinjau,diterapkan,ditolak|Status|!*?|pratinjau', 'jumlah' => 'int|Jumlah baris|!*|0', 'ringkasan' => 'json|Ringkasan|', 'diputuskan_oleh' => 'str|Diputuskan oleh|*', 'diputuskan_pada' => 'datetime|Diputuskan pada|',
    ]],
    'api_import_rows' => ['label' => 'Baris Impor', 'judul' => 'kode_wilayah', 'tenant' => false, 'sembunyi' => true, 'sistem' => true, 'ringan' => true, 'fields' => [
        'batch_id' => 'fk:integrasi.api_import_batches|Impor|!^', 'nomor' => 'int|Baris|!*', 'kode_wilayah' => 'str|Kode Kemendagri|*', 'desa_id' => 'int|ID desa|', 'data' => 'json|Data|', 'tindakan' => 'enum:baru,berubah,tetap,konflik,tidak_valid|Hasil pemeriksaan|!*?', 'pesan' => 'str|Keterangan|*',
    ]],
    'api_data_conflicts' => ['label' => 'Konflik Data', 'ikon' => 'exclamation-diamond', 'judul' => 'kode_wilayah', 'tenant' => false, 'sistem' => true, 'fields' => [
        'batch_id' => 'fk:integrasi.api_import_batches|Impor|!*^', 'dataset' => "enum:$ds|Dataset|!*?", 'kode_wilayah' => 'str|Kode Kemendagri|!*', 'desa_id' => 'int|ID desa|!', 'data_lokal' => 'json|Data lokal|', 'data_sumber' => 'json|Data sumber|', 'status' => 'enum:terbuka,pakai_sumber,pakai_lokal|Status|!*?|terbuka', 'diselesaikan_oleh' => 'str|Diselesaikan oleh|*',
    ]],
    'data_eksternal' => ['label' => 'Data dari API', 'judul' => 'kunci', 'tenant' => false, 'sembunyi' => true, 'sistem' => true, 'ringan' => true, 'fields' => [
        'dataset' => "enum:$ds|Dataset|!*?", 'kode_wilayah' => 'str|Kode wilayah|!*', 'kunci' => 'str|Kunci|!*', 'periode' => 'str|Periode|*', 'nilai' => 'dec4|Nilai|*', 'satuan' => 'str|Satuan|', 'isi' => 'json|Isi|', 'sumber' => 'str|Sumber|!*', 'versi_data' => 'str|Versi|', 'diambil_pada' => 'datetime|Diambil pada|!*', 'checksum' => 'str|Checksum|!', 'status_validasi' => 'enum:valid,tidak_valid|Validasi|!|valid', 'status_verifikasi' => 'enum:belum,terverifikasi|Verifikasi|!|belum',
    ]],
]];
