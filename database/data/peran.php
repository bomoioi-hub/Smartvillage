<?php

/**
 * Izin bawaan 24 peran sistem dan 8 peran tambahan. Pola "modul" atau "modul.resource" => tingkat:
 * l lihat; r lihat+laporan+ekspor; c r+tambah+edit; v r+verifikasi; s v+setujui; f semua aksi;
 * w c+verifikasi; k semua aksi kecuali setujui, agar pemeriksa dan penyetuju tetap dua orang.
 * Setelah pemasangan, superadmin dapat mengubah semuanya dari menu Peran.
 */
$umum = ['literasi.buku_pustaka' => 'r', 'literasi.kegiatan_literasi' => 'r', 'literasi.guru_sekolah' => 'r', 'literasi.pendidikan_nonformal' => 'r', 'partisipasi.survei' => 'r', 'partisipasi.pertanyaan_survei' => 'l', 'partisipasi.musyawarah_desa' => 'r', 'peringatan' => 'r', 'governance' => 'r', 'farming' => 'r', 'food-security' => 'r', 'food-storage' => 'r', 'bumdes' => 'r', 'pos' => 'r', 'umkm' => 'r', 'mbg' => 'r', 'education' => 'r', 'gis' => 'r', 'infrastructure' => 'r', 'complaints' => 'r', 'iot' => 'r', 'ai' => 'r', 'referensi' => 'l',
    // Data penduduk per orang tidak termasuk; hanya nilai agregatnya.
    'kualitas.nilai_mutu' => 'l', 'sdgs' => 'r', 'indeks' => 'r', 'peringkat' => 'r', 'perencanaan' => 'r', 'integrasi.data_source_references' => 'l',
    // Hanya data lembaga dan jadwal; data ibu dan anak tidak termasuk.
    'posyandu.posyandu' => 'r', 'posyandu.jadwal_posyandu' => 'r', 'health.fasilitas_kesehatan' => 'r'];
$pembina = ['hukum' => 'f', 'sdgs' => 's', 'indeks' => 's', 'peringkat' => 's', 'integrasi' => 'r'];
$wilayah = $pembina + $umum + ['sistem' => ['registrasi.lihat', 'registrasi.tambah', 'registrasi.edit', 'registrasi.verifikasi', 'registrasi.setujui', 'pengguna.lihat', 'pengguna.tambah', 'pengguna.edit', 'wilayah.lihat', 'wilayah.tambah', 'wilayah.edit', 'modul.lihat', 'opensid.lihat', 'audit.lihat', 'api.lihat']];
$adu = ['complaints.kategori_pengaduan' => 'l', 'complaints.pengaduan' => ['lihat', 'tambah']];

// Basis regulasi dipakai bersama semua desa, sehingga hanya tingkat kabupaten ke atas yang mengubahnya.
$baca = ['hukum.regulasi' => 'r', 'hukum.hubungan_regulasi' => 'r'];

