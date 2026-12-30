<?php

namespace Modules\Perencanaan\Services;

use App\Support\Format;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Modules\Indeks\Models\VillageIndexAssessments;
use Modules\Indeks\Models\VillageIndexIndicators;
use Modules\Indeks\Models\VillageIndexScores;
use Modules\Kualitas\Models\NilaiMutu;
use Modules\Kualitas\Services\MutuService;
use Modules\Perencanaan\Models\VillageRecommendations as R;
use Modules\Sdgs\Models\SdgsAssessmentDetails;
use Modules\Sdgs\Models\SdgsAssessments;

/**
 * AI Village Advisor: penalaran berbasis aturan atas skor yang sudah tersimpan. Setiap saran menyebut nilai, target, sumber,
 * alasan, dan tingkat keyakinannya. Tidak ada data penduduk yang dikirim keluar dan keputusan tetap pada pemerintah desa.
 */
class RekomendasiService
{
    public const METODE = 'Aturan kesenjangan terhadap target, tanpa model bahasa';
    private const MAKS = 12;
    /** Contoh kegiatan umum menurut kata kunci; diperiksa berurutan. Bukan daftar resmi dan harus dicocokkan dengan kewenangan desa. */
    private const PROGRAM = [
        'stunting|gizi|balita' => 'Penguatan posyandu, pemberian makanan tambahan berbahan lokal, dan pendampingan keluarga berisiko stunting.',
        'air minum|sanitasi|jamban|air bersih' => 'Pembangunan atau perbaikan sarana air minum dan sanitasi, disertai pemeliharaan oleh kelompok pengelola.',
        'sampah|lingkungan|pencemaran|limbah' => 'Pengelolaan sampah terpadu tingkat desa dan peraturan desa tentang kebersihan lingkungan.',
        'miskin|kemiskinan|bansos' => 'Pemutakhiran data keluarga miskin, padat karya tunai, dan pendampingan usaha keluarga.',
        'pengangguran|tenaga kerja|lapangan kerja' => 'Pelatihan kerja sesuai kebutuhan setempat dan perluasan unit usaha BUM Desa.',
        'paud|sd/|smp|sma|sekolah|pendidikan|literasi|baca' => 'Dukungan akses sekolah, taman bacaan, dan bantuan transportasi bagi siswa dari lokasi yang jauh.',
        'kesehatan|puskesmas|bidan|dokter|poskesdes|posyandu|bpjs|jaminan sosial' => 'Penguatan layanan kesehatan dasar desa dan pendaftaran warga pada jaminan kesehatan.',
        'jalan|transportasi|angkutan|jembatan' => 'Peningkatan jalan desa dan usulan jalan di luar kewenangan desa melalui musrenbang kecamatan.',
        'listrik|internet|telepon|energi|sinyal' => 'Perluasan akses energi dan internet melalui kerja sama dengan penyedia layanan.',
        'bencana|mitigasi|tangguh' => 'Penyusunan rencana penanggulangan bencana desa, jalur evakuasi, dan simulasi berkala.',
        'bum desa|bumdes|pasar|toko|koperasi|produk|umkm|usaha|ekonomi|kredit|lembaga keuangan' => 'Penguatan BUM Desa, kemitraan pemasaran produk unggulan, dan akses permodalan resmi.',
        'pangan|kelaparan|pertanian|lumbung' => 'Penguatan lumbung pangan desa dan pendampingan kelompok tani.',
        'perempuan|gender|anak' => 'Pelibatan perempuan dalam musyawarah desa dan layanan perlindungan perempuan dan anak.',
        'musyawarah|pemerintah|kelembagaan|tata kelola|aparatur|digital|laporan|keuangan desa|aset' => 'Perbaikan tata kelola melalui pelatihan aparatur, publikasi anggaran, dan digitalisasi layanan.',
        'gotong royong|budaya|adat|olahraga|sosial|keamanan|siskamling' => 'Penguatan kegiatan sosial, budaya, dan keamanan lingkungan berbasis warga.',
        'hutan|laut|mangrove|ekosistem|perikanan' => 'Perlindungan ekosistem setempat bersama kelompok masyarakat pengelola.',
    ];
    private const MUTU = ['completeness' => 'Lengkapi isian penduduk dan keluarga yang kosong melalui pendataan ulang per dusun.', 'accuracy' => 'Cocokkan data dengan dokumen kependudukan dan catat hasil verifikasinya.', 'consistency' => 'Selesaikan temuan data yang saling bertentangan pada menu Kasus Data.', 'uniqueness' => 'Periksa dugaan duplikasi dan putuskan satu per satu.', 'validity' => 'Perbaiki isian yang formatnya tidak sah, terutama NIK dan tanggal.', 'timeliness' => 'Mutakhirkan data yang sudah lama tidak diperiksa.'];

