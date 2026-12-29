@extends('layouts.app')
@section('judul', 'Integrasi OpenSID')
@section('ket', 'Pilih satu desa pada bilah atas untuk mengatur sambungannya.')
@section('jejak')<li class="breadcrumb-item">Sistem</li><li class="breadcrumb-item active" aria-current="page">OpenSID</li>@endsection
@section('isi')
<div class="panel table-responsive"><table class="table"><thead><tr><th>Desa</th><th>Metode</th><th>Versi OpenSID</th><th>Status</th><th>Berhasil terakhir</th></tr></thead><tbody>@foreach ($daftar as $v)<tr><td>{{ $v->name }}</td><td>{{ $v->koneksi ? App\Modules\Field::optionLabel($v->koneksi->metode) : '-' }}</td><td>{{ $v->koneksi?->versi_opensid ?? '-' }}</td><td><x-lencana :nilai="$v->koneksi?->status ?? 'belum'" :teks="$v->koneksi ? App\Modules\Field::optionLabel($v->koneksi->status) : 'Belum diatur'" /></td><td>{{ App\Support\Format::waktu($v->koneksi?->terakhir_berhasil) }}</td></tr>@endforeach</tbody></table></div>
@endsection
