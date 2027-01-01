<?php
return ['key' => 'peringatan', 'nama' => 'Peringatan Dini', 'ikon' => 'exclamation-triangle', 'urutan' => 3, 'menu' => [
    ['label' => 'Pusat Komando', 'ikon' => 'display', 'route' => 'komando', 'izin' => 'peringatan.insiden.laporan'],
], 'resources' => [
    'insiden' => ['label' => 'Insiden', 'ikon' => 'exclamation-octagon', 'judul' => 'judul', 'tanggal' => 'mulai', 'peta' => true, 'aksi' => 'insiden', 'fields' => [
        'nomor' => 'str|Nomor|~*u', 'judul' => 'str|Judul|!*', 'kategori' => 'enum:banjir,kebakaran,kekeringan,cuaca,pangan,kesehatan,keamanan_pangan,lingkungan,infrastruktur,lainnya|Kategori|!*?', 'tingkat' => 'enum:informasi,waspada,siaga,darurat|Tingkat|!*?|waspada', 'mulai' => 'datetime|Mulai|!*', 'lokasi' => 'str|Lokasi|*', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|', 'uraian' => 'text|Uraian|!', 'imbauan' => 'text|Imbauan kepada warga|',
        'publik' => 'bool|Tampilkan di portal desa|?|0|Hanya tingkat waspada ke atas yang tampil. Jangan menuliskan data pribadi.', 'sumber' => 'enum:laporan_petugas,sensor,stok_pangan|Sumber|~*?|laporan_petugas', 'simulasi' => 'bool|Simulasi|~*?|0', 'aturan_peringatan_id' => 'fk:peringatan.aturan_peringatan|Aturan|~', 'nilai' => 'dec4|Nilai terakhir|~', 'status' => 'enum:aktif,diterima,ditangani,selesai|Status|~*?|aktif', 'eskalasi' => 'int|Tahap eskalasi|~|0', 'diterima_pada' => 'datetime|Diterima petugas pada|~', 'diterima_oleh' => 'str|Diterima oleh|~', 'selesai_pada' => 'datetime|Selesai pada|~', 'hasil' => 'text|Hasil penanganan|~',
    ]],
    'riwayat_insiden' => ['label' => 'Riwayat Insiden', 'judul' => 'peristiwa', 'sembunyi' => true, 'sistem' => true, 'fields' => [
        'insiden_id' => 'fk:peringatan.insiden|Insiden|!^', 'peristiwa' => 'str|Peristiwa|!*', 'catatan' => 'text|Catatan|*', 'oleh' => 'str|Oleh|*',
    ]],
    'aturan_peringatan' => ['label' => 'Aturan dan Ambang', 'ikon' => 'sliders', 'judul' => 'nama', 'fields' => [
        'nama' => 'str|Nama aturan|!*', 'kategori' => 'enum:banjir,kebakaran,kekeringan,cuaca,pangan,kesehatan,keamanan_pangan,lingkungan,infrastruktur,lainnya|Kategori|!*?', 'sumber' => 'enum:sensor,stok_pangan|Sumber data|!*?|sensor', 'perangkat_id' => 'fk:iot.perangkat|Perangkat|||Wajib untuk sumber sensor.', 'parameter' => 'str|Parameter|*||Nama parameter sensor, misalnya tinggi_air.', 'komoditas_id' => 'fk:referensi.komoditas|Komoditas|||Untuk sumber stok pangan. Nilainya kilogram.',
        'arah' => 'enum:di_atas,di_bawah|Berbahaya bila nilai|!*|di_atas', 'batas_informasi' => 'dec4|Batas informasi|', 'batas_waspada' => 'dec4|Batas waspada|*', 'batas_siaga' => 'dec4|Batas siaga|*', 'batas_darurat' => 'dec4|Batas darurat|*', 'berturut' => 'int|Pembacaan berturut-turut|!|2|Mencegah satu pembacaan keliru memicu peringatan.', 'menit_eskalasi' => 'int|Eskalasi bila belum diterima (menit)|!|30', 'dasar' => 'text|Dasar penetapan ambang|!||Sebutkan pengukuran setempat atau acuan instansi yang dipakai.', 'aktif' => 'bool|Aktif|*?|1',
    ]],
]];
