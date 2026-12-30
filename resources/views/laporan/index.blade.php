@extends('layouts.app')
@section('judul', 'Laporan')
@section('ket', 'Setiap laporan dapat disaring menurut periode, dicetak, dan diekspor.')
@section('jejak')<li class="breadcrumb-item active" aria-current="page">Laporan</li>@endsection
@section('isi')
<x-laporan-khusus />
<div class="row g-3">
@if (auth()->user()->punyaIzin('bumdes.jurnal.laporan') || auth()->user()->punyaIzin('pos.penjualan.laporan'))<div class="col-md-6 col-xl-4"><div class="panel h-100"><header><h2>Laporan khusus</h2></header><div class="list-group list-group-flush">@if (auth()->user()->punyaIzin('bumdes.jurnal.laporan'))<a class="list-group-item list-group-item-action bg-transparent" href="{{ route('bumdes.keuangan') }}">Laporan keuangan BUMDes</a>@endif @if (auth()->user()->punyaIzin('pos.penjualan.laporan'))<a class="list-group-item list-group-item-action bg-transparent" href="{{ route('pos.laporan') }}">Penjualan dan laba POS</a>@endif</div></div></div>@endif
@forelse ($daftar as $k => $rs)<div class="col-md-6 col-xl-4"><div class="panel h-100"><header><h2>{{ $mm->get($k)['nama'] }}</h2></header><div class="list-group list-group-flush">@foreach ($rs as $r)<a class="list-group-item list-group-item-action bg-transparent" href="{{ route('laporan.show', [$k, $r->key]) }}">{{ $r->label() }}</a>@endforeach</div></div></div>
@empty<div class="col-12"><div class="panel"><x-kosong>Peran Anda belum memiliki izin laporan.</x-kosong></div></div>@endforelse
</div>
@endsection
