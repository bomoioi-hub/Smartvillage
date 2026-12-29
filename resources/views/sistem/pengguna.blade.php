@extends('layouts.app')
@section('judul', 'Pengguna')
@section('jejak')<li class="breadcrumb-item">Sistem</li><li class="breadcrumb-item active" aria-current="page">Pengguna</li>@endsection
@section('tombol')@if (auth()->user()->punyaIzin('sistem.pengguna.tambah'))<a class="btn btn-primary" href="{{ route('sistem.pengguna.form') }}"><i class="bi bi-plus-lg me-1"></i>Tambah</a>@endif @endsection
@section('isi')
<div class="panel"><header><form class="row g-2 w-100"><div class="col-sm-5"><input class="form-control form-control-sm" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau nama pengguna" aria-label="Cari"></div><div class="col-sm-4"><select class="form-select form-select-sm" name="role_id" data-kirim aria-label="Peran"><option value="">Semua peran</option>@foreach ($peran as $x)<option value="{{ $x->id }}" @selected(request('role_id') == $x->id)>{{ $x->name }}</option>@endforeach</select></div><div class="col-auto"><button class="btn btn-sm btn-outline-primary">Cari</button></div></form></header>
<div class="table-responsive"><table class="table table-hover"><thead><tr><th>Nama</th><th>Nama pengguna</th><th>Peran</th><th>Cakupan</th><th>Status</th><th>Masuk terakhir</th><th></th></tr></thead><tbody>
@forelse ($daftar as $p)<tr><td class="fw-semibold">{{ $p->name }}</td><td>{{ $p->username }}</td><td>{{ $p->role->name }}</td><td>{{ $p->cakupan() }}</td><td><x-lencana :nilai="$p->active" :teks="$p->active ? 'Aktif' : 'Nonaktif'" /></td><td class="text-nowrap">{{ App\Support\Format::waktu($p->last_login_at) }}</td>
<td class="text-nowrap text-end">@if (auth()->user()->punyaIzin('sistem.pengguna.edit'))<a class="btn btn-sm btn-outline-primary" href="{{ route('sistem.pengguna.form', $p->id) }}">Ubah</a>@endif @if ($p->id !== auth()->id() && auth()->user()->punyaIzin('sistem.pengguna.hapus'))<form class="d-inline" method="post" action="{{ route('sistem.pengguna.hapus', $p->id) }}" data-konfirmasi="Akun {{ $p->username }} akan dihapus." data-ya="Hapus">@csrf @method('delete')<button class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $p->username }}"><i class="bi bi-trash"></i></button></form>@endif</td></tr>
@empty<tr><td colspan="7"><x-kosong>Tidak ada pengguna yang cocok.</x-kosong></td></tr>@endforelse
</tbody></table></div><div class="isi">{{ $daftar->links() }}</div></div>
@endsection
