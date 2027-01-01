<?php

namespace Modules\Administrasi\Services;

use App\Modules\Field;
use App\Support\Format;
use Modules\Administrasi\Models as A;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kependudukan\Models\RiwayatPenduduk;

/**
 * Buku administrasi desa. Nama buku mengikuti Permendagri 47/2016 Pasal 5 sampai Pasal 9.
 * Susunan kolomnya disusun dari data aplikasi dan belum dicocokkan dengan format lampiran peraturan itu.
 */
class BukuService
{
    public const SUMBER = 'https://peraturan.go.id/files/bn1100-2016.pdf';
    public const KELOMPOK = ['umum' => ['Administrasi Umum', 'Pasal 5 ayat (2)'], 'penduduk' => ['Administrasi Penduduk', 'Pasal 6 ayat (2)'], 'keuangan' => ['Administrasi Keuangan', 'Pasal 7 ayat (2)'], 'pembangunan' => ['Administrasi Pembangunan', 'Pasal 8 ayat (2)'], 'lainnya' => ['Administrasi Lainnya', 'Pasal 9 ayat (2)']];
    /** kunci => [kelompok, nama, izin tambahan] */
    public const DAFTAR = [
        'peraturan' => ['umum', 'Buku Peraturan di Desa'], 'keputusan' => ['umum', 'Buku Keputusan Kepala Desa'], 'inventaris' => ['umum', 'Buku Inventaris dan Kekayaan Desa'], 'aparat' => ['umum', 'Buku Aparat Pemerintah Desa'], 'tanah_kas' => ['umum', 'Buku Tanah Kas Desa'], 'tanah' => ['umum', 'Buku Tanah di Desa'], 'agenda' => ['umum', 'Buku Agenda'], 'ekspedisi' => ['umum', 'Buku Ekspedisi'], 'lembaran' => ['umum', 'Buku Lembaran Desa dan Berita Desa'],
        'induk_penduduk' => ['penduduk', 'Buku Induk Penduduk', 'kependudukan.penduduk.laporan'], 'mutasi' => ['penduduk', 'Buku Mutasi Penduduk Desa', 'kependudukan.penduduk.laporan'], 'rekapitulasi' => ['penduduk', 'Buku Rekapitulasi Jumlah Penduduk'], 'sementara' => ['penduduk', 'Buku Penduduk Sementara', 'kependudukan.penduduk.laporan'], 'ktp_kk' => ['penduduk', 'Buku KTP dan Buku KK', 'kependudukan.penduduk.laporan'],
        'apbdes' => ['keuangan', 'Buku APB Desa'], 'kas_umum' => ['keuangan', 'Buku Kas Umum'], 'kas_pembantu' => ['keuangan', 'Buku Kas Pembantu'], 'kas_pembantu_kegiatan' => ['keuangan', 'Buku Kas Pembantu Kegiatan'], 'bank' => ['keuangan', 'Buku Bank Desa'],
        'kegiatan' => ['pembangunan', 'Buku Kegiatan Pembangunan'], 'hasil' => ['pembangunan', 'Buku Inventarisasi Hasil-hasil Pembangunan'], 'kader' => ['pembangunan', 'Buku Kader Pendampingan dan Pemberdayaan Masyarakat'],
        'bpd' => ['lainnya', 'Buku Administrasi BPD'], 'musyawarah' => ['lainnya', 'Buku Musyawarah Desa'],
    ];

