<!DOCTYPE html>
<html lang="id"><head>@section('judul', 'Masuk')@include('layouts.kepala')</head>
<body data-aset="{{ asset('aset') }}">
<div class="masuk">
    <section><div class="fw-bold fs-5">{{ $set['nama_aplikasi'] ?? 'Smart Village AI' }}</div><div><p class="fs-2 fw-semibold lh-sm mb-2" style="max-width:16ch">{{ config('smartvillage.tagline') }}</p>@if ($set['instansi'] ?? '')<p class="mb-0">{{ $set['instansi'] }}</p>@endif
    <div class="mt-5 small"><p class="mb-1">Institusi penggagas awal</p><p class="fw-bold fs-6 mb-2">UNIVERSITAS SUMATERA UTARA (USU)</p><p class="mb-1">Inisiator awal</p>@foreach (App\Models\Initiator::daftar() as $x)<div>{{ $x->lengkap() }}</div>@endforeach<p class="mt-3 mb-0"><a class="text-reset" href="{{ route('tentang') }}">Tentang aplikasi, versi {{ config('smartvillage.versi') }}</a></p></div></div></section>
    <div><form method="post" action="{{ route('login.kirim') }}" class="w-100" style="max-width:360px">@csrf
        <h1 class="mb-4">Masuk</h1>
        @error('username')<div class="alert alert-danger" role="alert">{{ $message }}</div>@enderror
        <div class="mb-3"><label class="form-label" for="username">Nama pengguna atau email</label><input class="form-control form-control-lg" id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"></div>
        <div class="mb-3"><label class="form-label" for="password">Kata sandi</label><input class="form-control form-control-lg" type="password" id="password" name="password" required autocomplete="current-password"></div>
        <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="ingat" name="ingat" value="1"><label class="form-check-label" for="ingat">Tetap masuk di perangkat ini</label></div>
        <button class="btn btn-primary btn-lg w-100">Masuk</button>
        <p class="mt-4 small text-redup">Lupa kata sandi? Hubungi admin desa untuk mengatur ulang. <a href="{{ route('beranda') }}">Kembali ke portal</a></p>
    </form></div>
</div>
@include('layouts.kaki')</body></html>
