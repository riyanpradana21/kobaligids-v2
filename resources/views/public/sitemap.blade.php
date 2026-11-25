{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc><priority>1.0</priority></url>
    <url><loc>{{ route('destinations.index') }}</loc><priority>0.9</priority></url>
    <url><loc>{{ route('culture.index') }}</loc><priority>0.9</priority></url>
    <url><loc>{{ route('journal.index') }}</loc><priority>0.8</priority></url>
    <url><loc>{{ route('about') }}</loc><priority>0.7</priority></url>
    <url><loc>{{ route('contact') }}</loc><priority>0.7</priority></url>
    @foreach($destinations as $d)
        <url>
            <loc>{{ route('destinations.show', $d->slug) }}</loc>
            <lastmod>{{ $d->updated_at->toAtomString() }}</lastmod>
            <priority>0.8</priority>
        </url>
    @endforeach
    @foreach($culture as $c)
        <url>
            <loc>{{ route('culture.show', $c->slug) }}</loc>
            <lastmod>{{ $c->updated_at->toAtomString() }}</lastmod>
            <priority>0.8</priority>
        </url>
    @endforeach
    @foreach($articles as $a)
        <url>
            <loc>{{ route('journal.show', $a->slug) }}</loc>
            <lastmod>{{ $a->updated_at->toAtomString() }}</lastmod>
            <priority>0.7</priority>
        </url>
    @endforeach
    @foreach($pages as $p)
        <url>
            <loc>{{ route('pages.show', $p->slug) }}</loc>
            <lastmod>{{ $p->updated_at->toAtomString() }}</lastmod>
            <priority>0.5</priority>
        </url>
    @endforeach
</urlset>
