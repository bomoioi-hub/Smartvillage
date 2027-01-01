<?php
return ['key' => 'food-storage', 'nama' => 'Lumbung Pangan', 'ikon' => 'building', 'urutan' => 40, 'menu' => [
    ['label' => 'Transaksi Stok', 'ikon' => 'arrow-left-right', 'route' => 'lumbung.index', 'izin' => 'food-storage.mutasi_stok.lihat'],
], 'resources' => [
    'gudang' => ['label' => 'Gudang', 'ikon' => 'building', 'judul' => 'nama', 'peta' => true, 'fields' => [
        'nama' => 'str|Nama gudang|!*u', 'kapasitas_kg' => 'qty|Kapasitas (kg)|!*', 'penanggung_jawab' => 'str|Penanggung jawab|*', 'kondisi' => 'enum:baik,perlu_perbaikan,rusak|Kondisi gudang|!*?|baik', 'alamat' => 'str|Alamat|*', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|',
    ]],
    'mitra_lumbung' => ['label' => 'Pemasok dan Penerima', 'ikon' => 'person-lines-fill', 'judul' => 'nama', 'fields' => [
        'nama' => 'str|Nama|!*', 'jenis' => 'enum:petani,supplier,penerima,bumdes,dapur_mbg|Jenis|!*?', 'petani_id' => 'fk:farming.petani|Data petani|', 'telepon' => 'str|Telepon|*', 'alamat' => 'str|Alamat|*',
    ]],
    'batas_stok' => ['label' => 'Batas Stok', 'ikon' => 'sliders', 'judul' => 'id', 'fields' => [
        'gudang_id' => 'fk:food-storage.gudang|Gudang|!*?', 'komoditas_id' => 'fk:referensi.komoditas|Komoditas|!*?', 'stok_minimum' => 'qty|Stok minimum|!*', 'stok_maksimum' => 'qty|Stok maksimum|*', 'hari_peringatan' => 'int|Peringatan kedaluwarsa (hari)|!*|14',
    ]],
    'batch_stok' => ['label' => 'Batch Stok', 'ikon' => 'upc', 'judul' => 'nomor_batch', 'tanggal' => 'tanggal_masuk', 'sistem' => true, 'aksi' => 'batch_stok', 'fields' => [
        'nomor_batch' => 'str|Nomor batch|!*u', 'gudang_id' => 'fk:food-storage.gudang|Gudang|!*?', 'komoditas_id' => 'fk:referensi.komoditas|Komoditas|!*?', 'mitra_id' => 'fk:food-storage.mitra_lumbung|Pemasok|*', 'panen_id' => 'fk:farming.panen|Asal panen|', 'tanggal_masuk' => 'date|Tanggal masuk|!*', 'kedaluwarsa' => 'date|Kedaluwarsa|*', 'mutu' => 'enum:A,B,C|Mutu|!*', 'jumlah_awal' => 'qty|Jumlah awal|!*', 'sisa' => 'qty|Sisa|!*', 'harga_beli' => 'money|Harga beli|!*|0',
    ]],
    'mutasi_stok' => ['label' => 'Kartu Stok', 'ikon' => 'card-list', 'judul' => 'nomor', 'tanggal' => 'tanggal', 'sistem' => true, 'fields' => [
        'nomor' => 'str|Nomor transaksi|!*', 'tanggal' => 'date|Tanggal|!*', 'jenis' => 'enum:masuk,keluar,transfer_masuk,transfer_keluar,opname|Jenis|!*?', 'gudang_id' => 'fk:food-storage.gudang|Gudang|!*?', 'komoditas_id' => 'fk:referensi.komoditas|Komoditas|!*?', 'batch_id' => 'fk:food-storage.batch_stok|Batch|!*', 'mitra_id' => 'fk:food-storage.mitra_lumbung|Mitra|*', 'jumlah' => 'qty|Jumlah (+/-)|!*', 'saldo' => 'qty|Saldo gudang|!*', 'harga' => 'money|Harga per satuan|*|0', 'keterangan' => 'str|Keterangan|',
    ]],
]];
