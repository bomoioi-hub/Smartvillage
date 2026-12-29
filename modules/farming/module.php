<?php
return ['key' => 'farming', 'nama' => 'Smart Farming', 'ikon' => 'flower1', 'urutan' => 20, 'resources' => [
    'kelompok_tani' => ['label' => 'Kelompok Tani', 'ikon' => 'people', 'judul' => 'nama', 'fields' => [
        'nama' => 'str|Nama kelompok|!*u', 'ketua' => 'str|Ketua|*', 'tahun_berdiri' => 'int|Tahun berdiri|*', 'kelas' => 'enum:pemula,lanjut,madya,utama|Kelas kelompok|*?', 'alamat' => 'str|Alamat|',
    ]],
    'petani' => ['label' => 'Petani', 'ikon' => 'person', 'judul' => 'nama', 'fields' => [
        'kelompok_tani_id' => 'fk:farming.kelompok_tani|Kelompok tani|*?', 'nama' => 'str|Nama petani|!*', 'nik' => 'enc|NIK|||Disimpan terenkripsi dan tidak ikut diekspor.', 'jenis_kelamin' => 'enum:L,P|Jenis kelamin|!*?', 'telepon' => 'str|Telepon|', 'alamat' => 'str|Alamat|*',
    ]],
    'lahan' => ['label' => 'Lahan Pertanian', 'ikon' => 'map', 'judul' => 'nama', 'peta' => true, 'fields' => [
        'petani_id' => 'fk:farming.petani|Petani pengelola|!*?', 'nama' => 'str|Nama lahan|!*', 'jenis_lahan' => 'enum:sawah_irigasi,sawah_tadah_hujan,tegalan,kebun,pekarangan|Jenis lahan|!*?', 'status_kelola' => 'enum:milik,sewa,bagi_hasil,pinjam|Status pengelolaan|!*?', 'luas_ha' => 'dec4|Luas (ha)|!*', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|', 'batas' => 'geo|Polygon lahan|',
    ]],
    'tanam' => ['label' => 'Musim Tanam', 'ikon' => 'calendar2-week', 'judul' => 'kode', 'tanggal' => 'tanggal_tanam', 'fields' => [
        'kode' => 'str|Kode tanam|!*u', 'lahan_id' => 'fk:farming.lahan|Lahan|!*?', 'komoditas_id' => 'fk:referensi.komoditas|Komoditas|!*?', 'tanggal_tanam' => 'date|Tanggal tanam|!*', 'estimasi_panen' => 'date|Estimasi panen|!*', 'luas_tanam_ha' => 'dec4|Luas tanam (ha)|!*', 'estimasi_produksi_kg' => 'qty|Estimasi produksi (kg)|', 'kondisi' => 'enum:baik,cukup,terganggu,gagal|Kondisi tanaman|!*?|baik', 'status' => 'enum:rencana,tumbuh,panen,selesai,gagal|Status|!*?|tumbuh',
    ]],
    'panen' => ['label' => 'Realisasi Panen', 'ikon' => 'basket2', 'judul' => 'tanggal', 'tanggal' => 'tanggal', 'fields' => [
        'tanam_id' => 'fk:farming.tanam|Musim tanam|!*', 'tanggal' => 'date|Tanggal panen|!*', 'jumlah_kg' => 'qty|Jumlah (kg)|!*', 'mutu' => 'enum:A,B,C|Mutu|!*?', 'harga_kg' => 'money|Harga jual per kg|!*|0', 'pendapatan' => 'money|Pendapatan|~*|0', 'foto' => 'image|Dokumentasi|',
    ]],
    'saprodi' => ['label' => 'Sarana Produksi dan Biaya', 'ikon' => 'bag', 'judul' => 'nama', 'tanggal' => 'tanggal', 'fields' => [
        'tanam_id' => 'fk:farming.tanam|Musim tanam|!*', 'tanggal' => 'date|Tanggal|!*', 'jenis' => 'enum:benih,pupuk,pestisida,tenaga_kerja,sewa_alat,lainnya|Jenis|!*?', 'nama' => 'str|Nama|!*', 'jumlah' => 'qty|Jumlah|!*', 'satuan' => 'str|Satuan|!*|kg', 'biaya' => 'money|Biaya|!*',
    ]],
    'hama' => ['label' => 'Pemantauan Hama', 'ikon' => 'bug', 'judul' => 'jenis_hama', 'tanggal' => 'tanggal', 'fields' => [
        'lahan_id' => 'fk:farming.lahan|Lahan|!*', 'tanggal' => 'date|Tanggal|!*', 'jenis_hama' => 'str|Hama atau penyakit|!*', 'tingkat' => 'enum:ringan,sedang,berat,puso|Tingkat serangan|!*?', 'tindakan' => 'text|Tindakan|*', 'foto' => 'image|Foto|',
    ]],
    'cuaca' => ['label' => 'Catatan Cuaca', 'ikon' => 'cloud-rain', 'judul' => 'tanggal', 'tanggal' => 'tanggal', 'fields' => [
        'tanggal' => 'date|Tanggal|!*u', 'curah_hujan_mm' => 'dec|Curah hujan (mm)|!*', 'suhu_min' => 'dec|Suhu minimum (°C)|*', 'suhu_maks' => 'dec|Suhu maksimum (°C)|*', 'kelembapan' => 'dec|Kelembapan (%)|*', 'sumber' => 'str|Sumber data|!*||Misalnya penakar hujan desa atau stasiun BMKG terdekat.',
    ]],
]];
