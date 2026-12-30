@extends('layouts.app')
@section('judul', 'About Smart Village AI – Universitas Sumatera Utara')
@section('jejak')<li class="breadcrumb-item active" aria-current="page">Tentang aplikasi</li>@endsection
@section('tombol')@if (auth()->user()->isSuperadmin())<a class="btn btn-outline-primary" href="{{ route('sistem.inisiator') }}">Kelola profil inisiator</a>@endif @endsection
@section('isi')@include('tentang.isi')@endsection
