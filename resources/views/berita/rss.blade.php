{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom"><channel><title>Portal Berita Desa</title><link>{{ route('berita') }}</link><atom:link href="{{ route('berita.rss') }}" rel="self" type="application/rss+xml"/><description>Berita dan pengumuman yang diterbitkan pemerintah desa.</description><language>id</language>
@foreach ($daftar as $b)
<item><title>{{ $b->judul }}</title><link>{{ $u = route('portal.baca', [$b->village->slug, $b->id]) }}</link><guid>{{ $u }}</guid><pubDate>{{ $b->terbit_pada->toRssString() }}</pubDate><category>{{ App\Modules\Field::optionLabel($b->kategori) }}</category><description>{{ 'Desa '.$b->village->name.'. '.$b->cuplikan(280) }}</description></item>
@endforeach
</channel></rss>
