<?php

namespace Modules\Bumdes\Services;

use App\Support\Nomor;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Bumdes\Models\Akun;
use Modules\Bumdes\Models\AsetBumdes;
use Modules\Bumdes\Models\Jurnal;
use Modules\Bumdes\Models\UtangPiutang;

/** Pembukuan berpasangan. Setiap transaksi BUMDes berujung pada jurnal yang seimbang. */
class JurnalService
{
    public const KAS = '1101', BANK = '1102', PIUTANG = '1103', PERSEDIAAN = '1104', ASET = '1201', AKUM = '1202', UTANG = '2101', MODAL = '3101', PENJUALAN = '4101', JASA = '4102', HPP = '5101', SUSUT = '5104', SELISIH = '5106';
    public const BAGAN = [
        ['1101', 'Kas', 'aset', 'operasi'], ['1102', 'Bank', 'aset', 'operasi'], ['1103', 'Piutang Usaha', 'aset', 'operasi'], ['1104', 'Persediaan Barang', 'aset', 'operasi'],
        ['1201', 'Aset Tetap', 'aset', 'investasi'], ['1202', 'Akumulasi Penyusutan', 'aset', 'investasi'], ['2101', 'Utang Usaha', 'kewajiban', 'operasi'], ['2201', 'Pinjaman Jangka Panjang', 'kewajiban', 'pendanaan'],
        ['3101', 'Modal Penyertaan Desa', 'modal', 'pendanaan'], ['3102', 'Laba Ditahan', 'modal', 'pendanaan'], ['3103', 'Bagian PADes Dibayarkan', 'modal', 'pendanaan'], ['4101', 'Penjualan Barang', 'pendapatan', 'operasi'], ['4102', 'Pendapatan Jasa', 'pendapatan', 'operasi'], ['4103', 'Pendapatan Lain', 'pendapatan', 'operasi'],
        ['5101', 'Harga Pokok Penjualan', 'beban', 'operasi'], ['5102', 'Beban Gaji', 'beban', 'operasi'], ['5103', 'Beban Operasional', 'beban', 'operasi'], ['5104', 'Beban Penyusutan', 'beban', 'operasi'], ['5105', 'Beban Pemeliharaan', 'beban', 'operasi'], ['5106', 'Selisih Persediaan', 'beban', 'operasi'],
    ];

    public function siapkanBagan(): void
    {
        foreach (self::BAGAN as [$k, $n, $j, $a]) {
            Akun::firstOrCreate(['kode' => $k], ['nama' => $n, 'jenis' => $j, 'arus_kas' => $a]);
        }
    }

    /** @param array<array{0:string,1:float,2:float}> $baris [kode akun, debit, kredit] */
    public function posting(int $unit, string $tanggal, string $ket, string $sumber, array $baris): Jurnal
    {
        $baris = array_values(array_filter($baris, fn ($b) => round($b[1], 2) != 0 || round($b[2], 2) != 0));
        $d = round(array_sum(array_column($baris, 1)), 2);
        $k = round(array_sum(array_column($baris, 2)), 2);
        if ($d !== $k || $d <= 0) {
            throw ValidationException::withMessages(['jumlah' => "Jurnal tidak seimbang (debit $d, kredit $k)."]);
        }

        return DB::connection('operations')->transaction(function () use ($unit, $tanggal, $ket, $sumber, $baris, $d) {
            $j = Jurnal::create(['nomor' => Nomor::buat('JU', Jurnal::class), 'unit_usaha_id' => $unit, 'tanggal' => $tanggal, 'keterangan' => $ket, 'sumber' => $sumber, 'total' => $d]);
            $akun = Akun::whereIn('kode', array_column($baris, 0))->pluck('id', 'kode');
            foreach ($baris as [$kode, $debit, $kredit]) {
                if (! isset($akun[$kode])) {
                    throw ValidationException::withMessages(['akun' => "Akun $kode belum ada di bagan akun."]);
                }
                $j->daftarJurnalDetail()->create(['akun_id' => $akun[$kode], 'debit' => $debit, 'kredit' => $kredit]);
            }

            return $j;
        }, 3);
    }