    /** @return array<int,array{judul?:string,kolom:array,baris:array}> */
    public function isi(string $b, string $dari, string $sampai, bool $nikLengkap = false): array
    {
        $t = fn ($v) => $v ? Format::tanggal($v) : '-';
        $o = fn ($v) => Field::optionLabel($v);
        $rp = fn ($v) => Format::rupiah($v);
        $nik = fn ($v) => blank($v) ? '-' : ($nikLengkap ? (string) $v : Field::mask((string) $v));
        $umur = fn ($q, $k) => $q->whereBetween($k, [$dari, $sampai])->orderBy($k)->orderBy('id');
        $buat = fn (array $kolom, iterable $data, callable $f) => [['kolom' => ['No.', ...$kolom], 'baris' => collect($data)->values()->map(fn ($x, $i) => [$i + 1, ...$f($x)])->all()]];

        return match ($b) {
            'peraturan' => $buat(['Jenis', 'Nomor dan tahun', 'Tentang', 'Kesepakatan BPD', 'Ditetapkan', 'Diundangkan', 'Tahap'], A\ProdukHukum::whereIn('jenis', ['peraturan_desa', 'peraturan_bersama', 'peraturan_kepala_desa'])->whereBetween('tahun', [(int) $dari, (int) $sampai])->orderBy('tahun')->orderBy('id')->get(), fn ($x) => [$o($x->jenis), ($x->nomor ?: '-').'/'.$x->tahun, $x->tentang, $t($x->tanggal_kesepakatan_bpd), $t($x->tanggal_ditetapkan), $t($x->tanggal_diundangkan), $o($x->tahap)]),
            'keputusan' => $buat(['Nomor', 'Tanggal', 'Tentang', 'Uraian', 'Keterangan'], $umur(A\ProdukHukum::where('jenis', 'keputusan_kepala_desa'), 'tanggal_ditetapkan')->get(), fn ($x) => [$x->nomor ?: '-', $t($x->tanggal_ditetapkan), $x->tentang, $x->uraian ?: '-', $x->keterangan ?: '-']),
            'lembaran' => $buat(['Jenis', 'Nomor peraturan', 'Tentang', 'Diundangkan', 'Nomor lembaran atau berita'], $umur(A\ProdukHukum::whereNotNull('nomor_lembaran'), 'tanggal_diundangkan')->get(), fn ($x) => [$o($x->jenis), $x->nomor.'/'.$x->tahun, $x->tentang, $t($x->tanggal_diundangkan), $x->nomor_lembaran]),
            'inventaris' => $buat(['Kode', 'Nama barang', 'Golongan', 'Asal', 'Diperoleh', 'Jumlah', 'Nilai', 'Kondisi', 'Dihapus'], A\AsetDesa::where('tanggal_perolehan', '<=', $sampai)->orderBy('golongan')->orderBy('id')->get(), fn ($x) => [$x->kode_barang ?: '-', $x->nama, $o($x->golongan), $o($x->asal), $t($x->tanggal_perolehan), $x->jumlah, $rp($x->nilai), $o($x->kondisi), $t($x->dihapus_tanggal)]),
            'aparat' => $buat(['Nama', 'NIAP', 'NIP', 'Jenis kelamin', 'Lahir', 'Jabatan', 'Pendidikan', 'Keputusan pengangkatan', 'Status'], A\PejabatDesa::where('lembaga', 'pemerintah_desa')->orderBy('id')->get(), fn ($x) => [$x->nama, $x->niap ?: '-', $x->nip ?: '-', $x->jenis_kelamin, ($x->tempat_lahir ?: '-').', '.$t($x->tanggal_lahir), $x->jabatan, $x->pendidikan ?: '-', ($x->nomor_sk ?: '-').', '.$t($x->tanggal_sk), $x->aktif ? 'Aktif' : 'Tidak aktif']),
            'tanah_kas', 'tanah' => $buat(['Asal atau pemilik', 'Bukti', 'Luas (m²)', 'Status hak', 'Penggunaan', 'Lokasi'], A\TanahDesa::where('buku', $b === 'tanah' ? 'tanah_di_desa' : 'tanah_kas_desa')->orderBy('id')->get(), fn ($x) => [$x->nama, $x->nomor_bukti ?: '-', Format::angka($x->luas_m2), $o($x->status_hak), $o($x->penggunaan), $x->lokasi ?: '-']),
            'agenda' => array_map(fn ($a) => ['judul' => 'Surat '.$a] + $buat(['Nomor agenda', 'Tanggal', 'Nomor surat', 'Tanggal surat', $a === 'masuk' ? 'Pengirim' : 'Tujuan', 'Perihal', 'Status'], $umur(A\AgendaSurat::where('arah', $a), 'tanggal_agenda')->get(), fn ($x) => [$x->nomor_agenda, $t($x->tanggal_agenda), $x->nomor_surat ?: '-', $t($x->tanggal_surat), $x->pihak, $x->sifat === 'rahasia' ? '(rahasia)' : $x->perihal, $o($x->status)])[0], ['masuk', 'keluar']),
            'ekspedisi' => $buat(['Tanggal kirim', 'Nomor surat', 'Perihal', 'Tujuan', 'Penerima'], $umur(A\AgendaSurat::where('arah', 'keluar')->whereNotNull('ekspedisi_tanggal'), 'ekspedisi_tanggal')->get(), fn ($x) => [$t($x->ekspedisi_tanggal), $x->nomor_surat ?: '-', $x->sifat === 'rahasia' ? '(rahasia)' : $x->perihal, $x->pihak, $x->ekspedisi_penerima ?: '-']),
            'induk_penduduk', 'sementara' => $buat(['Nama', 'NIK', 'Jenis kelamin', 'Tempat lahir', 'Tanggal lahir', 'Agama', 'Pendidikan', 'Pekerjaan', 'Status perkawinan', 'Hubungan keluarga', 'Status'], Penduduk::when($b === 'sementara', fn ($q) => $q->where('status_penduduk', 'sementara'), fn ($q) => $q->where('status_penduduk', '!=', 'sementara'))->orderBy('keluarga_id')->orderBy('id')->cursor(), fn ($x) => [$x->nama, $nik($x->nik), $x->jenis_kelamin, $x->tempat_lahir ?: '-', $t($x->tanggal_lahir), $o($x->agama), $o($x->pendidikan_terakhir), $x->pekerjaan ?: '-', $o($x->status_perkawinan), $o($x->hubungan_keluarga), $o($x->status_penduduk)]),
            'mutasi' => $buat(['Tanggal', 'Nama', 'Peristiwa', 'Dasar', 'Keterangan'], $umur(RiwayatPenduduk::with('penduduk')->whereIn('jenis', ['datang', 'pindah', 'meninggal', 'tetap', 'sementara']), 'tanggal')->get(), fn ($x) => [$t($x->tanggal), $x->penduduk?->nama ?? '-', $o($x->jenis), $x->dasar ?: '-', $x->keterangan ?: '-']),
            'rekapitulasi' => $buat(['Dusun', 'Laki-laki', 'Perempuan', 'Jumlah'], Penduduk::whereIn('status_penduduk', ['tetap', 'datang'])->selectRaw("coalesce(dusun,'Belum diisi') dusun, sum(jenis_kelamin='L') l, sum(jenis_kelamin='P') p, count(*) n")->groupByRaw("coalesce(dusun,'Belum diisi')")->orderBy('dusun')->get(), fn ($x) => [$x->dusun, (int) $x->l, (int) $x->p, (int) $x->n]),
            'ktp_kk' => $buat(['Nomor KK', 'Nama', 'NIK', 'Jenis kelamin', 'Tanggal lahir', 'Hubungan keluarga', 'Alamat'], Penduduk::with('keluarga')->whereNotNull('keluarga_id')->whereIn('status_penduduk', ['tetap', 'datang'])->orderBy('keluarga_id')->orderBy('id')->cursor(), fn ($x) => [$nik($x->keluarga?->no_kk), $x->nama, $nik($x->nik), $x->jenis_kelamin, $t($x->tanggal_lahir), $o($x->hubungan_keluarga), $x->alamat ?: '-']),
            'apbdes' => $buat(['Tahun', 'Jenis', 'Kode rekening', 'Uraian', 'Anggaran', 'Realisasi'], \Modules\Governance\Models\Anggaran::whereBetween('tahun', [(int) $dari, (int) $sampai])->orderBy('tahun')->orderBy('kode')->get(), fn ($x) => [$x->tahun, $o($x->jenis), $x->kode ?: '-', $x->uraian, $rp($x->anggaran), $rp($x->realisasi)]),
            'kas_umum', 'kas_pembantu', 'kas_pembantu_kegiatan', 'bank' => $this->kas($b, $dari, $sampai),
            'kegiatan', 'hasil' => $buat(['Kegiatan', 'Jenis', 'Lokasi', 'Sumber dana', 'Anggaran', 'Realisasi', 'Progres fisik', 'Selesai'], \Modules\Infrastructure\Models\Proyek::whereBetween('tahun_anggaran', [(int) $dari, (int) $sampai])->when($b === 'hasil', fn ($q) => $q->where('status', 'selesai'))->orderBy('tahun_anggaran')->orderBy('id')->get(), fn ($x) => [$x->nama, $o($x->jenis), $x->lokasi ?: '-', $x->sumber_dana, $rp($x->anggaran), $rp($x->realisasi), Format::angka($x->progres_fisik).'%', $t($x->tanggal_selesai)]),
            'kader' => $buat(['Nama', 'Umur', 'Jenis kelamin', 'Pendidikan', 'Bidang', 'Alamat'], A\KaderDesa::orderBy('nama')->get(), fn ($x) => [$x->nama, $x->umur ?? '-', $x->jenis_kelamin, $x->pendidikan ?: '-', $x->bidang, $x->alamat ?: '-']),
            'bpd' => [['judul' => 'Anggota BPD'] + $buat(['Nama', 'Jabatan', 'Keputusan pengangkatan', 'Akhir masa jabatan'], A\PejabatDesa::where('lembaga', 'bpd')->orderBy('id')->get(), fn ($x) => [$x->nama, $x->jabatan, $x->nomor_sk ?: '-', $t($x->akhir_jabatan)])[0], ['judul' => 'Rapat BPD'] + $this->notulen($umur(A\Notulen::where('jenis', 'rapat_bpd'), 'tanggal')->get(), $buat, $t)[0], ['judul' => 'Keputusan BPD'] + $buat(['Nomor', 'Tahun', 'Tentang', 'Ditetapkan'], A\ProdukHukum::where('jenis', 'keputusan_bpd')->whereBetween('tahun', [(int) $dari, (int) $sampai])->get(), fn ($x) => [$x->nomor ?: '-', $x->tahun, $x->tentang, $t($x->tanggal_ditetapkan)])[0]],
            'musyawarah' => $this->notulen($umur(A\Notulen::whereIn('jenis', ['musyawarah_desa', 'musrenbang']), 'tanggal')->get(), $buat, $t),
        };
    }

