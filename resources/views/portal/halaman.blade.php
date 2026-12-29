@extends('portal.dasar')
@section('utama')<div class="container py-4"><h1 class="mb-1">@yield('judul')</h1>@hasSection('ket')<p class="text-redup">@yield('ket')</p>@else<div class="mb-3"></div>@endif @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif @yield('isi')</div>@endsection
