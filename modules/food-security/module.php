<?php
return ['key' => 'food-security', 'nama' => 'Ketahanan Pangan', 'ikon' => 'shield-check', 'urutan' => 30, 'resources' => [
    'kebutuhan_pangan' => ['label' => 'Kebutuhan Pangan', 'ikon' => 'calculator', 'judul' => 'tahun', 'fields' => [
        'komoditas_id' => 'fk:referensi.komoditas|Komoditas|!*?', 'tahun' => 'int|Tahun|!*?', 'jumlah_penduduk' => 'int|Jumlah penduduk|!*', 'konsumsi_kg_kapita_tahun' => 'dec|Konsumsi per kapita (kg/tahun)|!*', 'sumber' => 'str|Sumber angka konsumsi|!*||Misalnya Susenas BPS atau survei desa.',
    ]],
    'harga_pangan' => ['label' => 'Harga Pangan', 'ikon' => 'tags', 'judul' => 'tanggal', 'tanggal' => 'tanggal', 'fields' => [
        'komoditas_id' => 'fk:referensi.komoditas|Komoditas|!*?', 'tanggal' => 'date|Tanggal|!*', 'harga' => 'money|Harga per satuan|!*', 'lokasi' => 'str|Lokasi pantau|!*', 'sumber' => 'str|Sumber|!*',
    ]],
    'distribusi_pangan' => ['label' => 'Distribusi Pangan', 'ikon' => 'truck', 'judul' => 'tujuan', 'tanggal' => 'tanggal', 'fields' => [
        'komoditas_id' => 'fk:referensi.komoditas|Komoditas|!*?', 'tanggal' => 'date|Tanggal|!*', 'arah' => 'enum:masuk_desa,keluar_desa,bantuan_warga|Arah|!*?', 'jumlah_kg' => 'qty|Jumlah (kg)|!*', 'tujuan' => 'str|Asal atau tujuan|!*', 'keterangan' => 'str|Keterangan|',
    ]],
    'konsumsi_pangan' => ['label' => 'Survei Konsumsi', 'ikon' => 'clipboard-data', 'judul' => 'periode', 'tanggal' => 'periode', 'fields' => [
        'komoditas_id' => 'fk:referensi.komoditas|Komoditas|!*?', 'periode' => 'date|Periode|!*', 'jumlah_kg' => 'qty|Konsumsi (kg)|!*', 'jumlah_responden' => 'int|Jumlah responden|*', 'metode' => 'str|Metode|*',
    ]],
]];
