<?php

namespace Modules\Hukum\Services;

use Modules\Hukum\Models\HubunganRegulasi;
use Modules\Hukum\Models\Regulasi;

/** Daftar rujukan tanpa bunyi pasal. Status hanya diisi bila terbaca pada sumber yang ditautkan. */
class DaftarAwal
{
    private const DATA = [
        ['UU 6/2014', 'uu_perppu', '6', 2014, 'Desa', 'diubah', '2027-01-01', 'https://peraturan.bpk.go.id/Details/38582/permendesa-no-21-tahun-2020', 'Diubah terakhir dengan UU 3/2024.'],
        ['UU 3/2024', 'uu_perppu', '3', 2024, 'Perubahan Kedua atas Undang-Undang Nomor 6 Tahun 2014 tentang Desa', 'berlaku', '2027-01-01', 'https://peraturan.bpk.go.id/Details/283617/uu-no-3-tahun-2024', null],
        ['UU 12/2011', 'uu_perppu', '12', 2011, 'Pembentukan Peraturan Perundang-undangan', 'belum_diperiksa', null, 'https://peraturan.bpk.go.id/Details/39188', 'Periksa perubahannya sebelum dipakai.'],
        ['UU 27/2022', 'uu_perppu', '27', 2022, 'Pelindungan Data Pribadi', 'belum_diperiksa', null, 'https://peraturan.bpk.go.id/Details/229798/uu-no-27-tahun-2022', null],
        ['PP 16/2026', 'pp', '16', 2026, 'Peraturan pelaksanaan Undang-Undang tentang Desa', 'berlaku', '2027-01-01', 'https://perpajakan.ddtc.co.id/id/sumber-hukum/peraturan-pusat/peraturan-pemerintah-16-tahun-2026', 'Menggantikan PP 43/2014. Cocokkan judul lengkap dengan naskah resmi.'],
        ['PP 43/2014', 'pp', '43', 2014, 'Peraturan Pelaksanaan Undang-Undang Nomor 6 Tahun 2014 tentang Desa', 'dicabut', '2027-01-01', 'https://news.ddtc.co.id/berita/nasional/1820017/pp-162026-atur-alokasi-bagian-hasil-pdrd-untuk-desa', 'Digantikan PP 16/2026 menurut sumber yang ditautkan.'],
        ['Permendagri 111/2014', 'peraturan_menteri', '111', 2014, 'Pedoman Teknis Peraturan di Desa', 'belum_diperiksa', null, 'https://peraturan.go.id/files/bn2091-2014.pdf', 'Statusnya setelah PP 16/2026 belum diperiksa.'],
        ['Permendagri 47/2016', 'peraturan_menteri', '47', 2016, 'Administrasi Pemerintahan Desa', 'belum_diperiksa', null, 'https://peraturan.go.id/files/bn1100-2016.pdf', 'Statusnya setelah PP 16/2026 belum diperiksa.'],
    ];

    public static function pasang(): int
    {
        $n = 0;
        foreach (self::DATA as [$s, $j, $no, $th, $t, $st, $per, $url, $c]) {
            $n += (int) Regulasi::withTrashed()->firstOrCreate(['nama_singkat' => $s], ['jenis' => $j, 'nomor' => $no, 'tahun' => $th, 'tentang' => $t, 'status' => $st, 'status_diperiksa_pada' => $per, 'sumber_url' => $url, 'catatan' => $c])->wasRecentlyCreated;
        }
        $id = Regulasi::pluck('id', 'nama_singkat');
        foreach ([['UU 3/2024', 'mengubah', 'UU 6/2014'], ['PP 16/2026', 'mencabut', 'PP 43/2014']] as [$a, $h, $b]) {
            isset($id[$a], $id[$b]) && HubunganRegulasi::withTrashed()->firstOrCreate(['regulasi_id' => $id[$a], 'jenis' => $h, 'terhadap_id' => $id[$b]]);
        }

        return $n;
    }
}
