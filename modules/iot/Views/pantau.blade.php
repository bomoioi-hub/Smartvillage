@extends('layouts.app')
@section('judul', 'Pemantauan sensor')
@section('jejak')<li class="breadcrumb-item">Smart IoT</li><li class="breadcrumb-item active" aria-current="page">Pemantauan</li>@endsection
@section('isi')
@if (! $pilih)<div class="panel"><x-kosong ikon="cpu">Belum ada perangkat. Daftarkan perangkat, lalu terbitkan tokennya.</x-kosong></div>@else
<div class="row g-3"><div class="col-lg-3"><div class="panel"><header><h2>Perangkat</h2></header><div class="list-group list-group-flush">@foreach ($semua as $p)<a class="list-group-item list-group-item-action bg-transparent {{ $p->id === $pilih->id ? 'fw-semibold' : '' }}" href="{{ route('iot.pantau', ['perangkat' => $p->id]) }}" @if ($p->id === $pilih->id) aria-current="true" @endif><div class="d-flex justify-content-between gap-2"><span>{{ $p->nama }}</span><x-lencana :nilai="$p->daring" :teks="$p->daring ? 'Daring' : 'Luring'" /></div><div class="small text-redup fw-normal">{{ $p->village?->name }}{{ $p->gudang ? ', '.$p->gudang->nama : '' }}</div></a>@endforeach</div></div></div>
<div class="col-lg-9"><div class="panel mb-3"><header><h2>{{ $pilih->nama }} <span class="fw-normal text-redup small">{{ $pilih->device_id }}</span></h2><div class="btn-group btn-group-sm" role="group" aria-label="Rentang waktu">@foreach (['jam' => '1 jam', 'hari' => '24 jam', 'minggu' => '7 hari', 'riwayat' => 'Rekap harian'] as $k => $l)<button class="btn btn-outline-primary {{ $k === 'hari' ? 'active' : '' }}" data-rentang="{{ $k }}">{{ $l }}</button>@endforeach</div></header><div class="isi"><span id="st" class="text-redup" aria-live="polite">Memuat data</span></div></div><div class="row g-3" id="grafik"></div></div></div>
@include('layouts.pustaka', ['pakai' => 'grafik'])
@push('skrip')<script nonce="{{ app('csp.nonce') }}">
{const A=@json($ambang),G=document.getElementById('grafik'),st=document.getElementById('st');let r='hari';
const muat=async()=>{try{const d=await SV.ambil('{{ route('iot.data', $pilih->id) }}?rentang='+r),k=Object.keys(d.seri);
st.textContent=(d.daring?'Daring':'Luring')+(d.terakhir?', data terakhir '+new Date(d.terakhir.replace(' ','T')).toLocaleString('id-ID'):', belum pernah mengirim data');
G.querySelectorAll('[data-p]').forEach(e=>{if(!k.includes(e.dataset.p))e.remove()});if(!k.length&&!G.children.length){const e=document.createElement('div');e.className='kosong';e.textContent='Tidak ada data pada rentang ini.';G.append(e)}else if(k.length)G.querySelector('.kosong')?.remove();
k.forEach(p=>{let e=G.querySelector(`[data-p="${CSS.escape(p)}"]`);const s=d.seri[p],a=A[p]||{},n=s.at(-1)[1],buruk=(a.minimum!=null&&n<a.minimum)||(a.maksimum!=null&&n>a.maksimum);
if(!e){e=document.createElement('div');e.className='col-xl-6';e.dataset.p=p;e.innerHTML='<section class="panel"><header><h2></h2><b></b></header><div class="isi"><div class="grafik"><canvas role="img"></canvas></div></div></section>';e.querySelector('h2').textContent=p.replaceAll('_',' ').replace(/^./,c=>c.toUpperCase());e.querySelector('canvas').setAttribute('aria-label','Grafik '+p);G.append(e)}
const b=e.querySelector('b');b.textContent=SV.angka(n)+' '+(a.satuan||'')+(buruk?' (di luar batas)':'');b.className=buruk?'text-danger':'';
const y=[{nama:'Nilai',nilai:s.map(x=>x[1]),warna:'--s1'}];if(a.minimum!=null)y.push({nama:'Batas bawah',nilai:s.map(()=>a.minimum),warna:'--s8',tipis:true,putus:true});if(a.maksimum!=null)y.push({nama:'Batas atas',nilai:s.map(()=>a.maksimum),warna:'--s8',tipis:true,putus:true});
SV.grafik(e.querySelector('canvas'),{judul:p,tipe:'line',bebas:true,satuan:a.satuan||'',label:s.map(x=>r==='riwayat'?x[0]:r==='minggu'?x[0].slice(5,16):x[0].slice(11,16)),seri:y})})}catch(e){st.textContent=e.message}};
document.querySelectorAll('[data-rentang]').forEach(b=>b.addEventListener('click',()=>{document.querySelectorAll('[data-rentang]').forEach(x=>x.classList.toggle('active',x===b));r=b.dataset.rentang;muat()}));
muat();setInterval(()=>{if(!document.hidden&&r!=='riwayat')muat()},15000)}
</script>@endpush
@endif
@endsection
