@extends('portal.halaman')
@section('judul', 'Berita dan pengumuman')
@section('isi')<div class="row g-3">@forelse ($daftar as $b)@include('portal.kartu-berita')@empty<x-kosong ikon="newspaper">Belum ada berita terbit.</x-kosong>@endforelse</div><div class="mt-3">{{ $daftar->links() }}</div>@endsection
