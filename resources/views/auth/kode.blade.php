<!DOCTYPE html>
<html lang="id"><head>@section('judul', 'Verifikasi dua langkah')@include('layouts.kepala')</head>
<body data-aset="{{ asset('aset') }}"><main class="container py-5" style="max-width:420px">
<form method="post" action="{{ route('login.kode.kirim') }}">@csrf
<h1 class="mb-3">Verifikasi dua langkah</h1><p class="text-redup">Masukkan enam angka dari aplikasi autentikator, atau salah satu kode cadangan Anda.</p>
@error('kode')<div class="alert alert-danger" role="alert">{{ $message }}</div>@enderror
<label class="form-label" for="kode">Kode verifikasi</label><input class="form-control form-control-lg mb-3" id="kode" name="kode" required autofocus autocomplete="one-time-code" maxlength="20">
<button class="btn btn-primary btn-lg w-100">Lanjutkan</button><p class="mt-4 small"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p></form></main>
@include('layouts.kaki')</body></html>