return [
    'superadmin' => ['Super Administrator', 'nasional', []],
    'admin_provinsi' => ['Administrator Provinsi', 'provinsi', $wilayah],
    'admin_kabupaten' => ['Administrator Kabupaten', 'kabupaten', $wilayah],
    'admin_kecamatan' => ['Administrator Kecamatan', 'kecamatan', $baca + $wilayah],
    'kepala_desa' => ['Kepala Desa', 'desa', array_merge($umum, ['kependudukan' => 's', 'kualitas' => 's', 'kualitas.nilai_mutu' => 's', 'perencanaan' => 's', 'literasi' => 's', 'partisipasi' => 's', 'peringatan' => 's', 'hukum' => 's', 'hukum.regulasi' => 'r', 'hukum.hubungan_regulasi' => 'r', 'administrasi' => 's', 'governance' => 's', 'infrastructure' => 's', 'complaints' => 's', 'bumdes' => 's', 'umkm' => 's', 'sistem' => ['pengguna.lihat', 'wilayah.lihat', 'opensid.lihat', 'audit.lihat']])],
    'sekretaris_desa' => ['Sekretaris Desa', 'desa', array_merge($umum, ['kependudukan' => 'f', 'kualitas' => 'f', 'kualitas.nilai_mutu' => 'f', 'sdgs' => 'c', 'indeks' => 'c', 'perencanaan' => 'f', 'literasi' => 'f', 'partisipasi' => 'f', 'peringatan' => 'f', 'hukum' => 'w', 'hukum.regulasi' => 'r', 'hukum.hubungan_regulasi' => 'r', 'administrasi' => 'k', 'governance' => 'f', 'infrastructure' => 'c', 'complaints' => 'f', 'gis' => 'c', 'sistem' => ['pengguna.lihat', 'wilayah.lihat', 'wilayah.edit', 'opensid.lihat', 'audit.lihat']])],
    'kaur_pemerintahan' => ['Kaur Pemerintahan', 'desa', ['kependudukan' => 'c', 'kualitas' => 'c', 'peringatan' => 'w', 'peringatan.aturan_peringatan' => 'r', 'hukum' => 'c', 'hukum.regulasi' => 'r', 'hukum.hubungan_regulasi' => 'r', 'administrasi' => 'c', 'governance' => 'c', 'gis' => 'c', 'education' => 'r', 'complaints' => 'r', 'ai' => 'r', 'sistem' => ['wilayah.lihat', 'opensid.lihat']]],
    'kaur_keuangan' => ['Kaur Keuangan', 'desa', ['administrasi.kas_desa' => 'k', 'administrasi.agenda_surat' => 'r', 'administrasi.aset_desa' => 'c', 'governance' => 'r', 'governance.anggaran' => 'f', 'infrastructure' => 'r', 'bumdes' => 'r', 'ai' => 'r']],
    'kaur_perencanaan' => ['Kaur Perencanaan', 'desa', ['sdgs' => 'c', 'indeks' => 'c', 'peringkat' => 'r', 'perencanaan' => 'f', 'administrasi.notulen' => 'c', 'administrasi.agenda_surat' => 'r', 'administrasi.produk_hukum' => 'r', 'governance' => 'r', 'governance.agenda' => 'c', 'infrastructure' => 'f', 'gis' => 'c', 'farming' => 'r', 'ai' => 'r', 'referensi' => 'l']],
    'kasi_pelayanan' => ['Kasi Pelayanan', 'desa', ['administrasi.jenis_surat' => 'c', 'administrasi.surat_desa' => 'w', 'administrasi.agenda_surat' => 'c', 'administrasi.pejabat_desa' => 'l', 'kependudukan.penduduk' => 'l', 'governance' => 'r', 'governance.dokumen_publik' => 'c', 'governance.berita' => 'c', 'governance.agenda' => 'c', 'governance.galeri' => 'c', 'complaints' => 'f', 'education' => 'r', 'ai' => 'r']],
    'operator_desa' => ['Operator Desa', 'desa', array_merge($umum, ['kependudukan' => 'f', 'kualitas' => 'c', 'kualitas.nilai_mutu' => 'c', 'sdgs' => 'c', 'indeks' => 'c', 'perencanaan' => 'c', 'literasi' => 'f', 'partisipasi' => 'f', 'peringatan' => 'f', 'hukum' => 'c', 'hukum.regulasi' => 'r', 'hukum.hubungan_regulasi' => 'r', 'administrasi' => 'k', 'governance' => 'f', 'farming' => 'f', 'food-security' => 'f', 'food-storage' => 'c', 'umkm' => 'f', 'gis' => 'f', 'infrastructure' => 'f', 'education' => 'f', 'complaints' => 'f', 'iot' => 'f', 'posyandu.posyandu' => 'c', 'posyandu.kader' => 'c', 'posyandu.jadwal_posyandu' => 'c', 'health.fasilitas_kesehatan' => 'c',
        'sistem' => ['pengguna.lihat', 'pengguna.tambah', 'pengguna.edit', 'wilayah.lihat', 'wilayah.tambah', 'wilayah.edit', 'modul.lihat', 'modul.edit', 'opensid.lihat', 'opensid.edit', 'audit.lihat']])],
    'pengelola_bumdes' => ['Pengelola BUMDes', 'desa', ['bumdes' => 'f', 'pos' => 'f', 'food-storage' => 'r', 'umkm' => 'r', 'ai' => 'r', 'referensi' => 'l']],
    'bendahara_bumdes' => ['Bendahara BUMDes', 'desa', ['bumdes' => 'c', 'bumdes.mutasi_produk' => 'v', 'pos' => 'r', 'ai' => 'r']],
    'kasir_bumdes' => ['Kasir BUMDes', 'desa', ['pos.penjualan' => ['lihat', 'tambah', 'laporan'], 'pos.shift_kasir' => 'l', 'bumdes.unit_usaha' => 'l', 'bumdes.produk' => 'l', 'bumdes.mitra_bumdes' => ['lihat', 'tambah', 'edit'], 'bumdes.pesanan' => 'v']],
    'pengelola_lumbung' => ['Pengelola Lumbung Pangan', 'desa', ['food-storage' => 'f', 'food-security' => 'c', 'farming' => 'r', 'iot' => 'r', 'ai' => 'r', 'referensi' => 'l']],
    'petugas_pertanian' => ['Petugas Pertanian', 'desa', ['peringatan.insiden' => 'w', 'farming' => 'f', 'food-security' => 'c', 'food-storage' => 'r', 'gis' => 'c', 'iot' => 'r', 'ai' => 'r', 'referensi' => 'l']],
    'ketua_kelompok_tani' => ['Ketua Kelompok Tani', 'desa', ['farming' => 'c', 'food-storage.batch_stok' => 'l', 'food-security.harga_pangan' => 'l', 'gis' => 'l', 'referensi' => 'l'] + $adu],
    'petugas_posyandu' => ['Petugas Posyandu', 'desa', ['posyandu' => 'c', 'health' => 'c', 'governance.agenda' => 'l']],
    'tenaga_kesehatan' => ['Tenaga Kesehatan', 'desa', ['posyandu' => 'f', 'health' => 'f', 'governance.agenda' => 'l']],
    'pengelola_dapur' => ['Pengelola Dapur MBG', 'desa', ['mbg' => 'f', 'mbg.aturan_pangan' => 'l', 'education' => 'r', 'food-storage' => 'r', 'referensi' => 'l', 'ai' => 'r']],
    'petugas_distribusi' => ['Petugas Distribusi MBG', 'desa', ['mbg.surat_jalan' => ['lihat', 'edit', 'laporan'], 'mbg.produksi' => 'l', 'mbg.dapur' => 'l', 'mbg.menu_mbg' => 'l', 'education.sekolah' => 'l']],
    'admin_sekolah' => ['Administrator Sekolah', 'desa', ['literasi.guru_sekolah' => 'c', 'literasi.buku_pustaka' => 'l', 'literasi.kegiatan_literasi' => 'c', 'education' => 'c', 'mbg.surat_jalan' => 'v', 'mbg.evaluasi_mbg' => 'c', 'mbg.menu_mbg' => 'l'] + $adu],
    'pelaku_umkm' => ['Pelaku UMKM', 'desa', ['umkm' => 'c'] + $adu],
    'masyarakat' => ['Masyarakat', 'desa', ['bumdes.pesanan' => 'l'] + $adu],
    // Peran tambahan v1.2.0. Bukan peran sistem, sehingga dapat diubah atau dihapus administrator.
    'admin_nasional' => ['Administrator Nasional', 'nasional', $wilayah, false],
    'admin_desa' => ['Administrator Desa', 'desa', array_merge($umum, ['kependudukan' => 'f', 'kualitas' => 'f', 'kualitas.nilai_mutu' => 'f', 'literasi' => 'f', 'partisipasi' => 'f', 'peringatan' => 'f', 'hukum' => 'w', 'hukum.regulasi' => 'r', 'hukum.hubungan_regulasi' => 'r', 'administrasi' => 'k', 'governance' => 'f', 'sdgs' => 'c', 'indeks' => 'c', 'perencanaan' => 'c', 'gis' => 'c', 'sistem' => ['pengguna.lihat', 'pengguna.tambah', 'pengguna.edit', 'wilayah.lihat', 'wilayah.edit', 'modul.lihat', 'opensid.lihat', 'opensid.edit', 'audit.lihat', 'api.lihat', 'api.edit', 'registrasi.lihat']]), false],
    'petugas_pendataan' => ['Petugas Pendataan', 'desa', ['administrasi.usulan_penduduk' => 'c', 'kependudukan' => 'c', 'kualitas.temuan_mutu' => 'l', 'kualitas.kasus_data' => ['lihat', 'tambah', 'edit']], false],
    'petugas_sdgs' => ['Petugas SDGs Desa', 'desa', ['sdgs' => 'c', 'indeks' => 'c', 'peringkat' => 'r', 'perencanaan' => 'c', 'kualitas.nilai_mutu' => 'l'], false],
    'petugas_verifikasi' => ['Petugas Verifikasi', 'desa', ['administrasi.usulan_penduduk' => 'v', 'kependudukan' => 'v', 'kualitas' => 'v', 'kualitas.kasus_data' => ['lihat', 'edit', 'verifikasi', 'laporan'], 'sdgs' => 'v', 'indeks' => 'v'], false],
    'supervisor_data' => ['Supervisor Data', 'desa', ['administrasi.usulan_penduduk' => 's', 'kependudukan' => 's', 'kualitas' => 's', 'sdgs' => 's', 'indeks' => 's', 'peringkat' => 'r', 'perencanaan' => 's', 'sistem' => ['audit.lihat']], false],
    'auditor' => ['Auditor', 'nasional', $umum + ['hukum' => 'r', 'administrasi.produk_hukum' => 'r', 'kualitas' => 'r', 'integrasi' => 'r', 'sistem' => ['audit.lihat', 'wilayah.lihat', 'registrasi.lihat']], false],
    'analis_data' => ['Analis Data', 'nasional', $umum + ['integrasi' => 'r', 'sistem' => ['wilayah.lihat', 'wilayah.ekspor']], false],
    // Peran tambahan v2.0.0. Hak akses awalnya sempit dan dapat diubah administrator.
    'bpd' => ['Badan Permusyawaratan Desa', 'desa', ['administrasi.produk_hukum' => 'v', 'administrasi.notulen' => 'c', 'administrasi.pejabat_desa' => 'l', 'partisipasi' => 'r', 'partisipasi.usulan_warga' => 'l', 'partisipasi.musyawarah_desa' => 'c', 'hukum' => 'v', 'hukum.regulasi' => 'r', 'hukum.hubungan_regulasi' => 'r', 'governance.anggaran' => 'r', 'governance.agenda' => 'l', 'infrastructure' => 'r', 'complaints.pengaduan' => 'r', 'perencanaan' => 'r', 'sdgs' => 'l', 'indeks' => 'l'], false],
    'bendahara_desa' => ['Bendahara Desa', 'desa', ['administrasi.kas_desa' => 'k', 'administrasi.agenda_surat' => 'r', 'administrasi.aset_desa' => 'r', 'governance.anggaran' => 'r'], false],
    'kepala_dusun' => ['Kepala Dusun', 'desa', ['administrasi.usulan_penduduk' => ['lihat', 'tambah'], 'administrasi.wilayah_desa' => 'l', 'peringatan.insiden' => ['lihat', 'tambah', 'laporan'], 'complaints.pengaduan' => 'l', 'governance.agenda' => 'l', 'gis' => 'l'], false],
    'petugas_gudang' => ['Petugas Gudang', 'desa', ['food-storage' => 'c', 'food-storage.batch_stok' => 'r', 'iot.perangkat' => 'l', 'referensi' => 'l'], false],
    'operator_sppg' => ['Operator SPPG', 'desa', ['mbg' => 'c', 'mbg.aturan_pangan' => 'l', 'education.sekolah' => 'l', 'referensi' => 'l'], false],
    'operator_iot' => ['Operator IoT', 'desa', ['iot' => 'f', 'peringatan' => 'w', 'food-storage.gudang' => 'l', 'gis' => 'l'], false],
    'operator_gis' => ['Operator GIS', 'desa', ['gis' => 'f', 'administrasi.wilayah_desa' => 'c', 'administrasi.tanah_desa' => 'r', 'infrastructure.proyek' => 'l'], false],
    'pustakawan' => ['Pengelola Perpustakaan Desa', 'desa', ['literasi.buku_pustaka' => 'f', 'literasi.anggota_pustaka' => 'f', 'literasi.pinjaman_buku' => 'f', 'literasi.kegiatan_literasi' => 'f'], false],
    'peneliti' => ['Peneliti', 'nasional', ['kualitas.nilai_mutu' => 'l', 'sdgs' => 'r', 'indeks' => 'r', 'peringkat' => 'r', 'hukum.regulasi' => 'r', 'hukum.hubungan_regulasi' => 'r', 'referensi' => 'l', 'ai.hasil_ai' => 'r'], false],
];
