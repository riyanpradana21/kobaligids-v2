@extends('public.layouts.app')

@section('meta_title', 'Bali Destinations — Kobaligids')
@section('meta_description', 'Explore curated Bali destinations across Ubud, Karangasem, Tabanan, North Bali, and coastal sanctuaries.')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="max-w-2xl mb-10">
        <span class="text-xs uppercase tracking-[0.2em] text-amber-700 font-semibold">Explore the Island</span>
        <h1 class="font-serif-editorial text-5xl font-semibold text-stone-900 mt-2">Bali Destinations</h1>
        <p class="text-stone-600 mt-3">From misty highland temples to terraced rice valleys and quiet coastal villages.</p>
    </div>

    <form method="GET" action="{{ route('destinations.index') }}" class="bg-white rounded-2xl border border-stone-200 p-4 mb-10 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search destination..."
               class="rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
        <select name="region" class="rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            <option value="">All Regions</option>
            @foreach($regions as $r)
                <option value="{{ $r }}" @selected(request('region') === $r)>{{ $r }}</option>
            @endforeach
        </select>
        <select name="category" class="rounded-xl border border-stone-300 px-3.5 py-2 text-sm">
            <option value="">All Categories</option>
            @foreach($categories as $c)
                <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-stone-900 hover:bg-amber-700 text-white text-sm font-medium py-2 transition-colors">
            Filter Results
        </button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($destinations as $dest)
            <a href="{{ route('destinations.show', $dest->slug) }}" class="group block">
                <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-stone-200 mb-4">
                    @if($dest->featured_image)
                        <img src="{{ $dest->featured_image }}" alt="{{ $dest->localized_name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @endif
                </div>
                <div class="text-xs uppercase tracking-wider text-amber-700 font-semibold">
                    {{ $dest->region ?? 'Bali' }} @if($dest->category) &middot; {{ $dest->category->name }} @endif
                </div>
                <h2 class="font-serif-editorial text-2xl font-semibold text-stone-900 mt-1 group-hover:text-amber-700">
                    {{ $dest->localized_name }}
                </h2>
                <p class="text-sm text-stone-600 mt-1.5 line-clamp-2">{{ $dest->localized_short_description }}</p>
            </a>
        @empty
            <div class="col-span-full py-16 text-center text-stone-500">No destinations matched your filter.</div>
        @endforelse
    </div>

    <div class="mt-12">
        {{ $destinations->links() }}
    </div>
</section>
@endsection
