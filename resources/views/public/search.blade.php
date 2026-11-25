@extends('public.layouts.app')

@section('meta_title', 'Search Bali — Kobaligids')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <h1 class="font-serif-editorial text-4xl font-semibold text-stone-900 mb-6">Search Kobaligids</h1>
    <form action="{{ route('search') }}" method="GET" class="flex gap-3 mb-12">
        <input type="text" name="q" value="{{ $query }}" placeholder="Search destinations, culture, or stories..."
               class="flex-1 rounded-full border border-stone-300 px-5 py-3 text-sm">
        <button type="submit" class="px-6 py-3 rounded-full bg-stone-900 text-white text-sm font-semibold">Search</button>
    </form>

    @if($query !== '')
        <div class="space-y-12">
            @if($destinations->count())
                <div>
                    <h2 class="font-serif-editorial text-2xl font-semibold mb-4">Destinations ({{ $destinations->count() }})</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($destinations as $d)
                            <a href="{{ route('destinations.show', $d->slug) }}" class="bg-white rounded-xl border border-stone-200 p-4 hover:border-amber-600">
                                <div class="font-semibold text-stone-900">{{ $d->localized_name }}</div>
                                <div class="text-xs text-stone-500 mt-1">{{ $d->region }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($culture->count())
                <div>
                    <h2 class="font-serif-editorial text-2xl font-semibold mb-4">Culture & Arts ({{ $culture->count() }})</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($culture as $c)
                            <a href="{{ route('culture.show', $c->slug) }}" class="bg-white rounded-xl border border-stone-200 p-4 hover:border-amber-600">
                                <div class="font-semibold text-stone-900">{{ $c->localized_title }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($articles->count())
                <div>
                    <h2 class="font-serif-editorial text-2xl font-semibold mb-4">Journal Stories ({{ $articles->count() }})</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($articles as $a)
                            <a href="{{ route('journal.show', $a->slug) }}" class="bg-white rounded-xl border border-stone-200 p-4 hover:border-amber-600">
                                <div class="font-semibold text-stone-900">{{ $a->localized_title }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!$destinations->count() && !$culture->count() && !$articles->count())
                <p class="text-stone-500">No results found for "{{ $query }}".</p>
            @endif
        </div>
    @endif
</section>
@endsection
