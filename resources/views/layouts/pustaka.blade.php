{{-- Memuat pustaka hanya pada halaman yang memakainya. --}}
@foreach ((array) $pakai as $p)
@if ($p === 'grafik')@pushOnce('pustaka')<script src="{{ asset('aset/vendor/chart.umd.min.js') }}"></script>@endPushOnce
@elseif ($p === 'tabel')@pushOnce('gaya')<link rel="stylesheet" href="{{ asset('aset/vendor/dataTables.bootstrap5.min.css') }}">@endPushOnce @pushOnce('pustaka')<script src="{{ asset('aset/vendor/dataTables.min.js') }}"></script><script src="{{ asset('aset/vendor/dataTables.bootstrap5.min.js') }}"></script>@endPushOnce
@elseif ($p === 'peta')@pushOnce('gaya')<link rel="stylesheet" href="{{ asset('aset/vendor/leaflet/leaflet.css') }}">@endPushOnce @pushOnce('pustaka')<script src="{{ asset('aset/vendor/leaflet/leaflet.js') }}"></script><script src="{{ asset('aset/vendor/leaflet/leaflet-heat-global.js') }}"></script>@endPushOnce
@elseif ($p === 'gambar')@pushOnce('gaya')<link rel="stylesheet" href="{{ asset('aset/vendor/leaflet/leaflet-geoman.css') }}">@endPushOnce @pushOnce('pustaka')<script src="{{ asset('aset/vendor/leaflet/leaflet-geoman.min.js') }}"></script>@endPushOnce
@endif
@endforeach
