@extends('portal.halaman')
@section('judul', 'Perpustakaan desa')
@section('isi')
<form class="d-flex gap-2 mb-3"><input class="form-control" type="search" name="cari" value="{{ $cari }}" maxlength="80" placeholder="Judul atau pengarang" aria-label="Cari buku"><button class="btn btn-primary">Cari</button></form>
<div class="panel table-responsive"><table class="table mb-0"><thead><tr><th>Judul</th><th>Pengarang</th><th>Kategori</th><th>Rak</th><th class="angka">Tersedia</th></tr></thead><tbody>@forelse ($buku as $b)<tr><td>{{ $b->judul }}</td><td>{{ $b->pengarang ?: '-' }}</td><td>{{ App\Modules\Field::optionLabel($b->kategori) }}</td><td>{{ $b->rak ?: '-' }}</td><td class="angka">{{ max(0, $b->jumlah - ($keluar[$b->id] ?? 0)) }} dari {{ $b->jumlah }}</td></tr>@empty<tr><td colspan="5"><x-kosong ikon="book">Buku tidak ditemukan.</x-kosong></td></tr>@endforelse</tbody></table></div><div class="mt-3">{{ $buku->links() }}</div>
@endsection
