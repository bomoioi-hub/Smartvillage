<?php
// Regulasi bersifat bersama untuk semua desa; naskah rancangan dan temuannya milik desa masing-masing.
return ['key' => 'hukum', 'nama' => 'Village Legal Intelligence', 'ikon' => 'bank2', 'urutan' => 6, 'menu' => [
    ['label' => 'Tanya Regulasi', 'ikon' => 'search', 'route' => 'hukum.tanya', 'izin' => 'hukum.regulasi.lihat'],
], 'resources' => [
    'regulasi' => ['label' => 'Basis Data Regulasi', 'ikon' => 'journal-bookmark', 'judul' => 'nama_singkat', 'tenant' => false, 'aksi' => 'regulasi', 'fields' => [
        'nama_singkat' => 'str|Nama singkat|!*u||Misalnya UU 6/2014 atau Perda Kabupaten X 3/2020.', 'jenis' => 'enum:uud,uu_perppu,pp,perpres,perda_provinsi,perda_kabupaten,peraturan_menteri,peraturan_lembaga,peraturan_kepala_daerah,peraturan_desa,putusan_pengadilan|Jenis|!*?', 'nomor' => 'str|Nomor|!*', 'tahun' => 'int|Tahun|!*?', 'tentang' => 'str|Tentang|!*', 'tanggal_berlaku' => 'date|Mulai berlaku|',
        'status' => 'enum:berlaku,diubah,dicabut_sebagian,dicabut,belum_diperiksa|Status|!*?|belum_diperiksa', 'status_diperiksa_pada' => 'date|Status diperiksa pada|*', 'sumber_url' => 'str|Alamat sumber resmi|!', 'catatan' => 'text|Catatan|', 'versi_teks' => 'int|Versi teks|~*|0', 'jumlah_ketentuan' => 'int|Jumlah ketentuan|~*|0', 'sidik_teks' => 'hash|Sidik teks|~', 'teks_dimuat_pada' => 'datetime|Teks dimuat pada|~',
    ]],
    'ketentuan' => ['label' => 'Pasal dan Ayat', 'judul' => 'pasal', 'tenant' => false, 'sembunyi' => true, 'sistem' => true, 'ringan' => true, 'fields' => [
        'regulasi_id' => 'fk:hukum.regulasi|Regulasi|!^', 'versi' => 'int|Versi|!', 'urutan' => 'int|Urutan|!', 'bab' => 'str|Bab|', 'pasal' => 'str|Pasal|!*', 'ayat' => 'str|Ayat|*', 'teks' => 'text|Bunyi|!*', 'sidik' => 'hash|Sidik|',
    ]],
    'hubungan_regulasi' => ['label' => 'Hubungan Antarregulasi', 'ikon' => 'diagram-2', 'judul' => 'jenis', 'tenant' => false, 'fields' => [
        'regulasi_id' => 'fk:hukum.regulasi|Regulasi|!*^', 'jenis' => 'enum:mengubah,mencabut,mencabut_sebagian,melaksanakan,menguji|Hubungan|!*?', 'terhadap_id' => 'fk:hukum.regulasi|Terhadap|!*^', 'pasal_dasar' => 'str|Pasal dasar|*', 'catatan' => 'str|Catatan|',
    ]],
    'naskah_hukum' => ['label' => 'Pemeriksaan Rancangan Peraturan', 'ikon' => 'clipboard2-check', 'judul' => 'judul', 'aksi' => 'naskah_hukum', 'fields' => [
        'judul' => 'str|Judul rancangan|!*', 'jenis' => 'enum:peraturan_desa,peraturan_bersama,peraturan_kepala_desa,keputusan_kepala_desa|Jenis|!*?', 'produk_hukum_id' => 'fk:administrasi.produk_hukum|Produk hukum terkait|', 'teks' => 'text|Naskah lengkap|!', 'status' => 'enum:draf,diperiksa_sistem,selesai_ditinjau|Status|~*?|draf', 'diperiksa_pada' => 'datetime|Diperiksa sistem pada|~', 'cakupan_pembanding' => 'text|Cakupan pembanding|~', 'peninjau' => 'str|Peninjau|~', 'ditinjau_pada' => 'datetime|Selesai ditinjau pada|~', 'catatan_peninjau' => 'text|Catatan peninjau|~',
    ]],
    'temuan_hukum' => ['label' => 'Temuan Pemeriksaan', 'judul' => 'kategori', 'sembunyi' => true, 'sistem' => true, 'fields' => [
        'naskah_hukum_id' => 'fk:hukum.naskah_hukum|Naskah|!^', 'bagian' => 'str|Bagian rancangan|!*', 'kutipan' => 'text|Kutipan rancangan|', 'kategori' => 'enum:potensi_konflik_vertikal,potensi_konflik_horizontal,potensi_kelebihan_kewenangan,tumpang_tindih,ketidakjelasan,struktur,rujukan|Kategori|!*?', 'ketentuan_id' => 'fk:hukum.ketentuan|Ketentuan pembanding|', 'uraian' => 'text|Uraian|!*', 'metode' => 'str|Metode|!', 'kemiripan' => 'dec4|Kemiripan|', 'keyakinan' => 'enum:rendah,sedang,tinggi|Keyakinan|!*', 'keputusan' => 'enum:belum,diterima,ditolak|Keputusan peninjau|!*|belum', 'catatan' => 'text|Catatan peninjau|', 'diputus_oleh' => 'int|ID peninjau|',
    ]],
]];
