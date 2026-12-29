@extends('layouts.app')
@section('judul', 'Profil dan kata sandi')
@section('jejak')<li class="breadcrumb-item active" aria-current="page">Profil</li>@endsection
@section('isi')
@if ($u->must_change_password)<div class="alert alert-warning">Kata sandi Anda dibuat oleh admin. Ganti sebelum melanjutkan.</div>@endif
<div class="row g-3">
<div class="col-lg-6"><form class="panel" method="post" action="{{ route('profil.simpan') }}">@csrf<header><h2>Data akun</h2></header><div class="isi vstack gap-3">
    <dl class="rincian"><dt>Nama pengguna</dt><dd>{{ $u->username }}</dd><dt>Peran</dt><dd>{{ $u->role->name }}</dd><dt>Cakupan</dt><dd>{{ $u->cakupan() }}</dd></dl>
    <div><label class="form-label wajib" for="name">Nama lengkap</label><input class="form-control" id="name" name="name" value="{{ old('name', $u->name) }}" required></div>
    <div><label class="form-label" for="email">Email</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email', $u->email) }}"></div>
    <div><label class="form-label" for="phone">Telepon</label><input class="form-control" id="phone" name="phone" value="{{ old('phone', $u->phone) }}"></div>
    <div><button class="btn btn-primary">Simpan profil</button></div></div></form></div>
<div class="col-lg-6"><form class="panel" method="post" action="{{ route('profil.sandi') }}">@csrf<header><h2>Ganti kata sandi</h2></header><div class="isi vstack gap-3">
    <div><label class="form-label wajib" for="cp">Kata sandi sekarang</label><input class="form-control" type="password" id="cp" name="current_password" required autocomplete="current-password"></div>
    <div><label class="form-label wajib" for="np">Kata sandi baru</label><input class="form-control" type="password" id="np" name="password" required minlength="10" autocomplete="new-password"><div class="form-text">Sedikitnya 10 karakter, berisi huruf dan angka.</div></div>
    <div><label class="form-label wajib" for="np2">Ulangi kata sandi baru</label><input class="form-control" type="password" id="np2" name="password_confirmation" required autocomplete="new-password"></div>
    <div><button class="btn btn-primary">Ganti kata sandi</button></div></div></form></div>
</div>
@endsection