    public function __construct(private Tenancy $t) {}

    /** @return array{baru:int,total:int} */
    public function susun(int $desa): array
    {
        return $this->t->runAs($desa, function () use ($desa) {
            $u = [...$this->sdgs(), ...$this->indeks(), ...$this->mutu()];

            return DB::connection('operations')->transaction(function () use ($u, $desa) {
                $sidik = array_column($u, 'sidik');
                // Usulan yang tidak lagi relevan dihapus; keputusan petugas dipertahankan.
                R::where('status', 'usulan')->whereNotIn('sidik', $sidik ?: ['-'])->get()->each->forceDelete();
                $ada = R::pluck('id', 'sidik');
                $baru = 0;
                foreach ($u as $x) {
                    if (isset($ada[$x['sidik']])) {
                        R::whereKey($ada[$x['sidik']])->first()->update(array_diff_key($x, ['sidik' => 1]));
                    } else {
                        R::create($x + ['status' => 'usulan', 'metode' => self::METODE]);
                        $baru++;
                    }
                }

                return ['baru' => $baru, 'total' => count($u)];
            });
        });
    }

    public static function program(string $teks): string
    {
        foreach (self::PROGRAM as $k => $p) {
            if (preg_match("~\\b($k)~i", mb_strtolower($teks))) {
                return $p;
            }
        }

        return 'Belum ada contoh kegiatan yang cocok. Bahas dalam musyawarah desa.';
    }

    private static function yakin(string $status, float $cakupan, string $jenis = 'internal'): array
    {
        return match (true) {
            $status === 'terverifikasi' && $cakupan >= 80 => ['tinggi', 'Cocokkan kembali dengan kondisi lapangan sebelum dianggarkan.'],
            $status === 'terverifikasi' || $cakupan >= 80 => ['sedang', $status === 'terverifikasi' ? 'Sebagian indikator belum terisi. Lengkapi sebelum menetapkan prioritas.' : 'Penilaian acuan belum diverifikasi.'],
            default => ['rendah', 'Penilaian acuan belum lengkap dan belum diverifikasi.'],
        };
    }

    private function sdgs(): array
    {
        $a = SdgsAssessments::with('versi')->where('jenis', 'internal')->whereNotNull('skor')->orderByDesc('tahun')->orderByDesc('id')->first();
        if (! $a) {
            return [];
        }
        [$yakin, $periksa] = self::yakin($a->status, (float) $a->cakupan);

        return SdgsAssessmentDetails::with('indicator.goal')->where('assessment_id', $a->id)->where('tidak_berlaku', false)->whereNotNull('skor')->where('skor', '<', 80)->orderBy('skor')->orderBy('id')->limit(self::MAKS)->get()->map(function ($d) use ($a, $yakin, $periksa) {
            $i = $d->indicator;
            $f = fn ($v) => $i->arah === 'ada' ? ($v >= 1 ? 'Ada' : 'Tidak ada') : Format::angka($v).' '.$i->satuan;
            $langkah = $i->arah === 'ada' ? null : collect([1, 2, 3])->map(fn ($k) => ($a->tahun + $k).': '.$f(round($d->nilai + ($d->target - $d->nilai) * $k / 3, 2)))->implode(', ');

            return ['tahun' => $a->tahun, 'asal' => 'sdgs', 'masalah' => mb_substr('Capaian rendah pada '.$i->nama, 0, 190), 'indikator' => mb_substr("Tujuan {$i->goal->nomor}, indikator $i->kode", 0, 190), 'nilai_kini' => $f($d->nilai), 'target' => $f($d->target), 'sumber' => mb_substr($d->sumber ?: $a->sumber, 0, 190),
                'alasan' => 'Skor indikator '.Format::angka($d->skor).' dari 100 pada penilaian SDGs internal tahun '.$a->tahun.' dengan instrumen '.$a->versi->nama.'.', 'prioritas' => $d->skor < 40 ? 'tinggi' : ($d->skor < 60 ? 'sedang' : 'rendah'), 'program' => self::program($i->nama.' '.$i->goal->nama), 'target_tahunan' => $langkah ? mb_substr($langkah, 0, 190) : null,
                'anggaran' => 'Belum dapat diperkirakan tanpa RAB', 'keyakinan' => $yakin, 'perlu_verifikasi' => $periksa, 'sidik' => hash('sha256', "sdgs|$a->id|$i->id")];
        })->all();
    }