    public function bayar(UtangPiutang $u, float $jumlah, string $tanggal, string $akunKas = self::KAS): void
    {
        DB::connection('operations')->transaction(function () use ($u, $jumlah, $tanggal, $akunKas) {
            $u = UtangPiutang::lockForUpdate()->findOrFail($u->id);
            if ($jumlah <= 0 || $jumlah > round($u->jumlah - $u->terbayar, 2)) {
                throw ValidationException::withMessages(['jumlah' => 'Pembayaran melebihi sisa tagihan.']);
            }
            $u->terbayar = round($u->terbayar + $jumlah, 2);
            $u->status = $u->terbayar >= $u->jumlah ? 'lunas' : 'belum_lunas';
            $u->save();
            $this->posting($u->unit_usaha_id, $tanggal, 'Pembayaran '.$u->nomor, 'pembayaran', $u->jenis === 'utang'
                ? [[self::UTANG, $jumlah, 0], [$akunKas, 0, $jumlah]] : [[$akunKas, $jumlah, 0], [self::PIUTANG, 0, $jumlah]]);
        });
    }

    /** Penyusutan garis lurus satu bulan untuk aset yang belum habis nilainya. Aman dijalankan ulang. */
    public function susutkan(string $bulan): int
    {
        $n = 0;
        $akhir = now()->parse($bulan.'-01')->endOfMonth();
        foreach (AsetBumdes::where('tanggal_perolehan', '<=', $akhir->toDateString())->get() as $a) {
            $sumber = "penyusutan:{$a->id}:$bulan";
            $dasar = $a->nilai_perolehan - $a->nilai_residu;
            $nilai = round(min($dasar / max(1, $a->umur_bulan), $dasar - $a->akumulasi_penyusutan), 2);
            if ($nilai <= 0 || Jurnal::where('sumber', $sumber)->exists()) {
                continue;
            }
            DB::connection('operations')->transaction(function () use ($a, $nilai, $akhir, $sumber) {
                $a->update(['akumulasi_penyusutan' => $a->akumulasi_penyusutan + $nilai]);
                $this->posting($a->unit_usaha_id, $akhir->toDateString(), 'Penyusutan '.$a->nama, $sumber, [[self::SUSUT, $nilai, 0], [self::AKUM, 0, $nilai]]);
            });
            $n++;
        }

        return $n;
    }

    /** Saldo per akun; unit null berarti konsolidasi. */
    public function saldo(?string $dari, string $sampai, ?int $unit = null)
    {
        $q = Akun::query()->leftJoin('jurnal_detail as d', fn ($j) => $j->on('d.akun_id', 'akun.id')->whereNull('d.deleted_at'))
            ->leftJoin('jurnal as j', fn ($x) => $x->on('j.id', 'd.jurnal_id')->whereNull('j.deleted_at')->where('j.tanggal', '<=', $sampai)
                ->when($dari, fn ($q) => $q->where('j.tanggal', '>=', $dari))->when($unit, fn ($q) => $q->where('j.unit_usaha_id', $unit)));

        return $q->selectRaw('akun.kode, min(akun.nama) nama, min(akun.jenis) jenis, min(akun.arus_kas) arus_kas, coalesce(sum(case when j.id is not null then d.debit end),0) debit, coalesce(sum(case when j.id is not null then d.kredit end),0) kredit')
            ->groupBy('akun.kode')->orderBy('akun.kode')->get()->map(function ($a) {
                $a->saldo = in_array($a->jenis, ['aset', 'beban']) ? $a->debit - $a->kredit : $a->kredit - $a->debit;

                return $a;
            });
    }

