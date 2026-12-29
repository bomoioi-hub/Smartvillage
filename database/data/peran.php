<?php

/**
 * Izin bawaan 24 peran. Pola "modul" atau "modul.resource" => tingkat:
 * l lihat; r lihat+laporan+ekspor; c r+tambah+edit; v r+verifikasi; s v+setujui; f semua aksi.
 * Setelah pemasangan, superadmin dapat mengubah semuanya dari menu Peran.
 */
$umum = ['governance' => 'r', 'farming' => 'r', 'food-security' => 'r', 'food-storage' => 'r', 'bumdes' => 'r', 'pos' => 'r', 'umkm' => 'r', 'mbg' => 'r', 'education' => 'r', 'gis' => 'r', 'infrastructure' => 'r', 'complaints' => 'r', 'iot' => 'r', 'ai' => 'r', 'referensi' => 'l',
    // Hanya data lembaga dan jadwal; data ibu dan anak tidak termasuk.
    'posyandu.posyandu' => 'r', 'posyandu.jadwal_posyandu' => 'r', 'health.fasilitas_kesehatan' => 'r'];
$wilayah = $umum + ['sistem' => ['pengguna.lihat', 'pengguna.tambah', 'pengguna.edit', 'wilayah.lihat', 'wilayah.tambah', 'wilayah.edit', 'modul.lihat', 'opensid.lihat', 'audit.lihat']];
$adu = ['complaints.kategori_pengaduan' => 'l', 'complaints.pengaduan' => ['lihat', 'tambah']];

return [
    'superadmin' => ['Super Administrator', 'nasional', []],
    'admin_provinsi' => ['Administrator Provinsi', 'provinsi', $wilayah],
    'admin_kabupaten' => ['Administrator Kabupaten', 'kabupaten', $wilayah],
    'admin_kecamatan' => ['Administrator Kecamatan', 'kecamatan', $wilayah],
    'kepala_desa' => ['Kepala Desa', 'desa', array_merge($umum, ['governance' => 's', 'infrastructure' => 's', 'complaints' => 's', 'bumdes' => 's', 'umkm' => 's', 'sistem' => ['pengguna.lihat', 'wilayah.lihat', 'opensid.lihat', 'audit.lihat']])],
    'sekretaris_desa' => ['Sekretaris Desa', 'desa', array_merge($umum, ['governance' => 'f', 'infrastructure' => 'c', 'complaints' => 'f', 'gis' => 'c', 'sistem' => ['pengguna.lihat', 'wilayah.lihat', 'wilayah.edit', 'opensid.lihat', 'audit.lihat']])],
    'kaur_pemerintahan' => ['Kaur Pemerintahan', 'desa', ['governance' => 'c', 'gis' => 'c', 'education' => 'r', 'complaints' => 'r', 'ai' => 'r', 'sistem' => ['wilayah.lihat', 'opensid.lihat']]],
    'kaur_keuangan' => ['Kaur Keuangan', 'desa', ['governance' => 'r', 'governance.anggaran' => 'f', 'infrastructure' => 'r', 'bumdes' => 'r', 'ai' => 'r']],
    'kaur_perencanaan' => ['Kaur Perencanaan', 'desa', ['governance' => 'r', 'governance.agenda' => 'c', 'infrastructure' => 'f', 'gis' => 'c', 'farming' => 'r', 'ai' => 'r', 'referensi' => 'l']],
    'kasi_pelayanan' => ['Kasi Pelayanan', 'desa', ['governance' => 'r', 'governance.dokumen_publik' => 'c', 'governance.berita' => 'c', 'governance.agenda' => 'c', 'governance.galeri' => 'c', 'complaints' => 'f', 'education' => 'r', 'ai' => 'r']],
    'operator_desa' => ['Operator Desa', 'desa', array_merge($umum, ['governance' => 'f', 'farming' => 'f', 'food-security' => 'f', 'food-storage' => 'c', 'umkm' => 'f', 'gis' => 'f', 'infrastructure' => 'f', 'education' => 'f', 'complaints' => 'f', 'iot' => 'f', 'posyandu.posyandu' => 'c', 'posyandu.kader' => 'c', 'posyandu.jadwal_posyandu' => 'c', 'health.fasilitas_kesehatan' => 'c',
        'sistem' => ['pengguna.lihat', 'pengguna.tambah', 'pengguna.edit', 'wilayah.lihat', 'wilayah.tambah', 'wilayah.edit', 'modul.lihat', 'modul.edit', 'opensid.lihat', 'opensid.edit', 'audit.lihat']])],
    'pengelola_bumdes' => ['Pengelola BUMDes', 'desa', ['bumdes' => 'f', 'pos' => 'f', 'food-storage' => 'r', 'umkm' => 'r', 'ai' => 'r', 'referensi' => 'l']],
    'bendahara_bumdes' => ['Bendahara BUMDes', 'desa', ['bumdes' => 'c', 'bumdes.mutasi_produk' => 'v', 'pos' => 'r', 'ai' => 'r']],
    'kasir_bumdes' => ['Kasir BUMDes', 'desa', ['pos.penjualan' => ['lihat', 'tambah', 'laporan'], 'pos.shift_kasir' => 'l', 'bumdes.unit_usaha' => 'l', 'bumdes.produk' => 'l', 'bumdes.mitra_bumdes' => ['lihat', 'tambah', 'edit'], 'bumdes.pesanan' => 'v']],
    'pengelola_lumbung' => ['Pengelola Lumbung Pangan', 'desa', ['food-storage' => 'f', 'food-security' => 'c', 'farming' => 'r', 'iot' => 'r', 'ai' => 'r', 'referensi' => 'l']],
    'petugas_pertanian' => ['Petugas Pertanian', 'desa', ['farming' => 'f', 'food-security' => 'c', 'food-storage' => 'r', 'gis' => 'c', 'iot' => 'r', 'ai' => 'r', 'referensi' => 'l']],
    'ketua_kelompok_tani' => ['Ketua Kelompok Tani', 'desa', ['farming' => 'c', 'food-storage.batch_stok' => 'l', 'food-security.harga_pangan' => 'l', 'gis' => 'l', 'referensi' => 'l'] + $adu],
    'petugas_posyandu' => ['Petugas Posyandu', 'desa', ['posyandu' => 'c', 'health' => 'c', 'governance.agenda' => 'l']],
    'tenaga_kesehatan' => ['Tenaga Kesehatan', 'desa', ['posyandu' => 'f', 'health' => 'f', 'governance.agenda' => 'l']],
    'pengelola_dapur' => ['Pengelola Dapur MBG', 'desa', ['mbg' => 'f', 'mbg.aturan_pangan' => 'l', 'education' => 'r', 'food-storage' => 'r', 'referensi' => 'l', 'ai' => 'r']],
    'petugas_distribusi' => ['Petugas Distribusi MBG', 'desa', ['mbg.surat_jalan' => ['lihat', 'edit', 'laporan'], 'mbg.produksi' => 'l', 'mbg.dapur' => 'l', 'mbg.menu_mbg' => 'l', 'education.sekolah' => 'l']],
    'admin_sekolah' => ['Administrator Sekolah', 'desa', ['education' => 'c', 'mbg.surat_jalan' => 'v', 'mbg.evaluasi_mbg' => 'c', 'mbg.menu_mbg' => 'l'] + $adu],
    'pelaku_umkm' => ['Pelaku UMKM', 'desa', ['umkm' => 'c'] + $adu],
    'masyarakat' => ['Masyarakat', 'desa', ['bumdes.pesanan' => 'l'] + $adu],
];
