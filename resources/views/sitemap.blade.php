{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($urls as $u)
@php [$path, $prio, [$en, $hi]] = $u; $at = $u[3] ?? null; @endphp
<url><loc>{{ $base.$path }}</loc><xhtml:link rel="alternate" hreflang="en-IN" href="{{ $base.$en }}"/><xhtml:link rel="alternate" hreflang="hi-IN" href="{{ $base.$hi }}"/><xhtml:link rel="alternate" hreflang="x-default" href="{{ $base.$en }}"/>@if ($at)<lastmod>{{ \Illuminate\Support\Carbon::parse($at)->toDateString() }}</lastmod>@endif<priority>{{ number_format($prio, 1) }}</priority></url>
@endforeach
</urlset>
