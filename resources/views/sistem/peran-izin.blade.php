@extends('layouts.app')
@section('judul', 'Izin '.$peran->name)
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('sistem.peran') }}">Peran</a></li><li class="breadcrumb-item active" aria-current="page">{{ $peran->name }}</li>@endsection
@php($bisa = auth()->user()->isSuperadmin() && $peran->key !== 'superadmin')
@php($semua = array_flip($mm->permissions()))
@php($aksi = ['lihat', 'tambah', 'edit', 'hapus', 'verifikasi', 'setujui', 'laporan', 'ekspor'])
@section('ket', $peran->key === 'superadmin' ? 'Superadmin memiliki seluruh izin dan tidak dapat dikurangi.' : 'Centang tindakan yang boleh dilakukan pada setiap data.')
@section('isi')
<form method="post" action="{{ route('sistem.peran.simpan', $peran->id) }}">@csrf
@foreach ($mm->all() as $k => $m)
@continue(! $mm->resources($k))
<div class="panel mb-3 table-responsive"><table class="table"><thead><tr><th style="min-width:210px">{{ $m['nama'] }}</th>@foreach ($aksi as $a)<th class="text-center">{{ ucfirst($a) }}</th>@endforeach</tr></thead><tbody>
@foreach ($mm->resources($k) as $r)@continue($r->hidden())<tr><td>{{ $r->label() }}</td>@foreach ($aksi as $a)@php($p = "{$r->id}.$a")<td class="text-center">@isset ($semua[$p])<input class="form-check-input" type="checkbox" name="izin[]" value="{{ $p }}" aria-label="{{ $r->label() }}: {{ $a }}" @checked($peran->key === 'superadmin' || isset($punya[$p])) @disabled(! $bisa)>@endisset</td>@endforeach</tr>@endforeach
</tbody></table></div>
@endforeach
<div class="panel mb-3 table-responsive"><table class="table"><thead><tr><th style="min-width:210px">Sistem</th>@foreach ($aksi as $a)<th class="text-center">{{ ucfirst($a) }}</th>@endforeach</tr></thead><tbody>
@foreach (['pengguna' => 'Pengguna', 'peran' => 'Peran', 'wilayah' => 'Wilayah dan identitas desa', 'modul' => 'Modul', 'pengaturan' => 'Pengaturan', 'opensid' => 'Integrasi OpenSID', 'backup' => 'Cadangan', 'audit' => 'Audit log'] as $s => $l)<tr><td>{{ $l }}</td>@foreach ($aksi as $a)@php($p = "sistem.$s.$a")<td class="text-center">@isset ($semua[$p])<input class="form-check-input" type="checkbox" name="izin[]" value="{{ $p }}" aria-label="{{ $l }}: {{ $a }}" @checked($peran->key === 'superadmin' || isset($punya[$p])) @disabled(! $bisa)>@endisset</td>@endforeach</tr>@endforeach
</tbody></table></div>
@if ($bisa)<button class="btn btn-primary">Simpan izin</button>@endif
</form>
@endsection
