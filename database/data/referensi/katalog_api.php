<?php

/** Katalog sumber data. Hanya endpoint yang memiliki dokumentasi resmi yang dicantumkan; sisanya diberi status apa adanya. */
$hari = '2026-12-30';

return [
    'rujukan' => [
        ['nama' => 'Kode dan Data Wilayah Administrasi Pemerintahan', 'pemilik' => 'Kementerian Dalam Negeri', 'regulasi' => 'Kepmendagri Nomor 300.2.2-2430 Tahun 2025', 'url' => 'https://ditjenbinaadwil.kemendagri.go.id/peraturan/keputusan-menteri-dalam-negeri-300.2.2-2430-2025-228', 'diperiksa_pada' => $hari, 'catatan' => 'Paket bawaan aplikasi adalah transkripsi komunitas dari proyek cahyadsn/wilayah.'],
        ['nama' => 'Indeks Desa', 'pemilik' => 'Kementerian Desa dan Pembangunan Daerah Tertinggal', 'regulasi' => 'Permendesa PDTT Nomor 9 Tahun 2024', 'url' => 'https://peraturan.bpk.go.id/Details/307189/permendesa-pdtt-no-9-tahun-2024', 'diperiksa_pada' => $hari],
        ['nama' => 'Indeks Desa Membangun', 'pemilik' => 'Kementerian Desa, PDT, dan Transmigrasi', 'regulasi' => 'Permendesa PDTT Nomor 2 Tahun 2016 (dicabut)', 'url' => 'https://peraturan.bpk.go.id/Download/142786/Permendesa%20Nomor%202%20Tahun%202016.pdf', 'diperiksa_pada' => $hari],
        ['nama' => 'SDGs Desa', 'pemilik' => 'Kementerian Desa dan Pembangunan Daerah Tertinggal', 'regulasi' => 'Permendesa PDT Nomor 13 Tahun 2025', 'url' => 'https://peraturan.bpk.go.id/Download/405906/Permen%20Desa_dan_PDT_Nomor_13_Tahun_2025.pdf', 'diperiksa_pada' => $hari, 'catatan' => 'Lampiran indikator belum terbaca saat rilis disusun.'],
        ['nama' => 'Prakiraan cuaca kelurahan dan desa', 'pemilik' => 'Badan Meteorologi, Klimatologi, dan Geofisika', 'regulasi' => null, 'url' => 'https://www.bmkg.go.id/data/prakiraan-cuaca', 'diperiksa_pada' => $hari],
        ['nama' => 'WebAPI BPS', 'pemilik' => 'Badan Pusat Statistik', 'regulasi' => null, 'url' => 'https://webapi.bps.go.id/developer/', 'diperiksa_pada' => $hari],
    ],
    'penyedia' => [
        ['kode' => 'BMKG', 'nama' => 'BMKG Prakiraan Cuaca', 'pemilik' => 'Badan Meteorologi, Klimatologi, dan Geofisika', 'adapter' => 'bmkg', 'base_url' => 'https://www.bmkg.go.id', 'dokumentasi_url' => 'https://www.bmkg.go.id/data/prakiraan-cuaca', 'ketersediaan' => 'api_resmi_terverifikasi', 'autentikasi' => 'tanpa', 'timeout_detik' => 15, 'batas_per_menit' => 30, 'percobaan' => 3, 'cache_menit' => 180, 'aktif' => false,
            'catatan' => 'Tanpa kunci. BMKG membatasi 60 permintaan per menit per alamat IP dan mewajibkan pencantuman BMKG sebagai sumber.',
            'endpoint' => [['kode' => 'cuaca-desa', 'nama' => 'Prakiraan cuaca desa', 'jalur' => '/publik/cuaca/{kode_kemendagri}', 'dataset' => 'cuaca', 'jalur_data' => 'data.0.cuaca', 'kolom_wajib' => 'local_datetime,t,hu,weather_desc', 'jadwal' => 'per_12_jam']]],
        ['kode' => 'BPS', 'nama' => 'BPS WebAPI', 'pemilik' => 'Badan Pusat Statistik', 'adapter' => 'bps', 'base_url' => 'https://webapi.bps.go.id', 'dokumentasi_url' => 'https://webapi.bps.go.id/documentation', 'ketersediaan' => 'memerlukan_api_key', 'autentikasi' => 'path', 'nama_parameter_kunci' => 'key', 'timeout_detik' => 20, 'batas_per_menit' => 30, 'percobaan' => 3, 'cache_menit' => 1440, 'aktif' => false,
            'catatan' => 'Kunci diperoleh dengan mendaftar pada portal pengembang BPS. Menurut spesifikasi OpenAPI BPS, indikator strategis hanya tersedia untuk pusat dan provinsi, bukan desa. Kode BPS provinsi harus terisi pada master wilayah.',
            'endpoint' => [['kode' => 'indikator-strategis', 'nama' => 'Indikator strategis provinsi', 'jalur' => '/v1/api/list/model/indicators/domain/{kode_bps_provinsi}/key/{kunci}', 'dataset' => 'statistik_bps', 'jalur_data' => 'data.1', 'kolom_wajib' => 'title,value', 'jadwal' => 'bulanan']]],
        ['kode' => 'KEMENDESA', 'nama' => 'Sistem Informasi Desa Kemendesa (IDM, Indeks Desa, SDGs Desa)', 'pemilik' => 'Kementerian Desa dan Pembangunan Daerah Tertinggal', 'adapter' => 'berkas', 'base_url' => null, 'dokumentasi_url' => 'https://sid.kemendesa.go.id', 'ketersediaan' => 'memerlukan_kerja_sama', 'autentikasi' => 'tanpa', 'aktif' => false,
            'catatan' => 'Dokumentasi API publik tidak ditemukan. Gunakan Impor Data Resmi, atau ajukan permohonan akses kepada Kemendesa.'],
        ['kode' => 'KEMENDAGRI', 'nama' => 'Kode wilayah Kemendagri', 'pemilik' => 'Kementerian Dalam Negeri', 'adapter' => 'berkas', 'base_url' => null, 'dokumentasi_url' => 'https://ditjenbinaadwil.kemendagri.go.id', 'ketersediaan' => 'import_file', 'autentikasi' => 'tanpa', 'aktif' => false, 'catatan' => 'Diterbitkan sebagai keputusan menteri. Diperbarui melalui impor pada menu Master Wilayah.'],
        ['kode' => 'DUKCAPIL', 'nama' => 'Data kependudukan Dukcapil', 'pemilik' => 'Direktorat Jenderal Kependudukan dan Pencatatan Sipil', 'adapter' => 'json', 'base_url' => null, 'dokumentasi_url' => 'https://dukcapil.kemendagri.go.id', 'ketersediaan' => 'memerlukan_otorisasi', 'autentikasi' => 'tanpa', 'aktif' => false, 'catatan' => 'Hanya dapat diakses melalui perjanjian kerja sama hak akses. Aplikasi ini tidak memvalidasi NIK ke Dukcapil.'],
        ['kode' => 'SATUDATA', 'nama' => 'Portal Satu Data Indonesia', 'pemilik' => 'Sekretariat Satu Data Indonesia', 'adapter' => 'json', 'base_url' => null, 'dokumentasi_url' => 'https://data.go.id', 'ketersediaan' => 'belum_tersedia', 'autentikasi' => 'tanpa', 'aktif' => false, 'catatan' => 'Belum diverifikasi saat rilis disusun. Isi base URL dan endpoint setelah dokumentasi resminya diperiksa.'],
    ],
];
