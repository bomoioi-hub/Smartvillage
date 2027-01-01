<?php

namespace Modules\Administrasi\Services;

use Modules\Administrasi\Models\JenisSurat;

/**
 * Templat awal yang disusun sendiri untuk aplikasi ini dan bebas diubah desa.
 * Kolom dasar hukum sengaja kosong: desa mengisinya setelah memeriksa peraturan yang berlaku.
 */
class TemplatBawaan
{
    private const BUKA = "Yang bertanda tangan di bawah ini, [[jabatan_penandatangan]] [[desa]], Kecamatan [[kecamatan]], [[kabupaten]], Provinsi [[provinsi]], menerangkan bahwa:\n\n[[data_diri]]\n\n";
    private const TUTUP = "\n\nSurat keterangan ini dibuat untuk keperluan [[keperluan]].\n\nDemikian surat ini dibuat agar dapat dipergunakan sebagaimana mestinya.";

    /** @return array<string,array{0:string,1:string,2:string,3:string,4:string,5?:int}> kode => nama, judul, isi, isian, syarat, masa berlaku */
    public static function daftar(): array
    {
        return [
            'domisili' => ['Surat Keterangan Domisili', 'Surat Keterangan Domisili', 'Orang tersebut bertempat tinggal di [[alamat_domisili]] sejak [[sejak]] menurut keterangan RT/RW setempat dan catatan desa.', "alamat_domisili|Alamat domisili|panjang|wajib\nsejak|Tinggal sejak|tanggal|wajib", "KTP dan kartu keluarga\nPengantar RT/RW", 180],
            'usaha' => ['Surat Keterangan Usaha', 'Surat Keterangan Usaha', 'Orang tersebut memiliki usaha [[nama_usaha]] di bidang [[bidang_usaha]] yang beralamat di [[alamat_usaha]] dan berjalan sejak [[sejak]]. Surat ini bukan izin usaha dan tidak menggantikan nomor induk berusaha.', "nama_usaha|Nama usaha|teks|wajib\nbidang_usaha|Bidang usaha|teks|wajib\nalamat_usaha|Alamat usaha|panjang|wajib\nsejak|Berjalan sejak|tanggal|wajib", "KTP dan kartu keluarga\nFoto tempat usaha", 365],
            'tidak_mampu' => ['Surat Keterangan Tidak Mampu', 'Surat Keterangan Tidak Mampu', 'Menurut keterangan yang bersangkutan dan RT/RW setempat, keluarga tersebut memerlukan bantuan karena [[alasan]]. Surat ini diberikan untuk [[penerima_manfaat]].', "alasan|Alasan|panjang|wajib\npenerima_manfaat|Nama penerima manfaat|teks|wajib", "KTP dan kartu keluarga\nPengantar RT/RW", 90],
            'kelahiran' => ['Surat Keterangan Kelahiran', 'Surat Keterangan Kelahiran', 'Pelapor tersebut menerangkan kelahiran seorang anak bernama [[nama_anak]], jenis kelamin [[jenis_kelamin_anak]], lahir di [[tempat_lahir_anak]] pada [[tanggal_lahir_anak]], anak dari ayah [[nama_ayah_anak]] dan ibu [[nama_ibu_anak]]. Surat ini bukan akta kelahiran.', "nama_anak|Nama anak|teks|wajib\njenis_kelamin_anak|Jenis kelamin anak|teks|wajib\ntempat_lahir_anak|Tempat lahir|teks|wajib\ntanggal_lahir_anak|Tanggal lahir|tanggal|wajib\nnama_ayah_anak|Nama ayah|teks|\nnama_ibu_anak|Nama ibu|teks|wajib", "Keterangan lahir dari tenaga kesehatan\nKTP dan kartu keluarga orang tua"],
            'kematian' => ['Surat Keterangan Kematian', 'Surat Keterangan Kematian', 'Pelapor tersebut menerangkan bahwa [[nama_almarhum]] telah meninggal dunia pada [[tanggal_meninggal]] di [[tempat_meninggal]] karena [[sebab]]. Hubungan pelapor dengan almarhum adalah [[hubungan]]. Surat ini bukan akta kematian.', "nama_almarhum|Nama almarhum|teks|wajib\ntanggal_meninggal|Tanggal meninggal|tanggal|wajib\ntempat_meninggal|Tempat meninggal|teks|wajib\nsebab|Sebab menurut pelapor|teks|wajib\nhubungan|Hubungan pelapor|teks|wajib", "KTP dan kartu keluarga almarhum\nKTP pelapor"],
            'pengantar_pindah' => ['Surat Pengantar Pindah', 'Surat Pengantar Pindah', 'Orang tersebut bermaksud pindah ke [[alamat_tujuan]] bersama [[jumlah_pengikut]] anggota keluarga karena [[alasan]]. Surat ini merupakan pengantar untuk pengurusan pada dinas yang membidangi kependudukan.', "alamat_tujuan|Alamat tujuan|panjang|wajib\njumlah_pengikut|Jumlah anggota keluarga yang ikut|angka|wajib\nalasan|Alasan pindah|teks|wajib", "KTP dan kartu keluarga", 30],
            'pengantar_adminduk' => ['Surat Pengantar Administrasi Kependudukan', 'Surat Pengantar', 'Orang tersebut adalah warga yang akan mengurus [[layanan]] pada dinas yang membidangi kependudukan dan pencatatan sipil.', "layanan|Dokumen yang diurus|teks|wajib", "KTP atau kartu keluarga", 30],
            'ahli_waris' => ['Surat Keterangan Ahli Waris', 'Surat Keterangan Ahli Waris', 'Berdasarkan pernyataan para ahli waris dan keterangan saksi, almarhum [[nama_almarhum]] yang meninggal pada [[tanggal_meninggal]] meninggalkan ahli waris sebagai berikut: [[daftar_ahli_waris]]. Saksi: [[saksi]]. Kebenaran pernyataan menjadi tanggung jawab para ahli waris.', "nama_almarhum|Nama pewaris|teks|wajib\ntanggal_meninggal|Tanggal meninggal|tanggal|wajib\ndaftar_ahli_waris|Daftar ahli waris dan hubungannya|panjang|wajib\nsaksi|Nama saksi|teks|wajib", "Surat kematian\nKartu keluarga\nSurat pernyataan ahli waris\nKTP saksi"],
            'penghasilan' => ['Surat Keterangan Penghasilan', 'Surat Keterangan Penghasilan', 'Menurut pernyataan yang bersangkutan, penghasilan rata-rata setiap bulan dari pekerjaan sebagai [[pekerjaan_diterangkan]] adalah Rp[[penghasilan]].', "pekerjaan_diterangkan|Pekerjaan|teks|wajib\npenghasilan|Penghasilan per bulan (rupiah)|angka|wajib", "KTP dan kartu keluarga\nSurat pernyataan penghasilan", 90],
            'tanah' => ['Surat Keterangan Tanah', 'Surat Keterangan Tanah', 'Menurut catatan desa dan keterangan saksi batas, orang tersebut menguasai sebidang tanah di [[lokasi_tanah]] seluas [[luas_m2]] meter persegi dengan batas utara [[batas_utara]], timur [[batas_timur]], selatan [[batas_selatan]], dan barat [[batas_barat]]. Surat ini bukan sertifikat hak atas tanah.', "lokasi_tanah|Lokasi tanah|panjang|wajib\nluas_m2|Luas (meter persegi)|angka|wajib\nbatas_utara|Batas utara|teks|wajib\nbatas_timur|Batas timur|teks|wajib\nbatas_selatan|Batas selatan|teks|wajib\nbatas_barat|Batas barat|teks|wajib", "KTP dan kartu keluarga\nBukti penguasaan tanah\nPernyataan saksi batas"],
            'pengantar_nikah' => ['Surat Pengantar Nikah', 'Surat Pengantar Nikah', 'Orang tersebut berstatus [[status_nikah]] dan bermaksud menikah dengan [[nama_calon]] pada [[tanggal_rencana]] di [[tempat_nikah]].', "status_nikah|Status perkawinan|teks|wajib\nnama_calon|Nama calon pasangan|teks|wajib\ntanggal_rencana|Rencana tanggal|tanggal|wajib\ntempat_nikah|Tempat|teks|wajib", "KTP dan kartu keluarga\nAkta kelahiran\nPengantar RT/RW", 90],
            'keterangan_umum' => ['Surat Keterangan', 'Surat Keterangan', '[[keterangan]]', "keterangan|Isi keterangan|panjang|wajib", 'KTP dan kartu keluarga'],
        ];
    }

    /** Menambah templat yang belum ada; templat yang sudah diubah desa tidak ditimpa. */
    public static function pasang(): int
    {
        $n = 0;
        foreach (self::daftar() as $kode => $t) {
            if (! JenisSurat::withTrashed()->where('kode', $kode)->exists()) {
                JenisSurat::create(['kode' => $kode, 'nama' => $t[0], 'judul_cetak' => $t[1], 'isi_templat' => self::BUKA.$t[2].self::TUTUP, 'isian' => $t[3], 'syarat' => $t[4], 'masa_berlaku_hari' => $t[5] ?? null, 'format_nomor' => '{urut}/{kode}/{desa}/{bulan}/{tahun}', 'portal' => true, 'aktif' => true]);
                $n++;
            }
        }

        return $n;
    }
}
