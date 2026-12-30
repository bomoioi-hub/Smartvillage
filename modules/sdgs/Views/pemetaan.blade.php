@extends('layouts.app')
@php($P = Modules\Sdgs\Services\Pemetaan::class)
@section('judul', 'Pemetaan indikator')
@section('ket', 'Menentukan indikator SDGs yang dapat diisi dari data modul lain.')
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('sdgs.index') }}">SDGs Desa</a></li><li class="breadcrumb-item active" aria-current="page">Pemetaan</li>@endsection
@section('isi')
<div class="panel table-responsive mb-3"><header><h2>Sumber yang tersedia</h2></header><table class="table"><thead><tr><th>Sumber</th><th>Nilai desa saat ini</th></tr></thead><tbody>@foreach ($P::KUNCI as $k => $l)<tr><td>{{ $l }}</td><td>{{ $kini === null ? 'Pilih satu desa untuk melihat nilainya' : (($x = $kini[$k]) ? App\Support\Format::angka($x['nilai']).'% ('.$x['sumber'].')' : 'Data belum cukup, perlu terisi '.$P::MIN_TERISI.'%') }}</td></tr>@endforeach</tbody></table></div>
<form method="post" class="panel">@csrf @foreach ($versi as $v)@continue(empty($indikator[$v->id]))<header><h2>{{ $v->nama }}</h2></header><div class="table-responsive"><table class="table"><thead><tr><th>Indikator</th><th>Diisi dari</th></tr></thead><tbody>@foreach ($indikator[$v->id] as $i)@continue($i->satuan !== '%')<tr><td>{{ $i->kode }} {{ $i->nama }}</td><td><select class="form-select form-select-sm" name="peta[{{ $i->id }}]" aria-label="Pemetaan {{ $i->nama }}"><option value="">Isi manual</option>@foreach ($P::KUNCI as $k => $l)<option value="{{ $k }}" @selected($i->pemetaan === $k)>{{ $l }}</option>@endforeach</select></td></tr>@endforeach</tbody></table></div>@endforeach<div class="isi border-top"><button class="btn btn-primary">Simpan pemetaan</button></div></form>
@endsection
