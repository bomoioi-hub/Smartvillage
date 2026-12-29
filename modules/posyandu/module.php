<?php
// Data individu ibu dan anak: 'sensitif' membuat setiap pembukaan data tercatat di audit log.
return ['key' => 'posyandu', 'nama' => 'Smart Posyandu', 'ikon' => 'heart-pulse', 'urutan' => 60, 'menu' => [
    ['label' => 'Pantauan Pertumbuhan', 'ikon' => 'graph-up-arrow', 'route' => 'posyandu.pantauan', 'izin' => 'posyandu.pemeriksaan_balita.lihat'],
], 'resources' => [
    'posyandu' => ['label' => 'Posyandu', 'ikon' => 'house-heart', 'judul' => 'nama', 'peta' => true, 'fields' => [
        'nama' => 'str|Nama Posyandu|!*u', 'strata' => 'enum:pratama,madya,purnama,mandiri|Strata|*?', 'alamat' => 'str|Alamat|*', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|',
    ]],
    'kader' => ['label' => 'Kader', 'ikon' => 'person-hearts', 'judul' => 'nama', 'fields' => [
        'posyandu_id' => 'fk:posyandu.posyandu|Posyandu|!*?', 'nama' => 'str|Nama kader|!*', 'telepon' => 'str|Telepon|', 'aktif' => 'bool|Aktif|*?|1',
    ]],
    'jadwal_posyandu' => ['label' => 'Jadwal Posyandu', 'ikon' => 'calendar-heart', 'judul' => 'kegiatan', 'tanggal' => 'waktu', 'fields' => [
        'posyandu_id' => 'fk:posyandu.posyandu|Posyandu|!*?', 'waktu' => 'datetime|Waktu|!*', 'kegiatan' => 'str|Kegiatan|!*', 'keterangan' => 'str|Keterangan|*',
    ]],
    'balita' => ['label' => 'Bayi dan Balita', 'ikon' => 'emoji-smile', 'judul' => 'nama', 'sensitif' => true, 'fields' => [
        'posyandu_id' => 'fk:posyandu.posyandu|Posyandu|!*?', 'nama' => 'enc|Nama anak|!*', 'nik' => 'enc|NIK|', 'jenis_kelamin' => 'enum:L,P|Jenis kelamin|!*?', 'tanggal_lahir' => 'date|Tanggal lahir|!*', 'nama_ibu' => 'enc|Nama ibu|!', 'berat_lahir_kg' => 'dec|Berat lahir (kg)|', 'panjang_lahir_cm' => 'dec|Panjang lahir (cm)|',
    ]],
    'pemeriksaan_balita' => ['label' => 'Pemeriksaan Balita', 'ikon' => 'clipboard2-pulse', 'judul' => 'tanggal', 'tanggal' => 'tanggal', 'sensitif' => true, 'fields' => [
        'balita_id' => 'fk:posyandu.balita|Anak|!*', 'tanggal' => 'date|Tanggal|!*', 'berat_kg' => 'dec|Berat (kg)|!*', 'tinggi_cm' => 'dec|Panjang/tinggi (cm)|!*', 'cara_ukur' => 'enum:telentang,berdiri|Cara ukur|!||Anak di bawah 24 bulan diukur telentang.', 'lingkar_kepala_cm' => 'dec|Lingkar kepala (cm)|', 'lila_cm' => 'dec|Lingkar lengan atas (cm)|',
        'usia_bulan' => 'int|Usia (bulan)|~*', 'z_bbu' => 'dec|Z BB/U|~*', 'z_tbu' => 'dec|Z TB/U|~*', 'z_bbtb' => 'dec|Z BB/TB|~*', 'indikasi_bbu' => 'str|Indikasi BB/U|~', 'indikasi_tbu' => 'str|Indikasi TB/U|~*?', 'indikasi_bbtb' => 'str|Indikasi BB/TB|~*?', 'perlu_tinjauan' => 'bool|Perlu tinjauan nakes|~*?|0', 'ditinjau_oleh' => 'int|Ditinjau oleh|~', 'catatan_tinjauan' => 'text|Catatan tenaga kesehatan|~',
    ]],
    'imunisasi' => ['label' => 'Imunisasi', 'ikon' => 'shield-plus', 'judul' => 'jenis_vaksin', 'tanggal' => 'tanggal', 'sensitif' => true, 'fields' => [
        'balita_id' => 'fk:posyandu.balita|Anak|!*', 'tanggal' => 'date|Tanggal|!*', 'jenis_vaksin' => 'str|Jenis vaksin|!*?', 'dosis_ke' => 'int|Dosis ke|!*|1', 'petugas' => 'str|Petugas|*',
    ]],
    'pmt' => ['label' => 'Pemberian Makanan Tambahan', 'ikon' => 'cup-straw', 'judul' => 'jenis', 'tanggal' => 'tanggal', 'sensitif' => true, 'fields' => [
        'balita_id' => 'fk:posyandu.balita|Anak|!*', 'tanggal' => 'date|Tanggal|!*', 'jenis' => 'str|Jenis makanan|!*', 'jumlah' => 'str|Jumlah|!*', 'keterangan' => 'str|Keterangan|',
    ]],
]];