    public function laporan(string $dari, string $sampai, ?int $unit = null): array
    {
        $periode = $this->saldo($dari, $sampai, $unit);
        $neraca = $this->saldo(null, $sampai, $unit);
        $pendapatan = $periode->where('jenis', 'pendapatan')->sum('saldo');
        $beban = $periode->where('jenis', 'beban')->sum('saldo');
        $labaKumulatif = $neraca->where('jenis', 'pendapatan')->sum('saldo') - $neraca->where('jenis', 'beban')->sum('saldo');
        // Arus kas langsung: setiap mutasi kas dikelompokkan menurut akun lawan pada jurnal yang sama.
        $kas = Akun::whereIn('kode', [self::KAS, self::BANK])->pluck('id');
        $arus = ['operasi' => 0, 'investasi' => 0, 'pendanaan' => 0];
        $lawan = Jurnal::join('jurnal_detail as d', 'd.jurnal_id', 'jurnal.id')->join('akun as a', 'a.id', 'd.akun_id')->whereNull('d.deleted_at')
            ->whereBetween('jurnal.tanggal', [$dari, $sampai])->when($unit, fn ($q) => $q->where('jurnal.unit_usaha_id', $unit))->whereNotIn('d.akun_id', $kas)
            ->whereExists(fn ($q) => $q->from('jurnal_detail as k')->whereColumn('k.jurnal_id', 'jurnal.id')->whereNull('k.deleted_at')->whereIn('k.akun_id', $kas))
            ->selectRaw('a.arus_kas k, sum(d.kredit - d.debit) v')->groupBy('a.arus_kas')->pluck('v', 'k');
        foreach ($lawan as $k => $v) {
            $arus[$k] += (float) $v;
        }
        $awal = $this->saldo(null, now()->parse($dari)->subDay()->toDateString(), $unit)->whereIn('kode', [self::KAS, self::BANK])->sum('saldo');

        return [
            'pendapatan' => $periode->where('jenis', 'pendapatan'), 'beban' => $periode->where('jenis', 'beban'), 'total_pendapatan' => $pendapatan, 'total_beban' => $beban, 'laba' => $pendapatan - $beban,
            'aset' => $neraca->where('jenis', 'aset'), 'kewajiban' => $neraca->where('jenis', 'kewajiban'), 'modal' => $neraca->where('jenis', 'modal'), 'laba_kumulatif' => $labaKumulatif,
            'total_aset' => $neraca->where('jenis', 'aset')->sum('saldo'), 'total_pasiva' => $neraca->whereIn('jenis', ['kewajiban', 'modal'])->sum('saldo') + $labaKumulatif,
            'arus' => $arus, 'kas_awal' => $awal, 'kas_akhir' => $neraca->whereIn('kode', [self::KAS, self::BANK])->sum('saldo'),
        ];
    }

    /** Pendapatan, beban, dan laba tiap unit pada satu periode, dengan satu kueri. */
    public function perUnit(string $dari, string $sampai): \Illuminate\Support\Collection
    {
        return Jurnal::join('jurnal_detail as d', 'd.jurnal_id', 'jurnal.id')->join('akun as a', 'a.id', 'd.akun_id')->whereNull('d.deleted_at')->whereBetween('jurnal.tanggal', [$dari, $sampai])->whereNotNull('jurnal.unit_usaha_id')
            ->selectRaw("jurnal.unit_usaha_id u, sum(case a.jenis when 'pendapatan' then d.kredit-d.debit else 0 end) p, sum(case a.jenis when 'beban' then d.debit-d.kredit else 0 end) b")->groupBy('u')->get()->keyBy('u')
            ->map(fn ($r) => ['total_pendapatan' => (float) $r->p, 'total_beban' => (float) $r->b, 'laba' => $r->p - $r->b]);
    }

    public static function akunBayar(string $metode): string
    {
        return ['tunai' => self::KAS, 'transfer' => self::BANK, 'digital_manual' => self::BANK, 'piutang' => self::PIUTANG][$metode];
    }
}
