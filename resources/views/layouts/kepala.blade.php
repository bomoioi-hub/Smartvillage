@php($set = app('pengaturan'))
@php($w = $set['warna'] ?? '#0f766e')
@php([$mr, $mg, $mb] = [hexdec(substr($w, 1, 2)), hexdec(substr($w, 3, 2)), hexdec(substr($w, 5, 2))])
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@hasSection('judul')@yield('judul') | @endif{{ $set['nama_aplikasi'] ?? config('app.name') }}</title>
<link rel="manifest" href="{{ route('manifest') }}">
<meta name="theme-color" content="{{ $w }}">
<link rel="apple-touch-icon" href="{{ asset('aset/ikon-192.png') }}">
<link rel="icon" href="{{ ! empty($set['favicon']) ? route('media', $set['favicon']) : asset('aset/ikon.svg') }}">
<link rel="stylesheet" href="{{ asset('aset/vendor/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('aset/vendor/icons/bootstrap-icons.min.css') }}">
<link rel="stylesheet" href="{{ asset('aset/vendor/sweetalert2.min.css') }}">
@stack('gaya')
<link rel="stylesheet" href="{{ asset('aset/css/app.css') }}?v={{ filemtime(public_path('aset/css/app.css')) }}">
<style>:root{--sv:{{ $w }};--sv-rgb:{{ "$mr,$mg,$mb" }};--sv-teks:{{ ($mr * .299 + $mg * .587 + $mb * .114) > 165 ? '#10201c' : '#fff' }}}</style>
<script nonce="{{ app('csp.nonce') }}">document.documentElement.dataset.bsTheme=localStorage.getItem('tema')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light')</script>
