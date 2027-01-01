@extends('layouts.app')
@section('judul', 'Dokumentasi API')
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('sistem.api') }}">API</a></li><li class="breadcrumb-item active" aria-current="page">Dokumentasi</li>@endsection
@push('gaya')<link rel="stylesheet" href="{{ asset('aset/vendor/swagger/swagger-ui.css') }}">@endpush
@push('pustaka')<script src="{{ asset('aset/vendor/swagger/swagger-ui-bundle.js') }}"></script>@endpush
@section('isi')<div class="panel" style="background:#fff" id="swagger"></div>@endsection
@push('skrip')<script nonce="{{ app('csp.nonce') }}">SwaggerUIBundle({ url: '{{ url('api/v1/openapi.json') }}', dom_id: '#swagger', docExpansion: 'none', validatorUrl: null, defaultModelsExpandDepth: -1, filter: true, persistAuthorization: false });</script>@endpush
