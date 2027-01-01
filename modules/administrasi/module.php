<?php
// Administrasi desa asli aplikasi ini. Berdiri sendiri, sehingga desa tanpa OpenSID tetap dapat bekerja.
// Cermin baca-saja dari OpenSID tetap berada di modul governance dan tidak berubah.
return ['key' => 'administrasi', 'nama' => 'Administrasi Desa', 'ikon' => 'folder2-open', 'urutan' => 5, 'menu' => [
    ['label' => 'Pelayanan Surat', 'ikon' => 'envelope-paper', 'route' => 'administrasi.surat', 'izin' => 'administrasi.surat_desa.lihat'],
    ['label' => 'Buku Administrasi Desa', 'ikon' => 'journals', 'route' => 'administrasi.buku', 'izin' => 'administrasi.agenda_surat.laporan'],
], 'resources' => [
    'jenis_surat' => ['label' => 'Jenis dan Templat Surat', 'ikon' => 'file-earmark-ruled', 'judul' => 'nama', 'fields' => [
        'kode' => 'str|Kode|!*u||Huruf kecil tanpa spasi, misalnya domisili.', 'nama' => 'str|Nama surat|!*', 'judul_cetak' => 'str|Judul pada surat|!', 'klasifikasi' => 'str|Kode klasifikasi|||Kode klasifikasi arsip yang dipakai desa. Kosong bila belum ditetapkan.',
        'format_nomor' => 'str|Format nomor|!|{urut}/{klasifikasi}/{desa}/{bulan}/{tahun}|Isian: {urut}, {klasifikasi}, {kode}, {desa}, {bulan}, {tahun}.',
        'isi_templat' => 'text|Isi surat|!||Gunakan [[nama_isian]], misalnya [[nama]] atau [[keperluan]]. [[data_diri]] pada baris tersendiri menjadi tabel identitas.',
        'isian' => 'text|Isian tambahan|||Satu baris satu isian: kunci|Label|teks, panjang, angka, atau tanggal|wajib',
        'syarat' => 'text|Persyaratan|', 'dasar_hukum' => 'text|Dasar hukum|||Diisi oleh desa setelah diperiksa. Tidak diisi otomatis.', 'masa_berlaku_hari' => 'int|Masa berlaku (hari)|*', 'portal' => 'bool|Dapat diajukan di portal|*?|1', 'aktif' => 'bool|Aktif|*?|1',
    ]],
    'surat_desa' => ['label' => 'Surat Layanan', 'ikon' => 'envelope-check', 'judul' => 'pemohon', 'tanggal' => 'tanggal', 'sistem' => true, 'sensitif' => true, 'aksi' => 'surat_desa', 'fields' => [
        'nomor_permohonan' => 'str|Nomor permohonan|~!*u', 'jenis_surat_id' => 'fk:administrasi.jenis_surat|Jenis surat|!*?', 'penduduk_id' => 'fk:kependudukan.penduduk|Data penduduk|', 'pemohon' => 'str|Pemohon|!*', 'nik' => 'enc|NIK|', 'kontak' => 'enc|Kontak|', 'keperluan' => 'str|Keperluan|!',
        'data_isian' => 'rahasia|Isian surat|', 'tanggal' => 'date|Tanggal permohonan|!*', 'saluran' => 'enum:loket,portal|Saluran|!*?|loket', 'status' => 'enum:diajukan,diverifikasi,terbit,ditolak,dibatalkan|Status|!*?|diajukan',
        'nomor_surat' => 'str|Nomor surat|*u', 'nomor_urut' => 'int|Nomor urut|', 'tahun' => 'int|Tahun|', 'terbit_pada' => 'datetime|Terbit pada|*', 'berlaku_sampai' => 'date|Berlaku sampai|', 'penandatangan' => 'str|Penanda tangan|', 'jabatan_penandatangan' => 'str|Jabatan penanda tangan|',
        'verifikator_id' => 'int|ID verifikator|', 'penyetuju_id' => 'int|ID penyetuju|', 'catatan' => 'str|Catatan terakhir|', 'isi_terbit' => 'rahasia|Isi saat terbit|', 'sidik_isi' => 'hash|Sidik isi|', 'token' => 'hash|Token keaslian|u', 'kode_lacak' => 'hash|Kode lacak|',
    ]],
    'riwayat_surat' => ['label' => 'Riwayat Surat', 'judul' => 'status', 'sembunyi' => true, 'sistem' => true, 'fields' => [
        'surat_desa_id' => 'fk:administrasi.surat_desa|Surat|!^', 'status' => 'str|Status|!*', 'catatan' => 'text|Catatan|*', 'oleh' => 'str|Oleh|*',
    ]],
    'agenda_surat' => ['label' => 'Agenda Surat Masuk dan Keluar', 'ikon' => 'inboxes', 'judul' => 'perihal', 'tanggal' => 'tanggal_agenda', 'fields' => [
        'arah' => 'enum:masuk,keluar|Arah|!*?', 'nomor_agenda' => 'int|Nomor agenda|~*', 'tanggal_agenda' => 'date|Tanggal diterima atau dikirim|!*', 'nomor_surat' => 'str|Nomor surat|*', 'tanggal_surat' => 'date|Tanggal surat|*', 'pihak' => 'str|Pengirim atau tujuan|!*', 'perihal' => 'str|Perihal|!*',
        'ringkasan' => 'text|Isi singkat|', 'sifat' => 'enum:biasa,penting,segera,rahasia|Sifat|!*?|biasa', 'klasifikasi' => 'str|Kode klasifikasi|', 'status' => 'enum:baru,didisposisi,selesai|Status|~*?|baru', 'ekspedisi_penerima' => 'str|Penerima ekspedisi|', 'ekspedisi_tanggal' => 'date|Tanggal ekspedisi|', 'lokasi_arsip' => 'str|Lokasi arsip fisik|', 'berkas' => 'file:pdf,jpg,jpeg,png,docx|Berkas|',
    ]],
    'disposisi_surat' => ['label' => 'Disposisi', 'ikon' => 'signpost-split', 'judul' => 'kepada', 'fields' => [
        'agenda_surat_id' => 'fk:administrasi.agenda_surat|Surat masuk|!*^', 'kepada' => 'str|Diteruskan kepada|!*', 'instruksi' => 'text|Instruksi|!', 'tenggat' => 'date|Tenggat|*', 'status' => 'enum:belum,dikerjakan,selesai|Status|!*?|belum', 'laporan' => 'text|Laporan pelaksanaan|',
    ]],
    'produk_hukum' => ['label' => 'Produk Hukum Desa', 'ikon' => 'bank2', 'judul' => 'tentang', 'tanggal' => 'tanggal_ditetapkan', 'fields' => [
        'jenis' => 'enum:peraturan_desa,peraturan_bersama,peraturan_kepala_desa,keputusan_kepala_desa,keputusan_bpd|Jenis|!*?', 'nomor' => 'str|Nomor|*', 'tahun' => 'int|Tahun|!*?', 'tentang' => 'str|Tentang|!*', 'uraian' => 'text|Uraian singkat|', 'tanggal_musyawarah' => 'date|Tanggal konsultasi publik|', 'tanggal_kesepakatan_bpd' => 'date|Tanggal kesepakatan dengan BPD|',
        'tanggal_evaluasi' => 'date|Tanggal hasil evaluasi|', 'tanggal_ditetapkan' => 'date|Tanggal ditetapkan|*', 'tanggal_diundangkan' => 'date|Tanggal diundangkan|*', 'nomor_lembaran' => 'str|Nomor lembaran atau berita desa|', 'dilaporkan_pada' => 'date|Tanggal disampaikan kepada bupati atau wali kota|', 'tahap' => 'enum:rancangan,konsultasi_publik,pembahasan_bpd,evaluasi,ditetapkan,diundangkan,dicabut|Tahap|!*?|rancangan', 'keterangan' => 'text|Keterangan|', 'berkas' => 'file:pdf,docx|Berkas|',
    ]],
    'notulen' => ['label' => 'Notulen dan Berita Acara', 'ikon' => 'journal-text', 'judul' => 'judul', 'tanggal' => 'tanggal', 'fields' => [
        'jenis' => 'enum:musyawarah_desa,musrenbang,rapat_bpd,rapat_pemerintah_desa,berita_acara,lainnya|Jenis|!*?', 'nomor' => 'str|Nomor|*', 'tanggal' => 'date|Tanggal|!*', 'tempat' => 'str|Tempat|*', 'judul' => 'str|Acara|!*', 'pimpinan' => 'str|Pimpinan|', 'peserta' => 'int|Jumlah peserta|*', 'perempuan' => 'int|Peserta perempuan|', 'pembahasan' => 'text|Pembahasan|!', 'keputusan' => 'text|Keputusan|', 'tindak_lanjut' => 'text|Tindak lanjut|', 'berkas' => 'file:pdf,docx,jpg,jpeg,png|Daftar hadir atau berkas|',
    ]],
    'pejabat_desa' => ['label' => 'Aparatur dan BPD', 'ikon' => 'person-badge', 'judul' => 'nama', 'fields' => [
        'nama' => 'str|Nama|!*', 'lembaga' => 'enum:pemerintah_desa,bpd|Lembaga|!*?|pemerintah_desa', 'jabatan' => 'str|Jabatan|!*', 'nip' => 'str|NIP|', 'niap' => 'str|NIAP|', 'jenis_kelamin' => 'enum:L,P|Jenis kelamin|!*', 'tempat_lahir' => 'str|Tempat lahir|', 'tanggal_lahir' => 'date|Tanggal lahir|', 'pendidikan' => 'str|Pendidikan terakhir|', 'nomor_sk' => 'str|Nomor keputusan pengangkatan|', 'tanggal_sk' => 'date|Tanggal keputusan pengangkatan|', 'akhir_jabatan' => 'date|Akhir masa jabatan|*', 'boleh_tanda_tangan' => 'bool|Berwenang menandatangani surat|*?|0', 'gambar_ttd' => 'image|Gambar tanda tangan|||Gambar tanda tangan bukan tanda tangan elektronik tersertifikasi.', 'aktif' => 'bool|Aktif|*?|1',
    ]],
    'riwayat_jabatan' => ['label' => 'Riwayat Jabatan', 'ikon' => 'clock-history', 'judul' => 'jabatan', 'tanggal' => 'mulai', 'fields' => [
        'pejabat_desa_id' => 'fk:administrasi.pejabat_desa|Nama|!*?^', 'jabatan' => 'str|Jabatan|!*', 'nomor_sk' => 'str|Nomor keputusan|*', 'mulai' => 'date|Mulai|!*', 'selesai' => 'date|Selesai|*', 'keterangan' => 'str|Keterangan|',
    ]],
    'wilayah_desa' => ['label' => 'Dusun, RW, dan RT', 'ikon' => 'diagram-3', 'judul' => 'nama', 'fields' => [
        'tingkat' => 'enum:dusun,rw,rt|Tingkat|!*?', 'nama' => 'str|Nama atau nomor|!*', 'dusun' => 'str|Dusun induk|*', 'rw' => 'str|RW induk|*', 'ketua' => 'str|Kepala atau ketua|*', 'telepon' => 'str|Telepon|', 'aktif' => 'bool|Aktif|*|1',
    ]],
    'aset_desa' => ['label' => 'Inventaris dan Kekayaan Desa', 'ikon' => 'boxes', 'judul' => 'nama', 'tanggal' => 'tanggal_perolehan', 'fields' => [
        'kode_barang' => 'str|Kode barang|*', 'nama' => 'str|Nama barang|!*', 'golongan' => 'enum:tanah,peralatan_mesin,gedung_bangunan,jalan_irigasi_jaringan,aset_lain,konstruksi|Golongan|!*?', 'asal' => 'enum:dibeli_sendiri,bantuan_pemerintah_pusat,bantuan_provinsi,bantuan_kabupaten,sumbangan|Asal|!*?', 'tanggal_perolehan' => 'date|Tanggal perolehan|!*', 'jumlah' => 'int|Jumlah|!*|1', 'nilai' => 'money|Nilai perolehan|!*', 'kondisi' => 'enum:baik,rusak_ringan,rusak_berat|Kondisi|!*?|baik', 'lokasi' => 'str|Lokasi|*', 'penanggung_jawab' => 'str|Penanggung jawab|', 'dihapus_tanggal' => 'date|Tanggal penghapusan|', 'alasan_penghapusan' => 'str|Alasan penghapusan|', 'foto' => 'image|Foto|', 'keterangan' => 'text|Keterangan|',
    ]],
    'tanah_desa' => ['label' => 'Tanah Kas Desa dan Tanah di Desa', 'ikon' => 'map', 'judul' => 'nama', 'peta' => true, 'fields' => [
        'buku' => 'enum:tanah_kas_desa,tanah_di_desa|Buku|!*?', 'nama' => 'str|Asal atau pemilik|!*', 'nomor_bukti' => 'str|Nomor sertifikat, letter C, atau persil|*', 'luas_m2' => 'dec|Luas (m²)|!*', 'status_hak' => 'enum:hak_milik,hak_guna_bangunan,hak_pakai,hak_guna_usaha,hak_pengelolaan,wakaf,belum_bersertifikat,lainnya|Status hak|!*?', 'penggunaan' => 'enum:sawah,ladang,kebun,perumahan,perdagangan,perkantoran,fasilitas_umum,hutan,lainnya|Penggunaan|!*?', 'lokasi' => 'str|Lokasi|*', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|', 'keterangan' => 'text|Keterangan|',
    ]],
    'kas_desa' => ['label' => 'Buku Kas dan Bank Desa', 'ikon' => 'cash-coin', 'judul' => 'uraian', 'tanggal' => 'tanggal', 'fields' => [
        'buku' => 'enum:kas_umum,kas_pembantu,kas_pembantu_kegiatan,bank|Buku|!*?', 'tanggal' => 'date|Tanggal|!*', 'nomor_bukti' => 'str|Nomor bukti|*', 'kode_rekening' => 'str|Kode rekening|*', 'uraian' => 'str|Uraian|!*', 'penerimaan' => 'money|Penerimaan|!*|0', 'pengeluaran' => 'money|Pengeluaran|!*|0', 'kegiatan' => 'str|Kegiatan|', 'berkas' => 'file:pdf,jpg,jpeg,png|Bukti|',
    ]],
    'kader_desa' => ['label' => 'Kader Pemberdayaan Masyarakat', 'ikon' => 'people', 'judul' => 'nama', 'fields' => [
        'nama' => 'str|Nama|!*', 'jenis_kelamin' => 'enum:L,P|Jenis kelamin|!*?', 'umur' => 'int|Umur|*', 'pendidikan' => 'str|Pendidikan atau kursus|*', 'bidang' => 'str|Bidang|!*', 'alamat' => 'str|Alamat|', 'keterangan' => 'str|Keterangan|',
    ]],
    'usulan_penduduk' => ['label' => 'Usulan Perubahan Penduduk', 'ikon' => 'person-lines-fill', 'judul' => 'nama', 'tanggal' => 'tanggal_peristiwa', 'sensitif' => true, 'aksi' => 'usulan_penduduk', 'fields' => [
        'jenis' => 'enum:kelahiran,kematian,kedatangan,kepindahan,perubahan_data|Peristiwa|!*?', 'penduduk_id' => 'fk:kependudukan.penduduk|Penduduk yang berubah|||Kosongkan untuk kelahiran dan kedatangan penduduk baru.', 'keluarga_id' => 'fk:kependudukan.keluarga|Keluarga tujuan|', 'nama' => 'str|Nama|!*', 'nik' => 'enc|NIK|', 'jenis_kelamin' => 'enum:L,P|Jenis kelamin|', 'tempat_lahir' => 'str|Tempat lahir|', 'tanggal_lahir' => 'date|Tanggal lahir|', 'nama_ayah' => 'str|Nama ayah|', 'nama_ibu' => 'str|Nama ibu|', 'pekerjaan' => 'str|Pekerjaan|', 'alamat' => 'text|Alamat|', 'dusun' => 'str|Dusun|',
        'tanggal_peristiwa' => 'date|Tanggal peristiwa|!*', 'dasar' => 'str|Dokumen dasar|!||Nomor surat keterangan atau akta.', 'keterangan' => 'str|Asal, tujuan, atau sebab|', 'berkas' => 'file:pdf,jpg,jpeg,png|Dokumen pendukung|', 'status' => 'enum:diajukan,disetujui,ditolak|Status|~*?|diajukan', 'diputus_oleh' => 'int|ID pemutus|~', 'diputus_pada' => 'datetime|Diputus pada|~', 'alasan' => 'str|Alasan keputusan|~',
    ]],
]];
