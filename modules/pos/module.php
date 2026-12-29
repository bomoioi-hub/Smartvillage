<?php
return ['key' => 'pos', 'nama' => 'Smart POS', 'ikon' => 'upc-scan', 'urutan' => 55, 'menu' => [
    ['label' => 'Layar Kasir', 'ikon' => 'cash-register', 'route' => 'pos.kasir', 'izin' => 'pos.penjualan.tambah'],
    ['label' => 'Laporan POS', 'ikon' => 'bar-chart', 'route' => 'pos.laporan', 'izin' => 'pos.penjualan.laporan'],
], 'resources' => [
    'shift_kasir' => ['label' => 'Shift Kasir', 'ikon' => 'clock-history', 'judul' => 'id', 'tanggal' => 'dibuka_pada', 'sistem' => true, 'own' => ['kasir_bumdes'], 'fields' => [
        'unit_usaha_id' => 'fk:bumdes.unit_usaha|Unit usaha|!*?', 'nama_kasir' => 'str|Kasir|!*', 'dibuka_pada' => 'datetime|Dibuka|!*', 'ditutup_pada' => 'datetime|Ditutup|*', 'kas_awal' => 'money|Kas awal|!*|0', 'kas_sistem' => 'money|Kas menurut sistem|*', 'kas_fisik' => 'money|Kas fisik|*', 'selisih' => 'money|Selisih|*', 'status' => 'enum:buka,tutup|Status|!*?|buka',
    ]],
    'penjualan' => ['label' => 'Transaksi Penjualan', 'ikon' => 'receipt-cutoff', 'judul' => 'nomor', 'tanggal' => 'tanggal', 'sistem' => true, 'own' => ['kasir_bumdes'], 'aksi' => 'pos.penjualan', 'fields' => [
        'nomor' => 'str|Nomor struk|!*u', 'unit_usaha_id' => 'fk:bumdes.unit_usaha|Unit usaha|!*?', 'shift_kasir_id' => 'fk:pos.shift_kasir|Shift|!', 'tanggal' => 'datetime|Waktu|!*', 'pelanggan_id' => 'fk:bumdes.mitra_bumdes|Pelanggan|', 'subtotal' => 'money|Subtotal|!', 'diskon' => 'money|Diskon|!*|0', 'total' => 'money|Total|!*', 'hpp' => 'money|Harga pokok|!|0', 'metode' => 'enum:tunai,transfer,digital_manual,piutang|Metode|!*?', 'dibayar' => 'money|Dibayar|!', 'kembali' => 'money|Kembali|!|0', 'referensi_bayar' => 'str|Referensi pembayaran|', 'status' => 'enum:selesai,diretur_sebagian,diretur,dibatalkan|Status|!*?|selesai', 'alasan' => 'str|Alasan retur atau batal|', 'disetujui_oleh' => 'int|Disetujui oleh (ID pengguna)|',
    ]],
    'penjualan_item' => ['label' => 'Rincian Penjualan', 'ikon' => 'list', 'judul' => 'id', 'sistem' => true, 'sembunyi' => true, 'fields' => [
        'penjualan_id' => 'fk:pos.penjualan|Penjualan|!*^', 'produk_id' => 'fk:bumdes.produk|Produk|!*', 'nama_produk' => 'str|Nama produk|!*', 'jumlah' => 'qty|Jumlah|!*', 'jumlah_retur' => 'qty|Jumlah retur|!*|0', 'harga' => 'money|Harga|!*', 'harga_pokok' => 'money|Harga pokok|!|0', 'subtotal' => 'money|Subtotal|!*',
    ]],
]];
