@extends('layouts.app')
@section('judul', 'Pengaturan aplikasi')
@section('jejak')<li class="breadcrumb-item">Sistem</li><li class="breadcrumb-item active" aria-current="page">Pengaturan</li>@endsection
@section('isi')
<form class="panel" method="post" enctype="multipart/form-data" action="{{ route('sistem.pengaturan.simpan') }}">@csrf<fieldset class="isi row g-3" @disabled(! auth()->user()->punyaIzin('sistem.pengaturan.edit'))>
@foreach ([['nama_aplikasi', 'Nama aplikasi', true], ['instansi', 'Nama instansi', false], ['alamat', 'Alamat', false], ['kontak', 'Kontak', false]] as [$n, $l, $w])<div class="col-md-6"><label class="form-label {{ $w ? 'wajib' : '' }}" for="{{ $n }}">{{ $l }}</label><input class="form-control" id="{{ $n }}" name="{{ $n }}" value="{{ old($n, $s[$n] ?? '') }}" @required($w)></div>@endforeach
<div class="col-12"><label class="form-label" for="footer">Teks kaki halaman</label><input class="form-control" id="footer" name="footer" value="{{ old('footer', $s['footer'] ?? '') }}"></div>
<div class="col-md-6"><label class="form-label" for="logo">Logo</label><input class="form-control" type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp"></div>
<div class="col-md-6"><label class="form-label" for="favicon">Favicon (PNG)</label><input class="form-control" type="file" id="favicon" name="favicon" accept="image/png"></div>
<div class="col-md-3"><label class="form-label" for="warna">Warna utama</label><input class="form-control form-control-color w-100" type="color" id="warna" name="warna" value="{{ old('warna', $s['warna'] ?? '#0f766e') }}"></div>
<div class="col-md-3"><label class="form-label" for="bahasa">Bahasa</label><select class="form-select" id="bahasa" name="bahasa"><option value="id">Bahasa Indonesia</option></select></div>
<div class="col-md-6"><div class="form-label">Saluran pemberitahuan tambahan</div>
<div class="form-check"><input class="form-check-input" type="checkbox" id="ne" name="notif_email" value="1" @checked($s['notif_email'] ?? false)><label class="form-check-label" for="ne">Kirim melalui email</label></div>
<div class="form-check"><input class="form-check-input" type="checkbox" id="nw" name="notif_whatsapp" value="1" @checked($s['notif_whatsapp'] ?? false)><label class="form-check-label" for="nw">Kirim melalui gateway WhatsApp</label></div>
<div class="form-text">Server email dan alamat gateway diisi pada berkas .env. Tanpa itu, pemberitahuan tetap muncul di aplikasi.</div></div>
<div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" id="mw" name="mfa_wajib" value="1" @checked(($s['mfa_wajib'] ?? '0') === '1')><label class="form-check-label" for="mw">Wajibkan verifikasi dua langkah untuk administrator, Kepala Desa, Sekretaris Desa, dan auditor</label></div><div class="form-text">Setelah diaktifkan, pemegang peran itu harus mendaftarkan aplikasi autentikator sebelum dapat melanjutkan.</div></div>
<div class="col-12"><button class="btn btn-primary">Simpan pengaturan</button></div></fieldset></form>
@endsection
