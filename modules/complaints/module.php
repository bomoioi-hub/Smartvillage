<?php
return ['key' => 'complaints', 'nama' => 'Smart Complaint', 'ikon' => 'chat-left-dots', 'urutan' => 95, 'resources' => [
    'kategori_pengaduan' => ['label' => 'Kategori Pengaduan', 'ikon' => 'tags', 'judul' => 'nama', 'fields' => ['nama' => 'str|Nama kategori|!*u', 'target_hari' => 'int|Target penyelesaian (hari)|!*|7']],
    'pengaduan' => ['label' => 'Pengaduan', 'ikon' => 'chat-left-text', 'judul' => 'nomor_tiket', 'tanggal' => 'created_at', 'own' => ['masyarakat', 'pelaku_umkm', 'admin_sekolah', 'ketua_kelompok_tani'], 'aksi' => 'pengaduan', 'fields' => [
        'nomor_tiket' => 'str|Nomor tiket|~*u', 'kode_lacak' => 'hash|Kode lacak|~', 'kategori_pengaduan_id' => 'fk:complaints.kategori_pengaduan|Kategori|!*?', 'judul' => 'str|Judul|!*', 'deskripsi' => 'text|Uraian|!', 'nama_pelapor' => 'enc|Nama pelapor|', 'kontak_pelapor' => 'enc|Kontak pelapor|', 'foto' => 'image|Foto|', 'video' => 'video|Video|', 'lokasi' => 'str|Lokasi kejadian|', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|', 'penanggung_jawab_id' => 'int|Penanggung jawab (ID)|~', 'tenggat' => 'date|Tenggat|~*', 'selesai_pada' => 'datetime|Selesai pada|~', 'nilai' => 'int|Penilaian|~*', 'ulasan' => 'str|Ulasan|~', 'status' => 'enum:diterima,diverifikasi,didisposisikan,diproses,selesai,ditolak|Status|~*?|diterima',
    ]],
    'riwayat_pengaduan' => ['label' => 'Riwayat Pengaduan', 'ikon' => 'clock-history', 'judul' => 'status', 'sistem' => true, 'sembunyi' => true, 'fields' => [
        'pengaduan_id' => 'fk:complaints.pengaduan|Pengaduan|!*^', 'status' => 'str|Status|!*', 'catatan' => 'text|Tanggapan|*', 'publik' => 'bool|Terlihat pelapor|!*|1', 'oleh' => 'str|Oleh|*',
    ]],
]];
