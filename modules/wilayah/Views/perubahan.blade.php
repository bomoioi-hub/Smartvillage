@extends('layouts.app')
@section('judul', 'Riwayat perubahan wilayah')
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('wilayah.index') }}">Master wilayah</a></li><li class="breadcrumb-item active" aria-current="page">Riwayat</li>@endsection
@section('isi')
@if (auth()->user()->punyaIzin('sistem.wilayah.setujui'))
<form class="panel mb-3" method="post" action="{{ route('wilayah.catat') }}">@csrf<header><h2>Catat pemekaran atau penggabungan</h2></header><div class="isi row g-2 align-items-end">
<div class="col-md-2"><label class="form-label" for="jenis">Peristiwa</label><select class="form-select" id="jenis" name="jenis"><option value="pemekaran">Pemekaran</option><option value="penggabungan">Penggabungan</option></select></div>
<div class="col-md-2"><label class="form-label" for="asal">Kode asal</label><input class="form-control" id="asal" name="asal" value="{{ old('asal') }}" required></div><div class="col-md-2"><label class="form-label" for="hasil">Kode hasil</label><input class="form-control" id="hasil" name="hasil" value="{{ old('hasil') }}" required></div>
<div class="col-md-3"><label class="form-label" for="dasar">Dasar hukum</label><input class="form-control" id="dasar" name="dasar" value="{{ old('dasar') }}" required></div><div class="col-md-2"><label class="form-label" for="tanggal">Tanggal berlaku</label><input class="form-control" type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required></div><div class="col-auto"><button class="btn btn-primary">Catat</button></div></div></form>@endif
<div class="panel table-responsive"><table class="table"><thead><tr><th>Tanggal</th><th>Peristiwa</th><th>Wilayah</th><th>Dari</th><th>Menjadi</th><th>Dasar</th><th>Petugas</th></tr></thead><tbody>
@forelse ($daftar as $c)<tr><td>{{ App\Support\Format::tanggal($c->tanggal) }}</td><td>{{ Str::ucfirst(str_replace('_', ' ', $c->jenis)) }}</td><td><a href="{{ route('wilayah.rinci', $c->region_id) }}">{{ $c->region->name }}</a></td><td>{{ $c->dari ?? '-' }}</td><td>{{ $c->ke ?? '-' }}</td><td class="small">{{ $c->dasar }}</td><td>{{ $c->user?->name ?? 'sistem' }}</td></tr>
@empty<tr><td colspan="7"><x-kosong ikon="clock-history">Belum ada perubahan yang tercatat.</x-kosong></td></tr>@endforelse</tbody></table><div class="isi">{{ $daftar->links() }}</div></div>
@endsection
