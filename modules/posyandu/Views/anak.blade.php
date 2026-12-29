@extends('layouts.app')
@section('judul', $b->nama)
@section('ket', App\Modules\Field::optionLabel($b->jenis_kelamin).', lahir '.App\Support\Format::tanggal($b->tanggal_lahir).', '.($b->posyandu?->nama ?? 'tanpa posyandu'))
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('posyandu.pantauan') }}">Pantauan</a></li><li class="breadcrumb-item active" aria-current="page">Grafik pertumbuhan</li>@endsection
@php($kurva = function ($k, $kol, $nama) use ($p) {
    $data = array_fill(0, 61, null);
    foreach ($p as $x) { if ($x->usia_bulan <= 60 && $x->$kol) { $data[$x->usia_bulan] = (float) $x->$kol; } }
    $w = [-3 => '--s8', -2 => '--s4', 0 => '--s6', 2 => '--s4', 3 => '--s8'];
    $s = [['nama' => $nama, 'nilai' => $data, 'warna' => '--s1', 'titik' => true]];
    foreach ($k as $z => $v) { $s[] = ['nama' => $z === 0 ? 'Median' : ($z > 0 ? '+' : '').$z.' SD', 'nilai' => $v, 'warna' => $w[$z], 'tipis' => true, 'putus' => $z !== 0]; }
    return ['judul' => $nama, 'tipe' => 'line', 'bebas' => true, 'label' => range(0, 60), 'seri' => $s];
})
@section('isi')
<div class="row g-3"><div class="col-xl-6"><section class="panel"><header><h2>Tinggi menurut umur (cm, bulan)</h2></header><div class="isi"><x-grafik :d="$kurva($tbu, 'tinggi_cm', 'Tinggi anak')" :tinggi="true" /></div></section></div><div class="col-xl-6"><section class="panel"><header><h2>Berat menurut umur (kg, bulan)</h2></header><div class="isi"><x-grafik :d="$kurva($bbu, 'berat_kg', 'Berat anak')" :tinggi="true" /></div></section></div></div>
<div class="panel mt-3 table-responsive" id="tinjau"><header><h2>Riwayat pemeriksaan</h2></header><table class="table"><thead><tr><th>Tanggal</th><th class="angka">Umur</th><th class="angka">Berat</th><th class="angka">Tinggi</th><th>Tinggi/umur</th><th>Berat/umur</th><th>Berat/tinggi</th><th>Tinjauan tenaga kesehatan</th></tr></thead><tbody>
@forelse ($p->reverse() as $x)<tr><td class="text-nowrap">{{ App\Support\Format::tanggal($x->tanggal) }}</td><td class="angka">{{ $x->usia_bulan }} bln</td><td class="angka">@angka($x->berat_kg) kg</td><td class="angka">@angka($x->tinggi_cm) cm</td>@foreach (['tbu', 'bbu', 'bbtb'] as $i)<td>{{ $x->{"indikasi_$i"} ?? '-' }}@if ($x->{"z_$i"} !== null)<div class="small text-redup">z @angka($x->{"z_$i"})</div>@endif</td>@endforeach<td style="min-width:240px">@if ($x->catatan_tinjauan){{ $x->catatan_tinjauan }}@elseif ($x->perlu_tinjauan && auth()->user()->punyaIzin('posyandu.pemeriksaan_balita.verifikasi'))<form method="post" action="{{ route('posyandu.tinjau', $x->id) }}" class="d-flex gap-2">@csrf<input class="form-control form-control-sm" name="catatan_tinjauan" placeholder="Catatan dan tindak lanjut" aria-label="Catatan tinjauan" required><button class="btn btn-sm btn-primary">Simpan</button></form>@elseif ($x->perlu_tinjauan)<x-lencana nilai="belum" teks="Menunggu tinjauan" />@else<span class="text-redup">Tidak diperlukan</span>@endif</td></tr>@empty<tr><td colspan="8"><x-kosong>Belum pernah diperiksa.</x-kosong></td></tr>@endforelse
</tbody></table></div>
<div class="panel mt-3 table-responsive"><header><h2>Imunisasi</h2></header><table class="table"><thead><tr><th>Tanggal</th><th>Vaksin</th><th>Dosis</th></tr></thead><tbody>@forelse ($b->daftarImunisasi as $i)<tr><td>{{ App\Support\Format::tanggal($i->tanggal) }}</td><td>{{ $i->jenis_vaksin }}</td><td>{{ $i->dosis_ke }}</td></tr>@empty<tr><td colspan="3"><x-kosong>Belum ada catatan imunisasi.</x-kosong></td></tr>@endforelse</tbody></table></div>
<p class="small text-redup mt-3">Indikasi dihitung dari z-score dan hanya untuk penapisan. Penetapan status gizi dilakukan oleh tenaga kesehatan.</p>
@endsection
