@extends('portal.halaman')
@section('judul', 'Statistik desa')
@section('ket', $per ? 'Data kependudukan per '.App\Support\Format::tanggal($per).', disalin dari OpenSID dalam bentuk jumlah.' : 'Data kependudukan belum tersedia.')
@section('isi')
@if ($angka)<div class="jalur mb-4">@foreach ($angka as $l => $v)<div><span>{{ $l }}</span><b>{{ $v }}</b></div>@endforeach</div>@endif
<div class="row g-3">@foreach ($kelompok as $k => $g)@php($ada = array_values(array_filter($g, fn ($x) => $x['n'] !== null)))<div class="col-lg-6"><section class="panel h-100"><header><h2 class="mb-0">{{ ['umur' => 'Kelompok umur', 'jenis_kelamin' => 'Jenis kelamin'][$k] ?? App\Modules\Field::optionLabel($k) }}</h2></header><div class="isi"><x-grafik :d="['judul' => $k, 'tipe' => 'bar', 'satuan' => 'jiwa', 'label' => array_column($ada, 'label'), 'nilai' => array_column($ada, 'n')]" />@if (count($ada) < count($g))<p class="small text-redup mb-0 mt-2">Kelompok dengan anggota kurang dari 5 orang tidak ditampilkan untuk melindungi privasi.</p>@endif</div></section></div>@endforeach</div>
@endsection
