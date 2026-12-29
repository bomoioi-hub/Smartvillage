<?php
return ['key' => 'bumdes', 'nama' => 'BUMDes', 'ikon' => 'shop', 'urutan' => 50, 'menu' => [
    ['label' => 'Pembelian Barang', 'ikon' => 'cart-plus', 'route' => 'bumdes.pembelian', 'izin' => 'bumdes.pembelian.tambah'],
    ['label' => 'Kas dan Jurnal', 'ikon' => 'journal-text', 'route' => 'bumdes.kas', 'izin' => 'bumdes.jurnal.tambah'],
    ['label' => 'Laporan Keuangan', 'ikon' => 'graph-up', 'route' => 'bumdes.keuangan', 'izin' => 'bumdes.jurnal.laporan'],
], 'resources' => [
    'bumdes' => ['label' => 'Profil BUMDes', 'ikon' => 'bank2', 'judul' => 'nama', 'peta' => true, 'fields' => [
        'nama' => 'str|Nama BUMDes|!*u', 'nomor_badan_hukum' => 'str|Nomor badan hukum|*', 'nomor_perdes' => 'str|Nomor Perdes pendirian|*', 'tanggal_berdiri' => 'date|Tanggal berdiri|*', 'modal_awal' => 'money|Modal awal|*|0', 'persen_pades' => 'dec|Porsi hasil usaha untuk PADes (%)|!|30|Ikuti anggaran dasar BUMDes.', 'telepon' => 'str|Telepon|', 'alamat' => 'str|Alamat|*', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|',
    ]],
    'unit_usaha' => ['label' => 'Unit Usaha', 'ikon' => 'diagram-3', 'judul' => 'nama', 'ref' => ['unit_usaha' => 'id'], 'fields' => [
        'bumdes_id' => 'fk:bumdes.bumdes|BUMDes|!*', 'nama' => 'str|Nama unit|!*', 'jenis' => 'enum:perdagangan,jasa,simpan_pinjam,produksi,wisata,persewaan|Jenis|!*?', 'penanggung_jawab' => 'str|Penanggung jawab|*', 'aktif' => 'bool|Aktif|*?|1',
    ]],
    'pengurus_bumdes' => ['label' => 'Pengurus dan Karyawan', 'ikon' => 'people', 'judul' => 'nama', 'fields' => [
        'bumdes_id' => 'fk:bumdes.bumdes|BUMDes|!*', 'nama' => 'str|Nama|!*', 'jabatan' => 'str|Jabatan|!*', 'jenis' => 'enum:penasihat,pengawas,pelaksana,karyawan|Jenis|!*?', 'mulai' => 'date|Mulai menjabat|*', 'telepon' => 'str|Telepon|',
    ]],
    'kategori_produk' => ['label' => 'Kategori Produk', 'ikon' => 'tag', 'judul' => 'nama', 'fields' => ['nama' => 'str|Nama kategori|!*u']],
    'produk' => ['label' => 'Produk', 'ikon' => 'box', 'judul' => 'nama', 'ref' => ['unit_usaha' => 'unit_usaha_id'], 'fields' => [
        'unit_usaha_id' => 'fk:bumdes.unit_usaha|Unit usaha|!*?', 'kategori_produk_id' => 'fk:bumdes.kategori_produk|Kategori|*?', 'barcode' => 'str|Barcode|!*u', 'nama' => 'str|Nama produk|!*', 'satuan' => 'str|Satuan|!*|pcs', 'harga_beli' => 'money|Harga beli rata-rata|~*|0', 'harga_jual' => 'money|Harga jual|!*', 'stok' => 'qty|Stok|~*|0', 'stok_minimum' => 'qty|Stok minimum|!|5', 'foto' => 'image|Foto|', 'deskripsi' => 'text|Deskripsi|', 'tampil_katalog' => 'bool|Tampil di marketplace|*?|1',
    ]],
    'mitra_bumdes' => ['label' => 'Supplier dan Pelanggan', 'ikon' => 'person-lines-fill', 'judul' => 'nama', 'fields' => [
        'nama' => 'str|Nama|!*', 'jenis' => 'enum:supplier,pelanggan|Jenis|!*?', 'telepon' => 'str|Telepon|*', 'alamat' => 'str|Alamat|*',
    ]],
    'pembelian' => ['label' => 'Riwayat Pembelian', 'ikon' => 'receipt', 'judul' => 'nomor', 'tanggal' => 'tanggal', 'sistem' => true, 'ref' => ['unit_usaha' => 'unit_usaha_id'], 'fields' => [
        'nomor' => 'str|Nomor|!*u', 'unit_usaha_id' => 'fk:bumdes.unit_usaha|Unit usaha|!*?', 'mitra_id' => 'fk:bumdes.mitra_bumdes|Supplier|*', 'tanggal' => 'date|Tanggal|!*', 'metode' => 'enum:tunai,utang|Pembayaran|!*?', 'total' => 'money|Total|!*',
    ]],
    'pembelian_item' => ['label' => 'Rincian Pembelian', 'ikon' => 'list', 'judul' => 'id', 'sistem' => true, 'sembunyi' => true, 'fields' => [
        'pembelian_id' => 'fk:bumdes.pembelian|Pembelian|!*^', 'produk_id' => 'fk:bumdes.produk|Produk|!*', 'jumlah' => 'qty|Jumlah|!*', 'harga' => 'money|Harga|!*', 'subtotal' => 'money|Subtotal|!*',
    ]],
    'mutasi_produk' => ['label' => 'Kartu Persediaan', 'ikon' => 'card-list', 'judul' => 'nomor', 'tanggal' => 'tanggal', 'sistem' => true, 'fields' => [
        'nomor' => 'str|Nomor sumber|!*', 'tanggal' => 'date|Tanggal|!*', 'produk_id' => 'fk:bumdes.produk|Produk|!*?', 'jenis' => 'enum:pembelian,penjualan,retur,pembatalan,opname,pesanan|Jenis|!*?', 'jumlah' => 'qty|Jumlah (+/-)|!*', 'saldo' => 'qty|Saldo|!*', 'nilai' => 'money|Harga pokok|!*', 'keterangan' => 'str|Keterangan|',
    ]],
    'akun' => ['label' => 'Bagan Akun', 'ikon' => 'list-ol', 'judul' => 'nama', 'fields' => [
        'kode' => 'str|Kode|!*u', 'nama' => 'str|Nama akun|!*', 'jenis' => 'enum:aset,kewajiban,modal,pendapatan,beban|Jenis|!*?', 'arus_kas' => 'enum:operasi,investasi,pendanaan|Kelompok arus kas|!*|operasi',
    ]],
    'jurnal' => ['label' => 'Jurnal Umum', 'ikon' => 'journal', 'judul' => 'nomor', 'tanggal' => 'tanggal', 'sistem' => true, 'fields' => [
        'nomor' => 'str|Nomor jurnal|!*u', 'unit_usaha_id' => 'fk:bumdes.unit_usaha|Unit usaha|!*?', 'tanggal' => 'date|Tanggal|!*', 'keterangan' => 'str|Keterangan|!*', 'sumber' => 'str|Sumber|*?', 'total' => 'money|Total|!*',
    ]],
    'jurnal_detail' => ['label' => 'Rincian Jurnal', 'ikon' => 'list', 'judul' => 'id', 'sistem' => true, 'sembunyi' => true, 'fields' => [
        'jurnal_id' => 'fk:bumdes.jurnal|Jurnal|!*^', 'akun_id' => 'fk:bumdes.akun|Akun|!*', 'debit' => 'money|Debit|!*|0', 'kredit' => 'money|Kredit|!*|0',
    ]],
    'utang_piutang' => ['label' => 'Utang dan Piutang', 'ikon' => 'credit-card', 'judul' => 'nomor', 'tanggal' => 'tanggal', 'sistem' => true, 'fields' => [
        'nomor' => 'str|Nomor|!*u', 'unit_usaha_id' => 'fk:bumdes.unit_usaha|Unit usaha|!*?', 'jenis' => 'enum:utang,piutang|Jenis|!*?', 'mitra_id' => 'fk:bumdes.mitra_bumdes|Mitra|*', 'tanggal' => 'date|Tanggal|!*', 'jatuh_tempo' => 'date|Jatuh tempo|*', 'jumlah' => 'money|Jumlah|!*', 'terbayar' => 'money|Terbayar|!*|0', 'status' => 'enum:belum_lunas,lunas|Status|!*?|belum_lunas',
    ]],
    'aset_bumdes' => ['label' => 'Aset BUMDes', 'ikon' => 'truck-front', 'judul' => 'nama', 'fields' => [
        'unit_usaha_id' => 'fk:bumdes.unit_usaha|Unit usaha|!*?', 'nama' => 'str|Nama aset|!*', 'jenis' => 'enum:kendaraan,bangunan,peralatan,inventaris|Jenis|!*?', 'tanggal_perolehan' => 'date|Tanggal perolehan|!*', 'nilai_perolehan' => 'money|Nilai perolehan|!*', 'nilai_residu' => 'money|Nilai residu|!|0', 'umur_bulan' => 'int|Umur manfaat (bulan)|!*|48', 'akumulasi_penyusutan' => 'money|Akumulasi penyusutan|~*|0', 'kondisi' => 'enum:baik,rusak_ringan,rusak_berat|Kondisi|!*?|baik',
    ]],
    'pemeliharaan_aset' => ['label' => 'Pemeliharaan Aset', 'ikon' => 'tools', 'judul' => 'uraian', 'tanggal' => 'tanggal', 'fields' => [
        'aset_bumdes_id' => 'fk:bumdes.aset_bumdes|Aset|!*?', 'tanggal' => 'date|Tanggal|!*', 'uraian' => 'str|Uraian|!*', 'biaya' => 'money|Biaya|!*|0',
    ]],
    'pesanan' => ['label' => 'Pesanan Marketplace', 'ikon' => 'bag-check', 'judul' => 'nomor', 'tanggal' => 'tanggal', 'sistem' => true, 'own' => ['masyarakat'], 'aksi' => 'bumdes.pesanan.status', 'fields' => [
        'nomor' => 'str|Nomor pesanan|!*u', 'produk_id' => 'fk:bumdes.produk|Produk|!*', 'tanggal' => 'date|Tanggal|!*', 'nama_pemesan' => 'str|Nama pemesan|!*', 'telepon' => 'enc|Telepon|!', 'alamat_kirim' => 'enc|Alamat pengiriman|!', 'jumlah' => 'qty|Jumlah|!*', 'total' => 'money|Total|!*', 'pembayaran' => 'enum:belum,lunas|Pembayaran|!*?|belum', 'status' => 'enum:baru,diproses,dikirim,selesai,dibatalkan|Status pesanan|!*?|baru',
    ]],
]];
