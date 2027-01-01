@extends('layouts.app')
@section('judul', $j->nama)
@section('ket', $pilih ? 'Lengkapi isian surat.' : 'Cari pemohon pada data penduduk.')
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('administrasi.surat') }}">Pelayanan surat</a></li><li class="breadcrumb-item active" aria-current="page">Surat baru</li>@endsection
@section('isi')
<div class="row g-3"><div class="col-xl-8">
@if (! $pilih)
<section class="panel"><header><form class="d-flex gap-2 w-100"><input class="form-control" name="cari" value="{{ $cari }}" placeholder="Nama atau NIK 16 angka" aria-label="Cari penduduk" minlength="3" autocomplete="off" required><button class="btn btn-primary">Cari</button></form></header><div class="table-responsive"><table class="table"><thead><tr><th>Nama</th><th>NIK</th><th>Lahir</th><th>Dusun</th><th></th></tr></thead><tbody>
@forelse ($hasil as $p)<tr><td>{{ $p->nama }}</td><td>{{ $p->nik ? App\Modules\Field::mask($p->nik) : '-' }}</td><td>{{ App\Support\Format::tanggal($p->tanggal_lahir) }}</td><td>{{ $p->dusun ?: '-' }}</td><td class="text-end"><a class="btn btn-sm btn-primary" href="{{ route('administrasi.surat.baru', [$j->id, 'penduduk' => $p->id]) }}">Pilih</a></td></tr>
@empty<tr><td colspan="5"><x-kosong ikon="search">{{ $cari === '' ? 'Masukkan nama atau NIK pemohon.' : 'Penduduk tidak ditemukan. Catat dahulu pada Data Penduduk.' }}</x-kosong></td></tr>@endforelse</tbody></table></div></section>
@else
<form class="panel" method="post" action="{{ route('administrasi.surat.simpan', $j->id) }}">@csrf<input type="hidden" name="penduduk_id" value="{{ $pilih->id }}"><header><h2>{{ $pilih->nama }}</h2><a class="small" href="{{ route('administrasi.surat.baru', $j->id) }}">Ganti pemohon</a></header><div class="isi row g-3">
@include('administrasi::isian')
<div class="col-md-6"><label class="form-label" for="kt">Kontak pemohon</label><input class="form-control" id="kt" name="kontak" value="{{ old('kontak', $pilih->whatsapp ?: $pilih->telepon) }}" maxlength="120"></div>
<div class="col-12"><button class="btn btn-primary">Simpan permohonan</button></div></div></form>
@endif
</div><div class="col-xl-4"><section class="panel"><header><h2>Persyaratan</h2></header><div class="isi" style="white-space:pre-line">{{ $j->syarat ?: 'Belum diatur.' }}</div></section>@if ($j->dasar_hukum)<section class="panel mt-3"><header><h2>Dasar hukum</h2></header><div class="isi" style="white-space:pre-line">{{ $j->dasar_hukum }}</div></section>@endif</div></div>
@endsection
