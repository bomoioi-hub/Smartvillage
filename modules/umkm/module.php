<?php
return ['key' => 'umkm', 'nama' => 'Smart UMKM', 'ikon' => 'bag-heart', 'urutan' => 80, 'resources' => [
    'umkm' => ['label' => 'Pelaku UMKM', 'ikon' => 'shop', 'judul' => 'nama_usaha', 'peta' => true, 'own' => ['pelaku_umkm'], 'fields' => [
        'nama_usaha' => 'str|Nama usaha|!*', 'pemilik' => 'str|Pemilik|!*', 'kategori' => 'enum:kuliner,kerajinan,pertanian,perdagangan,jasa,fesyen,lainnya|Kategori|!*?', 'nib' => 'str|NIB|*', 'izin_lain' => 'str|Izin lain (PIRT, halal)|', 'telepon' => 'str|Telepon usaha|*', 'alamat' => 'str|Alamat|*', 'deskripsi' => 'text|Deskripsi|', 'foto' => 'image|Foto|', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|', 'status' => 'enum:diajukan,terverifikasi,nonaktif|Status|~*?|diajukan',
    ]],
    'produk_umkm' => ['label' => 'Produk UMKM', 'ikon' => 'box2-heart', 'judul' => 'nama', 'own' => ['pelaku_umkm'], 'fields' => [
        'umkm_id' => 'fk:umkm.umkm|UMKM|!*?', 'external_id' => 'str|ID OpenSID|~', 'nama' => 'str|Nama produk|!*', 'harga' => 'money|Harga|!*', 'satuan' => 'str|Satuan|!*|pcs', 'stok' => 'qty|Stok|!*|0', 'foto' => 'image|Foto|', 'deskripsi' => 'text|Deskripsi|', 'unggulan' => 'bool|Produk unggulan|*?|0', 'tampil' => 'bool|Tampil di katalog|*?|1',
    ]],
    'promosi_umkm' => ['label' => 'Promosi', 'ikon' => 'megaphone', 'judul' => 'judul', 'tanggal' => 'mulai', 'own' => ['pelaku_umkm'], 'fields' => [
        'produk_umkm_id' => 'fk:umkm.produk_umkm|Produk|!*', 'judul' => 'str|Judul promosi|!*', 'diskon_persen' => 'dec|Diskon (%)|!*', 'mulai' => 'date|Mulai|!*', 'selesai' => 'date|Selesai|!*',
    ]],
    'penjualan_umkm' => ['label' => 'Penjualan dan Pesanan', 'ikon' => 'bag-check', 'judul' => 'nomor', 'tanggal' => 'tanggal', 'own' => ['pelaku_umkm'], 'fields' => [
        'nomor' => 'str|Nomor|~*u', 'produk_umkm_id' => 'fk:umkm.produk_umkm|Produk|!*?', 'tanggal' => 'date|Tanggal|!*', 'nama_pembeli' => 'str|Pembeli|*', 'kontak_pembeli' => 'enc|Kontak pembeli|', 'jumlah' => 'qty|Jumlah|!*', 'harga' => 'money|Harga satuan|~*', 'total' => 'money|Total|~*', 'saluran' => 'enum:langsung,marketplace|Saluran|!*?|langsung', 'status' => 'enum:baru,diproses,dikirim,selesai,dibatalkan|Status|!*?|selesai',
    ]],
]];
