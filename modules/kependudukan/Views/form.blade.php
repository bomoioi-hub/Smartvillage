@extends('layouts.app')
@php($langkah = [
    'Identitas' => ['nik', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'status_perkawinan', 'kewarganegaraan', 'golongan_darah', 'foto'],
    'Keluarga' => ['keluarga_id', 'hubungan_keluarga', 'nama_ayah', 'nama_ibu', 'nama_pasangan'],
    'Alamat' => ['dusun', 'lingkungan', 'rw', 'rt', 'alamat', 'kode_pos', 'status_domisili'],
    'Pendidikan dan pekerjaan' => ['pendidikan_terakhir', 'pendidikan_sedang', 'pekerjaan', 'status_pekerjaan', 'bidang_pekerjaan', 'status_usaha', 'jenis_usaha', 'keterampilan', 'jaminan_kesehatan'],
    'Status' => ['status_penduduk', 'tanggal_perubahan', 'dasar_perubahan'],
    'Kontak' => ['telepon', 'whatsapp', 'email'],
    'Dokumen' => [],
])
@php($kol = $r->formFields())
@section('judul', ($m->exists ? 'Ubah' : 'Tambah').' data penduduk')
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('resource.index', ['kependudukan', 'penduduk']) }}">Penduduk</a></li><li class="breadcrumb-item active" aria-current="page">{{ $m->exists ? 'Ubah' : 'Tambah' }}</li>@endsection
@section('isi')
<form class="panel" method="post" enctype="multipart/form-data" data-langkah novalidate action="{{ $m->exists ? route('resource.update', [$r->module, $r->key, $m->id]) : route('resource.store', [$r->module, $r->key]) }}">
    @csrf @if ($m->exists) @method('put') @endif
    <div class="langkah" role="tablist" aria-label="Bagian formulir">@foreach (array_keys($langkah) as $i => $l)<button type="button" role="tab" id="tab-{{ $i }}" aria-controls="bagian-{{ $i }}" aria-selected="{{ $i ? 'false' : 'true' }}" @class(['salah' => $errors->hasAny($langkah[$l])])><b>{{ chr(65 + $i) }}</b><span>{{ $l }}</span></button>@endforeach</div>
    @foreach (array_values($langkah) as $i => $isi)
    <section class="isi" id="bagian-{{ $i }}" role="tabpanel" aria-labelledby="tab-{{ $i }}">
        @if ($i === 0)<p class="small text-redup">Data ini dilindungi Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi. Setiap pembukaan dan perubahan tercatat. Pemeriksaan NIK di sini hanya memeriksa bentuk dan kewajarannya, bukan pencocokan dengan Dukcapil.</p>@endif
        <div class="row g-3">
        @foreach ($isi as $n)@isset($kol[$n])<div class="{{ $kol[$n]->is('text') ? 'col-12' : 'col-md-6 col-xl-4' }}"><x-isian :f="$kol[$n]" :nilai="$m->$n" :opsi="$opsi[$n] ?? []" /></div>@endisset @endforeach
        @if (! $isi)<div class="col-12">@if ($m->exists)<p>Dokumen disimpan terpisah agar masing-masing memiliki hasil pemeriksaan dan batas penyimpanan sendiri.</p><a class="btn btn-outline-primary" href="{{ route('resource.create', ['kependudukan', 'dokumen_penduduk']) }}">Tambah dokumen penduduk</a>@else<p class="mb-0">Simpan data penduduk ini lebih dahulu. Setelah itu KTP, KK, akta, atau dokumen pendukung dapat ditambahkan dari menu Dokumen Penduduk, lengkap dengan hasil pemeriksaan dan batas penyimpanannya.</p>@endif</div>@endif
        </div>
    </section>
    @endforeach
    <div class="isi border-top d-flex gap-2 flex-wrap"><button type="button" class="btn btn-outline-secondary" data-mundur>Sebelumnya</button><button type="button" class="btn btn-outline-primary" data-maju>Berikutnya</button><button type="submit" class="btn btn-primary ms-auto">Simpan data penduduk</button></div>
</form>
@endsection
