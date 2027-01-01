@extends('layouts.app')
@section('judul', 'Keamanan akun')
@section('jejak')<li class="breadcrumb-item active" aria-current="page">Keamanan akun</li>@endsection
@section('isi')
@if (session('kode_cadangan'))<div class="alert alert-warning"><h2 class="h6">Simpan kode cadangan ini sekarang</h2><p>Setiap kode hanya berlaku sekali dan tidak akan ditampilkan lagi.</p><div class="row row-cols-2 row-cols-md-4 g-2 font-monospace">@foreach (session('kode_cadangan') as $k)<div>{{ $k }}</div>@endforeach</div></div>@endif
<div class="row g-3">
<div class="col-lg-6"><section class="panel"><header><h2>Verifikasi dua langkah</h2><x-lencana :nilai="(bool) $u->mfa_aktif_pada" :teks="$u->mfa_aktif_pada ? 'Aktif' : 'Belum aktif'" /></header><div class="isi">
@if ($baru)
<p>{{ $wajib ? 'Peran Anda wajib memakai perlindungan ini.' : 'Perlindungan ini mencegah orang lain masuk walaupun mengetahui kata sandi Anda.' }} Pindai kode QR dengan aplikasi autentikator di ponsel, lalu masukkan enam angka yang muncul.</p>
<img src="{{ $baru['qr'] }}" alt="Kode QR untuk aplikasi autentikator" class="bg-white p-2 rounded border mb-2" width="200" height="200">
<p class="small">Tidak dapat memindai? Ketik kunci ini: <code class="text-break">{{ $baru['rahasia'] }}</code></p>
<form method="post" action="{{ route('keamanan.mfa') }}" class="vstack gap-3">@csrf
<div><label class="form-label wajib" for="kode">Enam angka dari aplikasi</label><input class="form-control" id="kode" name="kode" inputmode="numeric" pattern="\d{6}" maxlength="6" required autocomplete="one-time-code"></div>
<div><label class="form-label wajib" for="s1">Kata sandi sekarang</label><input class="form-control" type="password" id="s1" name="current_password" required autocomplete="current-password"></div>
<div><button class="btn btn-primary">Aktifkan</button></div></form>
@else
<p>Aktif sejak {{ App\Support\Format::waktu($u->mfa_aktif_pada) }}. Kode cadangan tersisa {{ count($u->mfa_cadangan ?? []) }}.</p>
@unless ($wajib)<form method="post" action="{{ route('keamanan.mfa.mati') }}" class="vstack gap-3" data-konfirmasi="Akun Anda hanya akan dilindungi kata sandi.">@csrf @method('delete')
<div><label class="form-label wajib" for="k2">Kode verifikasi atau kode cadangan</label><input class="form-control" id="k2" name="kode" required maxlength="20" autocomplete="one-time-code"></div>
<div><label class="form-label wajib" for="s2">Kata sandi sekarang</label><input class="form-control" type="password" id="s2" name="current_password" required autocomplete="current-password"></div>
<div><button class="btn btn-outline-danger">Matikan</button></div></form>@endunless
@endif</div></section></div>
<div class="col-lg-6"><section class="panel mb-3"><header><h2>Perangkat yang sedang masuk</h2></header><div class="isi">
@if ($sesi === null)<p class="text-redup">Daftar perangkat hanya tersedia bila sesi disimpan di basis data.</p>@else<ul class="list-unstyled vstack gap-2">@foreach ($sesi as $x)<li><div class="text-break">{{ Str::limit($x->user_agent ?: 'Peramban tidak dikenal', 110) }}</div><div class="small text-redup">{{ $x->ip_address }}, {{ App\Support\Format::waktu(Carbon\Carbon::createFromTimestamp($x->last_activity, config('app.timezone'))) }}{{ $x->id === $kini ? ', perangkat ini' : '' }}</div></li>@endforeach</ul>@endif
<form method="post" action="{{ route('keamanan.keluarkan') }}" class="d-flex gap-2 align-items-end">@csrf<div class="flex-grow-1"><label class="form-label" for="s3">Kata sandi sekarang</label><input class="form-control" type="password" id="s3" name="current_password" required autocomplete="current-password"></div><button class="btn btn-outline-danger">Keluarkan perangkat lain</button></form></div></section>
<section class="panel"><header><h2>Token API</h2></header><div class="isi">@forelse ($token as $x)<div class="d-flex justify-content-between align-items-center mb-2"><div>{{ $x->name }}<div class="small text-redup">Dipakai {{ $x->last_used_at ? App\Support\Format::waktu($x->last_used_at) : 'belum pernah' }}, berlaku sampai {{ App\Support\Format::waktu($x->expires_at) }}</div></div><form method="post" action="{{ route('keamanan.token', $x->id) }}" data-konfirmasi="Aplikasi yang memakai token ini langsung kehilangan akses.">@csrf @method('delete')<button class="btn btn-sm btn-outline-danger">Cabut</button></form></div>@empty<p class="mb-0 text-redup">Belum ada token. Token dibuat oleh aplikasi lain saat masuk lewat API.</p>@endforelse</div></section></div>
<div class="col-12"><section class="panel table-responsive"><header><h2>Riwayat masuk</h2></header><table class="table"><thead><tr><th>Waktu</th><th>Kejadian</th><th>Alamat IP</th><th>Peramban</th></tr></thead><tbody>@forelse ($riwayat as $x)<tr><td class="text-nowrap">{{ App\Support\Format::waktu($x->created_at) }}</td><td>{{ ['masuk' => 'Berhasil masuk', 'masuk_api' => 'Masuk lewat API', 'gagal_masuk' => 'Kata sandi salah', 'gagal_mfa' => 'Kode verifikasi salah'][$x->aksi] }}</td><td>{{ $x->ip }}</td><td class="small">{{ Str::limit($x->agen, 90) }}</td></tr>@empty<tr><td colspan="4">Belum ada catatan.</td></tr>@endforelse</tbody></table></section></div>
</div>
@endsection
