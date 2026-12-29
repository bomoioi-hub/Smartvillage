@extends('layouts.app')
@section('judul', 'Pemberitahuan')
@section('jejak')<li class="breadcrumb-item active" aria-current="page">Pemberitahuan</li>@endsection
@section('tombol')<form method="post" action="{{ route('sistem.notifikasi.baca') }}">@csrf<button class="btn btn-outline-primary">Tandai semua dibaca</button></form>@endsection
@section('isi')
<div class="panel">@forelse ($daftar as $n)<form method="post" action="{{ route('sistem.notifikasi.baca', $n->id) }}" class="d-flex gap-3 align-items-start p-3 border-bottom">@csrf
<x-lencana :nilai="['bahaya' => 'gagal', 'peringatan' => 'belum'][$n->tingkat] ?? 'berjalan'" :teks="['bahaya' => 'Penting', 'peringatan' => 'Perhatian'][$n->tingkat] ?? 'Info'" />
<div class="flex-grow-1"><div class="{{ $n->dibaca_pada ? '' : 'fw-semibold' }}">{{ $n->judul }}</div><div class="small">{{ $n->isi }}</div><div class="small text-redup">{{ App\Support\Format::waktu($n->created_at) }}</div></div><button class="btn btn-sm btn-outline-primary">{{ $n->url ? 'Buka' : 'Tandai dibaca' }}</button></form>
@empty<x-kosong ikon="bell">Belum ada pemberitahuan.</x-kosong>@endforelse<div class="isi">{{ $daftar->links() }}</div></div>
@endsection
