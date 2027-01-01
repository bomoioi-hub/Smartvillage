@extends('layouts.app')
@section('judul', 'Cadangan')
@section('ket', 'Berkas cadangan terenkripsi dan berisi kedua basis data beserta unggahan.')
@section('jejak')<li class="breadcrumb-item">Sistem</li><li class="breadcrumb-item active" aria-current="page">Cadangan</li>@endsection
@php($u = auth()->user())
@section('tombol')@if ($u->punyaIzin('sistem.backup.tambah'))<form method="post" action="{{ route('sistem.backup.buat') }}">@csrf<button class="btn btn-primary"><i class="bi bi-archive me-1"></i>Buat cadangan</button></form>@endif @endsection
@section('isi')
<div class="panel table-responsive"><table class="table"><thead><tr><th>Waktu</th><th>Berkas</th><th>Pemicu</th><th class="angka">Ukuran</th><th>Status</th><th></th></tr></thead><tbody>
@forelse ($daftar as $b)<tr><td class="text-nowrap">{{ App\Support\Format::waktu($b->created_at) }}</td><td class="text-break">{{ $b->berkas }}<div class="small text-redup">{{ $b->pesan }}</div></td><td>{{ App\Modules\Field::optionLabel($b->pemicu) }}{{ $b->user ? ', '.$b->user->name : '' }}</td><td class="angka">@angka($b->ukuran / 1048576) MB</td><td><x-lencana :nilai="$b->status" /></td><td class="text-end text-nowrap">
@if ($b->status === 'berhasil')<form class="d-inline" method="post" action="{{ route('sistem.backup.verifikasi', $b->id) }}">@csrf<button class="btn btn-sm btn-outline-primary">Periksa</button></form>
@if ($u->punyaIzin('sistem.backup.setujui'))<form class="d-inline" method="post" action="{{ route('sistem.backup.uji', $b->id) }}">@csrf<button class="btn btn-sm btn-outline-primary">Uji pulih</button></form> <a class="btn btn-sm btn-outline-primary" href="{{ route('sistem.backup.unduh', $b->id) }}">Unduh</a> <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#pulih{{ $b->id }}">Pulihkan</button>
<div class="modal fade text-start text-wrap" id="pulih{{ $b->id }}" tabindex="-1" aria-label="Pulihkan cadangan"><div class="modal-dialog"><form class="modal-content" method="post" action="{{ route('sistem.backup.pulihkan', $b->id) }}">@csrf<div class="modal-header"><h2>Pulihkan cadangan {{ App\Support\Format::waktu($b->created_at) }}</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body vstack gap-3"><p class="m-0">Seluruh data saat ini diganti dengan isi cadangan. Keadaan sekarang dicadangkan otomatis lebih dahulu.</p>
<div class="form-check"><input class="form-check-input" type="checkbox" id="bk{{ $b->id }}" name="berkas" value="1" checked><label class="form-check-label" for="bk{{ $b->id }}">Pulihkan juga berkas unggahan</label></div>
<div><label class="form-label" for="kf{{ $b->id }}">Ketik PULIHKAN</label><input class="form-control" id="kf{{ $b->id }}" name="konfirmasi" required autocomplete="off"></div><div><label class="form-label" for="ks{{ $b->id }}">Kata sandi Anda</label><input class="form-control" type="password" id="ks{{ $b->id }}" name="password" required autocomplete="current-password"></div></div><div class="modal-footer"><button class="btn btn-danger">Pulihkan data</button></div></form></div></div>@endif @endif
</td></tr>@empty<tr><td colspan="6"><x-kosong ikon="archive">Belum ada cadangan. Buat satu sebelum memakai aplikasi untuk data sungguhan.</x-kosong></td></tr>@endforelse
</tbody></table><div class="isi">{{ $daftar->links() }}</div></div>
@endsection
