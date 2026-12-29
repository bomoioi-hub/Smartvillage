@extends('layouts.app')
@section('judul', 'Pantauan gizi balita')
@section('ket', 'Penapisan awal menurut standar antropometri Permenkes 2/2020. Hasil ini bukan diagnosis.')
@section('jejak')<li class="breadcrumb-item">Posyandu Digital</li><li class="breadcrumb-item active" aria-current="page">Pantauan</li>@endsection
@section('isi')
<div class="jalur mb-3"><div><span>Balita terdata</span><b>{{ $balita }}</b></div><div><span>Sudah pernah diukur</span><b>{{ $total }}</b></div><div><span>Menunggu tinjauan nakes</span><b>{{ $tinjau->count() }}</b></div></div>
<div class="row g-3 mb-3">@foreach (['Tinggi menurut umur' => $tbu, 'Berat menurut tinggi' => $bbtb] as $j => $g)<div class="col-lg-6"><section class="panel h-100"><header><h2>{{ $j }}</h2></header><div class="isi"><x-grafik :d="['judul' => $j, 'tipe' => 'bar', 'satuan' => 'anak', 'label' => $g->keys()->all(), 'nilai' => $g->values()->all()]" /></div></section></div>@endforeach</div>
<div class="panel table-responsive"><header><h2>Perlu tinjauan tenaga kesehatan</h2></header><table class="table"><thead><tr><th>Anak</th><th>Posyandu</th><th>Diukur</th><th>Tinggi/umur</th><th>Berat/umur</th><th>Berat/tinggi</th><th></th></tr></thead><tbody>
@forelse ($tinjau as $p)<tr><td><a href="{{ route('posyandu.anak', $p->balita_id) }}">{{ $p->balita->nama }}</a><div class="small text-redup">{{ $p->usia_bulan }} bulan</div></td><td>{{ $p->balita->posyandu?->nama }}</td><td class="text-nowrap">{{ App\Support\Format::tanggal($p->tanggal) }}</td><td>{{ $p->indikasi_tbu ?? '-' }}</td><td>{{ $p->indikasi_bbu ?? '-' }}</td><td>{{ $p->indikasi_bbtb ?? '-' }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('posyandu.anak', $p->balita_id) }}#tinjau">Tinjau</a></td></tr>@empty<tr><td colspan="7"><x-kosong ikon="check2-circle">Tidak ada pemeriksaan yang menunggu tinjauan.</x-kosong></td></tr>@endforelse
</tbody></table></div>
@endsection
