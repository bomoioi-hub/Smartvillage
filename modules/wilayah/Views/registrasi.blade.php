@extends('layouts.app')
@section('judul', 'Registrasi desa')
@section('ket', 'Setiap desa didaftarkan berdasarkan kode Kemendagri pada master wilayah.')
@section('jejak')<li class="breadcrumb-item active" aria-current="page">Registrasi desa</li>@endsection
@section('tombol')@if (auth()->user()->punyaIzin('sistem.registrasi.tambah'))<a class="btn btn-primary" href="{{ route('registrasi.baru') }}"><i class="bi bi-plus-lg me-1"></i>Daftarkan desa</a>@endif @endsection
@section('isi')
<div class="jalur mb-3">@foreach (App\Models\VillageRegistration::STATUS as $k => $l)<a href="{{ route('registrasi.index', ['status' => $k]) }}"><span>{{ $l }}</span><b>{{ $jumlah[$k] ?? 0 }}</b></a>@endforeach</div>
<div class="panel table-responsive"><table class="table"><thead><tr><th>Nomor</th><th>Kode Kemendagri</th><th>Desa atau kelurahan</th><th>Kecamatan</th><th>Kabupaten atau kota</th><th>Diajukan oleh</th><th>Status</th></tr></thead><tbody>
@forelse ($daftar as $m)<tr><td><a class="fw-semibold" href="{{ route('registrasi.rinci', $m->id) }}">{{ $m->nomor }}</a></td><td class="font-monospace">{{ $m->region->code }}</td><td>{{ $m->region->sebutan() }}</td><td>{{ $m->region->parent?->name }}</td><td>{{ $m->region->parent?->parent?->sebutan() }}</td><td>{{ $m->user?->name }}</td><td><x-lencana :nilai="['disetujui' => 'terverifikasi', 'menunggu_verifikasi' => 'diproses', 'draft' => '', 'nonaktif' => ''][$m->status] ?? $m->status" :teks="App\Models\VillageRegistration::STATUS[$m->status]" /></td></tr>
@empty<tr><td colspan="7"><x-kosong ikon="clipboard">Belum ada pengajuan registrasi.</x-kosong></td></tr>@endforelse</tbody></table><div class="isi">{{ $daftar->links() }}</div></div>
@endsection
