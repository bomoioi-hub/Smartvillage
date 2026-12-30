<?php
// Smart Governance. Resource bertanda 'cermin' berasal dari OpenSID dan hanya dapat dibaca di sini.
return ['key' => 'governance', 'nama' => 'Smart Governance', 'ikon' => 'bank', 'urutan' => 10, 'resources' => [
    'aparatur' => ['label' => 'Perangkat Desa', 'ikon' => 'person-badge', 'judul' => 'nama', 'cermin' => true, 'fields' => [
        'external_id' => 'str|ID OpenSID|~', 'nama' => 'str|Nama|!*', 'jabatan' => 'str|Jabatan|*?', 'nomor_sk' => 'str|Nomor SK|*', 'masa_jabatan' => 'str|Masa jabatan|*', 'aktif' => 'bool|Aktif|*?|1', 'urutan' => 'int|Urutan||0',
    ]],
    'statistik_penduduk' => ['label' => 'Statistik Penduduk', 'ikon' => 'people', 'judul' => 'label', 'cermin' => true, 'fields' => [
        'kelompok' => 'enum:ringkasan,jenis_kelamin,umur,dusun,agama,pendidikan,pekerjaan|Kelompok|!*?', 'kunci' => 'str|Kunci|!', 'label' => 'str|Uraian|!*', 'laki' => 'int|Laki-laki|*|0', 'perempuan' => 'int|Perempuan|*|0', 'jumlah' => 'int|Jumlah|!*|0', 'per_tanggal' => 'date|Per tanggal|!*',
    ]],
    'layanan_surat' => ['label' => 'Arsip Layanan Surat', 'ikon' => 'envelope-paper', 'judul' => 'jenis_surat', 'cermin' => true, 'tanggal' => 'tanggal', 'fields' => [
        'external_id' => 'str|ID OpenSID|~', 'tanggal' => 'date|Tanggal|!*', 'jenis_surat' => 'str|Jenis surat|!*?', 'nomor_surat' => 'str|Nomor surat|*', 'penandatangan' => 'str|Jabatan penanda tangan|*', 'status' => 'enum:konsep,verifikasi,selesai,ditolak|Status|!*?',
    ]],
    'permohonan_surat' => ['label' => 'Permohonan Surat Online', 'ikon' => 'inbox', 'judul' => 'jenis_surat', 'cermin' => true, 'tanggal' => 'tanggal', 'fields' => [
        'external_id' => 'str|ID OpenSID|~', 'tanggal' => 'date|Tanggal|!*', 'jenis_surat' => 'str|Jenis surat|!*?', 'nomor_antrean' => 'str|Nomor antrean|*', 'status' => 'enum:belum_lengkap,sedang_diperiksa,menunggu_tanda_tangan,siap_diambil,sudah_diambil,dibatalkan|Status|!*?', 'tanggal_ubah' => 'date|Terakhir berubah|*',
    ]],
    'surat_masuk' => ['label' => 'Surat Masuk', 'ikon' => 'box-arrow-in-down', 'judul' => 'nomor_surat', 'cermin' => true, 'tanggal' => 'tanggal', 'fields' => [
        'external_id' => 'str|ID OpenSID|~', 'tanggal' => 'date|Tanggal terima|!*', 'nomor_surat' => 'str|Nomor surat|*', 'pengirim' => 'str|Pengirim|*', 'ringkasan' => 'text|Isi singkat|*',
    ]],
    'surat_keluar' => ['label' => 'Surat Keluar', 'ikon' => 'box-arrow-up', 'judul' => 'nomor_surat', 'cermin' => true, 'tanggal' => 'tanggal', 'fields' => [
        'external_id' => 'str|ID OpenSID|~', 'tanggal' => 'date|Tanggal surat|!*', 'nomor_surat' => 'str|Nomor surat|*', 'tujuan' => 'str|Tujuan|*', 'ringkasan' => 'text|Isi singkat|*',
    ]],
    'inventaris' => ['label' => 'Inventaris dan Aset Desa', 'ikon' => 'boxes', 'judul' => 'nama_barang', 'cermin' => true, 'fields' => [
        'external_id' => 'str|ID OpenSID|~', 'golongan' => 'enum:tanah,peralatan,gedung,jalan,aset_tetap_lain,konstruksi|Golongan|!*?', 'nama_barang' => 'str|Nama barang|!*', 'kode_barang' => 'str|Kode barang|*', 'tahun' => 'int|Tahun pengadaan|*', 'asal' => 'str|Asal usul|*', 'harga' => 'money|Harga perolehan|*',
    ]],
    'anggaran' => ['label' => 'Transparansi Anggaran', 'ikon' => 'cash-stack', 'judul' => 'uraian', 'fields' => [
        'external_id' => 'str|ID OpenSID|~', 'tahun' => 'int|Tahun|!*?', 'jenis' => 'enum:pendapatan,belanja,pembiayaan|Jenis|!*?', 'kode' => 'str|Kode rekening|*', 'uraian' => 'str|Uraian|!*', 'anggaran' => 'money|Anggaran|!*|0', 'realisasi' => 'money|Realisasi|!*|0',
    ]],
    'agenda' => ['label' => 'Agenda Desa', 'ikon' => 'calendar-event', 'judul' => 'judul', 'tanggal' => 'mulai', 'fields' => [
        'judul' => 'str|Judul|!*', 'mulai' => 'datetime|Mulai|!*', 'selesai' => 'datetime|Selesai|*', 'lokasi' => 'str|Lokasi|*', 'penyelenggara' => 'str|Penyelenggara|', 'keterangan' => 'text|Keterangan|', 'publik' => 'bool|Tampil di portal|*?|1',
    ]],
    'berita' => ['label' => 'Berita dan Pengumuman', 'ikon' => 'newspaper', 'judul' => 'judul', 'tanggal' => 'terbit_pada', 'fields' => [
        'jenis' => 'enum:berita,pengumuman,potensi|Jenis|!*?|berita', 'kategori' => 'enum:umum,pemerintahan,pembangunan,pertanian,ekonomi,kesehatan,pendidikan,lingkungan,sosial_budaya|Kategori|*?|umum', 'judul' => 'str|Judul|!*', 'ringkasan' => 'str|Ringkasan|||Satu kalimat untuk halaman depan. Bila kosong, awal isi berita dipakai.', 'isi' => 'text|Isi|!', 'gambar' => 'image|Gambar|', 'penulis' => 'str|Penulis|', 'terbit_pada' => 'date|Tanggal terbit|!*', 'status' => 'enum:draf,terbit|Status|!*?|draf|Berita dan pengumuman yang terbit tampil di portal desa dan Portal Berita Desa.',
        'utama' => 'bool|Berita utama|*?|0|Didahulukan di halaman depan Portal Berita Desa.',
    ]],
    'galeri' => ['label' => 'Galeri', 'ikon' => 'images', 'judul' => 'judul', 'fields' => [
        'judul' => 'str|Judul|!*', 'foto' => 'image|Foto|!', 'keterangan' => 'str|Keterangan|*',
    ]],
    'dokumen_publik' => ['label' => 'Dokumen dan Regulasi', 'ikon' => 'file-earmark-text', 'judul' => 'judul', 'fields' => [
        'jenis' => 'enum:perdes,perkades,sk,sop,persyaratan_layanan,laporan,lainnya|Jenis|!*?', 'judul' => 'str|Judul|!*', 'nomor' => 'str|Nomor|*', 'tahun' => 'int|Tahun|*?', 'isi_teks' => 'text|Isi teks|!|||Teks ini dipakai oleh pencarian dokumen dan chatbot.', 'berkas' => 'file|Berkas|', 'akses' => 'enum:publik,internal|Akses|!*?|publik',
    ]],
]];
