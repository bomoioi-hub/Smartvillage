@extends('layouts.app')
@section('judul', 'Identitas Desa '.$d->name)
@section('jejak')<li class="breadcrumb-item">Sistem</li><li class="breadcrumb-item active" aria-current="page">Identitas desa</li>@endsection
@php($u = auth()->user())
@section('tombol')<a class="btn btn-outline-primary" href="{{ route('portal', $d->slug) }}" target="_blank" rel="noopener"><i class="bi bi-globe2 me-1"></i>Lihat portal</a>@endsection
@section('isi')
<form method="post" enctype="multipart/form-data" action="{{ route('sistem.desa.simpan', $d->id) }}">@csrf
<fieldset @disabled(! $u->punyaIzin('sistem.wilayah.edit'))>
<div class="panel mb-3"><div class="isi row g-3">
<div class="col-12 d-flex align-items-center gap-3">@if ($d->logo)<img src="{{ route('media', $d->logo) }}" alt="Logo desa" style="height:64px">@endif<div class="flex-grow-1"><label class="form-label" for="logo">Logo desa</label><input class="form-control" type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp"></div></div>
@foreach ([['head_name', 'Kepala desa', 'text'], ['phone', 'Telepon', 'text'], ['email', 'Email', 'email'], ['website', 'Situs web', 'url']] as [$n, $l, $t])<div class="col-md-6"><label class="form-label" for="{{ $n }}">{{ $l }}</label><input class="form-control" type="{{ $t }}" id="{{ $n }}" name="{{ $n }}" value="{{ old($n, $d->$n) }}"></div>@endforeach
<div class="col-12"><label class="form-label" for="address">Alamat kantor</label><input class="form-control" id="address" name="address" value="{{ old('address', $d->address) }}"></div>
<div class="col-md-6"><label class="form-label" for="lat">Lintang</label><input class="form-control" type="number" step="any" id="lat" name="lat" value="{{ old('lat', $d->lat) }}"></div><div class="col-md-6"><label class="form-label" for="lng">Bujur</label><input class="form-control" type="number" step="any" id="lng" name="lng" value="{{ old('lng', $d->lng) }}"></div>
<div class="col-12"><div class="peta kecil" data-peta-form></div></div>
@foreach (['history' => 'Sejarah desa', 'vision' => 'Visi', 'mission' => 'Misi'] as $n => $l)<div class="col-12"><label class="form-label" for="{{ $n }}">{{ $l }}</label><textarea class="form-control" id="{{ $n }}" name="{{ $n }}" rows="{{ $n === 'vision' ? 2 : 5 }}">{{ old($n, $d->$n) }}</textarea></div>@endforeach
</div></div>
@if ($u->punyaIzin('sistem.modul.edit'))<div class="panel mb-3"><header><h2>Modul yang dipakai desa ini</h2></header><div class="isi row g-2"><input type="hidden" name="modul_form" value="1">@foreach ($mm->all() as $k => $m)@continue($m['inti'] ?? false)<div class="col-sm-6 col-lg-4"><div class="form-check"><input class="form-check-input" type="checkbox" id="m-{{ $k }}" name="modul[]" value="{{ $k }}" @checked($modul[$k] ?? true)><label class="form-check-label" for="m-{{ $k }}">{{ $m['nama'] }}</label></div></div>@endforeach</div></div>@endif
<button class="btn btn-primary">Simpan identitas</button></fieldset></form>
@include('layouts.pustaka', ['pakai' => 'peta'])
@endsection