    private function notulen($data, callable $buat, callable $t): array
    {
        return $buat(['Tanggal', 'Acara', 'Tempat', 'Pimpinan', 'Peserta', 'Keputusan', 'Tindak lanjut'], $data, fn ($x) => [$t($x->tanggal), $x->judul, $x->tempat ?: '-', $x->pimpinan ?: '-', $x->peserta ?? '-', $x->keputusan ?: '-', $x->tindak_lanjut ?: '-']);
    }

    /** Saldo awal dihitung dari semua transaksi sebelum masa yang dipilih. */
    private function kas(string $b, string $dari, string $sampai): array
    {
        $saldo = (float) A\KasDesa::where('buku', $b)->where('tanggal', '<', $dari)->selectRaw('coalesce(sum(penerimaan-pengeluaran),0) s')->value('s');
        $baris = [['', Format::tanggal($dari), '', '', 'Saldo awal', '', '', Format::rupiah($saldo)]];
        $masuk = $keluar = 0.0;
        foreach (A\KasDesa::where('buku', $b)->whereBetween('tanggal', [$dari, $sampai])->orderBy('tanggal')->orderBy('id')->get() as $i => $x) {
            $saldo += $x->penerimaan - $x->pengeluaran;
            $masuk += $x->penerimaan;
            $keluar += $x->pengeluaran;
            $baris[] = [$i + 1, Format::tanggal($x->tanggal), $x->nomor_bukti ?: '-', $x->kode_rekening ?: '-', $x->uraian, Format::rupiah($x->penerimaan), Format::rupiah($x->pengeluaran), Format::rupiah($saldo)];
        }
        $baris[] = ['', '', '', '', 'Jumlah dan saldo akhir', Format::rupiah($masuk), Format::rupiah($keluar), Format::rupiah($saldo)];

        return [['kolom' => ['No.', 'Tanggal', 'Nomor bukti', 'Kode rekening', 'Uraian', 'Penerimaan', 'Pengeluaran', 'Saldo'], 'baris' => $baris]];
    }
}
