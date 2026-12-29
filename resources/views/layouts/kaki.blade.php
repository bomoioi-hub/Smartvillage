@if (session('sukses'))<div id="kilat" data-jenis="success" hidden>{{ session('sukses') }}</div>
@elseif (session('peringatan'))<div id="kilat" data-jenis="warning" hidden>{{ session('peringatan') }}</div>
@elseif ($errors->any())<div id="kilat" data-jenis="error" hidden>{{ $errors->first() }}</div>@endif
<script src="{{ asset('aset/vendor/jquery.min.js') }}"></script>
<script src="{{ asset('aset/vendor/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('aset/vendor/sweetalert2.min.js') }}"></script>
@stack('pustaka')
<script src="{{ asset('aset/js/app.js') }}?v={{ config('smartvillage.versi') }}"></script>
@stack('skrip')
