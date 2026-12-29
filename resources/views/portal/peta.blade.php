@extends('portal.halaman')
@section('judul', 'Peta desa')
@section('isi')<div class="peta penuh" id="peta" data-lat="{{ $d->lat }}" data-lng="{{ $d->lng }}"></div>@include('layouts.pustaka', ['pakai' => 'peta'])
@push('skrip')<script nonce="{{ app('csp.nonce') }}">(async()=>{const e=document.getElementById('peta'),m=SV.peta(e,e.dataset.lat||null,e.dataset.lng||null);try{SV.lapisan(m,await SV.ambil('{{ route('portal.peta-data', $d->slug) }}'))}catch(x){SV.pesan('error',x.message)}})()</script>@endpush @endsection
