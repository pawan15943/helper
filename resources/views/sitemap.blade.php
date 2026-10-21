{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($urls as [$path, $prio])
<url><loc>{{ $base.$path }}</loc><xhtml:link rel="alternate" hreflang="en" href="{{ $base.$path }}"/><xhtml:link rel="alternate" hreflang="hi" href="{{ $base.$path }}?lang=hi"/><changefreq>monthly</changefreq><priority>{{ number_format($prio, 1) }}</priority></url>
@endforeach
</urlset>
