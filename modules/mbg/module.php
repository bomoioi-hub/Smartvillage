<?php
return ['key' => 'mbg', 'nama' => 'Smart MBG', 'ikon' => 'egg-fried', 'urutan' => 75, 'menu' => [
    ['label' => 'Papan Operasional', 'ikon' => 'kanban', 'route' => 'mbg.papan', 'izin' => 'mbg.produksi.lihat'],
], 'resources' => [
    'dapur' => ['label' => 'Dapur MBG / SPPG', 'ikon' => 'shop-window', 'judul' => 'nama', 'peta' => true, 'fields' => [
        'kode_sppg' => 'str|Kode SPPG|!*u', 'nama' => 'str|Nama dapur|!*', 'kapasitas_porsi' => 'int|Kapasitas porsi per hari|!*', 'penanggung_jawab' => 'str|Penanggung jawab|*', 'nomor_slhs' => 'str|Nomor sertifikat laik higiene sanitasi|*', 'alamat' => 'str|Alamat|*', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|',
    ]],
    'petugas_dapur' => ['label' => 'Petugas Dapur', 'ikon' => 'people', 'judul' => 'nama', 'fields' => [
        'dapur_id' => 'fk:mbg.dapur|Dapur|!*?', 'nama' => 'str|Nama|!*', 'tugas' => 'enum:kepala,ahli_gizi,akuntan,juru_masak,pengemasan,distribusi,kebersihan|Tugas|!*?', 'telepon' => 'str|Telepon|',
    ]],
    'pemasok_mbg' => ['label' => 'Pemasok Bahan', 'ikon' => 'truck', 'judul' => 'nama', 'fields' => [
        'nama' => 'str|Nama pemasok|!*', 'jenis' => 'enum:petani,lumbung,bumdes,umkm,luar_desa|Jenis|!*?', 'telepon' => 'str|Telepon|*', 'alamat' => 'str|Alamat|*',
    ]],
    'menu_mbg' => ['label' => 'Menu', 'ikon' => 'journal-richtext', 'judul' => 'nama', 'fields' => [
        'nama' => 'str|Nama menu|!*u', 'jenis_pangan' => 'enum:matang_panas,matang_dingin,kering,segar|Jenis pangan|!*?|matang_panas|Menentukan aturan keamanan pangan yang dipakai.', 'sasaran' => 'enum:paud,sd,smp,sma,balita,ibu|Sasaran|!*?', 'keterangan' => 'text|Keterangan|',
    ]],
    'menu_bahan' => ['label' => 'Komposisi Menu', 'ikon' => 'list-check', 'judul' => 'id', 'fields' => [
        'menu_mbg_id' => 'fk:mbg.menu_mbg|Menu|!*?^', 'komoditas_id' => 'fk:referensi.komoditas|Bahan|!*', 'gram_per_porsi' => 'dec|Gram per porsi|!*',
    ]],
    'penerimaan_bahan' => ['label' => 'Penerimaan Bahan', 'ikon' => 'box-arrow-in-down', 'judul' => 'nomor', 'tanggal' => 'tanggal', 'fields' => [
        'nomor' => 'str|Nomor|!*u', 'dapur_id' => 'fk:mbg.dapur|Dapur|!*?', 'pemasok_mbg_id' => 'fk:mbg.pemasok_mbg|Pemasok|!*', 'komoditas_id' => 'fk:referensi.komoditas|Bahan|!*?', 'tanggal' => 'date|Tanggal|!*', 'jumlah_kg' => 'qty|Jumlah (kg)|!*', 'harga_total' => 'money|Harga total|!*', 'suhu_terima' => 'dec|Suhu saat diterima (°C)|', 'hasil_periksa' => 'enum:diterima,diterima_bersyarat,ditolak|Hasil pemeriksaan|!*?|diterima', 'lokasi_simpan' => 'enum:kering,chiller,freezer|Penyimpanan|!*?|kering',
    ]],
    'aturan_pangan' => ['label' => 'Aturan Keamanan Pangan', 'ikon' => 'shield-exclamation', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'nama' => 'str|Nama aturan|!*', 'jenis_pangan' => 'enum:matang_panas,matang_dingin,kering,segar|Jenis pangan|!*?', 'suhu_min' => 'dec|Suhu simpan minimum (°C)|*', 'suhu_maks' => 'dec|Suhu simpan maksimum (°C)|*', 'batas_menit' => 'int|Batas waktu bila suhu terjaga (menit)|*', 'batas_menit_tanpa_suhu' => 'int|Batas waktu bila suhu tidak terjaga atau tidak diukur (menit)|*', 'dasar' => 'str|Dasar ketentuan|!*',
    ]],
    'produksi' => ['label' => 'Produksi', 'ikon' => 'fire', 'judul' => 'nomor_batch', 'tanggal' => 'tanggal', 'fields' => [
        'nomor_batch' => 'str|Nomor batch|~*u', 'dapur_id' => 'fk:mbg.dapur|Dapur|!*?', 'menu_mbg_id' => 'fk:mbg.menu_mbg|Menu|!*?', 'tanggal' => 'date|Tanggal produksi|!*', 'jam_mulai' => 'datetime|Mulai masak|', 'jam_selesai' => 'datetime|Selesai masak|', 'jam_siap' => 'datetime|Makanan siap (matang)|*', 'suhu_simpan' => 'dec|Suhu penyimpanan (°C)|', 'jumlah_porsi' => 'int|Jumlah porsi|!*', 'biaya_bahan' => 'money|Biaya bahan|!|0', 'biaya_operasional' => 'money|Biaya operasional|!|0', 'petugas_dapur_id' => 'fk:mbg.petugas_dapur|Petugas|', 'foto' => 'image|Foto makanan|', 'tahap' => 'enum:rencana,pengolahan,pengemasan,siap,selesai|Tahap|!*?|rencana', 'status_periksa' => 'enum:belum,lulus,tidak_lulus|Pemeriksaan mutu|!*?|belum',
    ]],
    'surat_jalan' => ['label' => 'Surat Jalan', 'ikon' => 'truck', 'judul' => 'nomor', 'tanggal' => 'jam_berangkat', 'sistem' => true, 'ref' => ['sekolah' => 'sekolah_id'], 'aksi' => 'mbg.surat', 'fields' => [
        'nomor' => 'str|Nomor surat jalan|!*u', 'produksi_id' => 'fk:mbg.produksi|Batch produksi|!*', 'sekolah_id' => 'fk:education.sekolah|Tujuan|!*?', 'jumlah_porsi' => 'int|Porsi dikirim|!*', 'pengantar' => 'str|Pengantar|*', 'jam_berangkat' => 'datetime|Berangkat|*', 'jam_diterima' => 'datetime|Diterima|*', 'target_tiba' => 'datetime|Target tiba|!', 'nama_penerima' => 'str|Penerima|', 'porsi_diterima' => 'int|Porsi diterima|*', 'foto_terima' => 'image|Foto penerimaan|', 'tanda_tangan' => 'image|Tanda tangan|', 'suhu_terima' => 'dec|Suhu saat diterima (°C)|', 'status' => 'enum:disiapkan,dikirim,diterima,ditolak|Status|!*?|disiapkan', 'catatan' => 'str|Catatan|',
    ]],
    'evaluasi_mbg' => ['label' => 'Evaluasi Makanan', 'ikon' => 'star-half', 'judul' => 'tanggal', 'tanggal' => 'tanggal', 'ref' => ['sekolah' => 'sekolah_id'], 'fields' => [
        'surat_jalan_id' => 'fk:mbg.surat_jalan|Surat jalan|!*', 'sekolah_id' => 'fk:education.sekolah|Sekolah|!*?', 'tanggal' => 'date|Tanggal|!*', 'nilai_rasa' => 'int|Nilai rasa (1-5)|!*', 'nilai_mutu' => 'int|Nilai mutu (1-5)|!*', 'sisa_porsi' => 'int|Sisa makanan (porsi)|!*|0', 'keluhan' => 'text|Keluhan|',
    ]],
]];
