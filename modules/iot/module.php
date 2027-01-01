<?php
return ['key' => 'iot', 'nama' => 'Smart IoT', 'ikon' => 'cpu', 'urutan' => 100, 'menu' => [
    ['label' => 'Pemantauan Sensor', 'ikon' => 'activity', 'route' => 'iot.pantau', 'izin' => 'iot.perangkat.lihat'],
], 'resources' => [
    'perangkat' => ['label' => 'Perangkat', 'ikon' => 'cpu', 'judul' => 'nama', 'peta' => true, 'aksi' => 'iot.perangkat', 'fields' => [
        'device_id' => 'str|Device ID|!*u', 'nama' => 'str|Nama|!*', 'jenis' => 'enum:suhu,kelembapan_udara,kelembapan_tanah,ketinggian_air,gudang,kualitas_air,lingkungan|Jenis|!*?', 'gudang_id' => 'fk:food-storage.gudang|Gudang terpasang|', 'token_hash' => 'hash|Token|~', 'interval_detik' => 'int|Interval kirim (detik)|!|300', 'aktif' => 'bool|Aktif|*?|1', 'simulasi' => 'bool|Perangkat simulasi|*?|0|Tandai bila data berasal dari simulator, bukan alat fisik.', 'terakhir_terlihat' => 'datetime|Terakhir terhubung|~*', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|',
    ]],
    'ambang_sensor' => ['label' => 'Batas Ambang', 'ikon' => 'sliders', 'judul' => 'parameter', 'fields' => [
        'perangkat_id' => 'fk:iot.perangkat|Perangkat|!*?^', 'parameter' => 'str|Parameter|!*', 'minimum' => 'dec|Minimum|*', 'maksimum' => 'dec|Maksimum|*', 'satuan' => 'str|Satuan|*',
    ]],
    'data_sensor' => ['label' => 'Data Sensor', 'ikon' => 'activity', 'judul' => 'parameter', 'tanggal' => 'waktu', 'sistem' => true, 'ringan' => true, 'fields' => [
        'perangkat_id' => 'fk:iot.perangkat|Perangkat|!*?^', 'waktu' => 'datetime|Waktu|!*', 'parameter' => 'str|Parameter|!*?', 'nilai' => 'dec4|Nilai|!*',
    ]],
    'sensor_harian' => ['label' => 'Rekap Harian Sensor', 'ikon' => 'calendar3', 'judul' => 'parameter', 'tanggal' => 'tanggal', 'sistem' => true, 'ringan' => true, 'fields' => [
        'perangkat_id' => 'fk:iot.perangkat|Perangkat|!*?^', 'tanggal' => 'date|Tanggal|!*', 'parameter' => 'str|Parameter|!*?', 'rata' => 'dec4|Rata-rata|!*', 'minimum' => 'dec4|Minimum|!*', 'maksimum' => 'dec4|Maksimum|!*', 'jumlah_data' => 'int|Jumlah data|!*',
    ]],
]];