    private function indeks(): array
    {
        $a = VillageIndexAssessments::with('version')->where('jenis', 'internal')->whereHas('version', fn ($q) => $q->where('kode', '<>', 'IDM-2016'))->where('cakupan', '>', 0)->orderByDesc('tahun')->orderByDesc('id')->first();
        if (! $a) {
            return [];
        }
        [$yakin, $periksa] = self::yakin($a->status, (float) $a->cakupan);
        $maks = collect($a->salinan_metode['dimensi'])->sum(fn ($d) => (float) $d['skor_maks']);
        $s = VillageIndexScores::where('assessment_id', $a->id)->whereNotNull('indicator_id')->where('skor', '<=', 3)->orderBy('skor')->orderBy('indicator_id')->limit(self::MAKS)->pluck('skor', 'indicator_id');
        $b = VillageIndexIndicators::with('dimension')->whereIn('id', $s->keys())->get()->keyBy('id');

        return $s->map(function ($n, $id) use ($a, $b, $maks, $yakin, $periksa) {
            $x = $b[$id];
            $opsi = $x->opsi;
            $naik = collect(array_keys($opsi))->first(fn ($k) => $k > $n);
            $atas = max(array_keys($opsi));

            return ['tahun' => $a->tahun, 'asal' => 'indeks_desa', 'masalah' => mb_substr("$x->indikator: $x->pertanyaan", 0, 190), 'indikator' => mb_substr("{$x->dimension->nama}, pertanyaan $x->urutan", 0, 190), 'nilai_kini' => mb_substr((int) $n.': '.($opsi[(int) $n] ?? ''), 0, 190), 'target' => mb_substr($naik.': '.($opsi[$naik] ?? ''), 0, 190), 'sumber' => mb_substr($a->sumber, 0, 190),
                'alasan' => 'Skor '.(int) $n.' dari 5. Naik ke '.$naik.' menambah nilai Indeks Desa sekitar '.Format::angka(($naik - $n) / $maks * 100).' poin'.($atas > $naik ? ', dan ke '.$atas.' sekitar '.Format::angka(($atas - $n) / $maks * 100).' poin.' : '.'), 'prioritas' => $n <= 1 ? 'tinggi' : ($n <= 2 ? 'sedang' : 'rendah'), 'program' => self::program("$x->indikator $x->pertanyaan $x->subdimensi"), 'target_tahunan' => ($a->tahun + 1).': skor '.$naik,
                'anggaran' => 'Belum dapat diperkirakan tanpa RAB', 'keyakinan' => $yakin, 'perlu_verifikasi' => $periksa, 'sidik' => hash('sha256', "indeks|$a->id|$id")];
        })->values()->all();
    }

    private function mutu(): array
    {
        $m = NilaiMutu::where('cakupan', 'desa')->latest('id')->first();
        if (! $m) {
            return [];
        }
        $o = [];
        foreach (MutuService::LABEL as $k => $l) {
            if ($m->$k !== null && $m->$k < 80) {
                $o[] = ['tahun' => (int) substr($m->periode, 0, 4), 'asal' => 'kualitas_data', 'masalah' => "$l data penduduk belum memadai", 'indikator' => "Dimensi $l", 'nilai_kini' => Format::angka($m->$k).'%', 'target' => '80%', 'sumber' => 'Community Data Quality, periode '.$m->periode, 'alasan' => 'Skor dan peringkat desa bergantung pada data dasar. Dimensi ini berada di bawah batas kelas baik.',
                    'prioritas' => $m->$k < 60 ? 'tinggi' : 'sedang', 'program' => self::MUTU[$k], 'target_tahunan' => null, 'anggaran' => 'Umumnya memakai biaya operasional pendataan', 'keyakinan' => 'tinggi', 'perlu_verifikasi' => 'Lihat rincian temuan pada menu Kualitas Data.', 'sidik' => hash('sha256', "mutu|$k")];
            }
        }

        return $o;
    }
}
