@extends('portal.halaman')
@section('judul', 'Tanya asisten desa')
@section('ket', 'Jawaban diambil dari dokumen, berita, dan statistik yang sudah diterbitkan desa.')
@section('isi')
<div class="panel" style="max-width:820px"><div class="obrolan" id="obrolan" aria-live="polite"><div class="dia">Silakan bertanya tentang layanan, agenda, atau informasi Desa {{ $d->name }}. Jangan menuliskan NIK atau data pribadi.</div></div><div class="isi border-top"><div class="d-flex flex-wrap gap-2 mb-3">@foreach (['Apa syarat surat keterangan usaha?', 'Apa agenda desa bulan ini?', 'Berapa jumlah penduduk desa?'] as $c)<button type="button" class="btn btn-sm btn-outline-primary" data-contoh>{{ $c }}</button>@endforeach</div><form id="tanya" action="{{ route('portal.tanya', $d->slug) }}" class="d-flex gap-2"><input class="form-control" name="tanya" maxlength="500" placeholder="Tulis pertanyaan" aria-label="Pertanyaan" autocomplete="off" required><button class="btn btn-primary">Kirim</button></form></div></div>
@endsection
