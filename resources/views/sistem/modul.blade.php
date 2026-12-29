@extends('layouts.app')
@section('judul', 'Modul')
@section('ket', 'Modul yang dimatikan tersembunyi untuk semua desa. Datanya tetap tersimpan.')
@section('jejak')<li class="breadcrumb-item">Sistem</li><li class="breadcrumb-item active" aria-current="page">Modul</li>@endsection
@section('isi')
<form class="panel" method="post" action="{{ route('sistem.modul.simpan') }}">@csrf<table class="table"><thead><tr><th>Modul</th><th class="angka">Jenis data</th><th class="text-center">Aktif</th></tr></thead><tbody>
@foreach ($mm->all() as $k => $m)@php($inti = $m['inti'] ?? false)<tr><td><i class="bi bi-{{ $m['ikon'] }} me-2 text-redup"></i><label for="mo-{{ $k }}">{{ $m['nama'] }}</label>@if ($inti) <span class="small text-redup">wajib</span>@endif</td><td class="angka">{{ count($mm->resources($k)) }}</td><td class="text-center"><input class="form-check-input" type="checkbox" id="mo-{{ $k }}" name="aktif[]" value="{{ $k }}" @checked($inti || ($status[$k]->aktif ?? true)) @disabled($inti)></td></tr>@endforeach
</tbody></table><div class="isi"><button class="btn btn-primary">Simpan</button></div></form>
@endsection
