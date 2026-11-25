@extends('public.layouts.app')

@section('meta_title', 'Bali Travel Journal & Stories — Kobaligids')
@section('meta_description', 'In-depth Bali travel stories, cultural etiquette guides, and seasonal insights for international visitors.')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="max-w-2xl mb-10">
        <span class="text-xs uppercase tracking-[0.2em] text-amber-700 font-semibold">Editorial Journal</span>
        <h1 class="font-serif-editorial text-5xl font-semibold text-stone-900 mt-2">Travel Stories & Guides</h1>
        <p class="text-stone-600 mt-3">Thoughtful essays and practical insights for exploring Bali at a gentler pace.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($articles as $article)
            <a href="{{ route('journal.show', $article->slug) }}" class="group block">
                <div class="aspect-[16/10] rounded-2xl overflow-hidden bg-stone-200 mb-4">
                    @if($article->featured_image)
                        <img src="{{ $article->featured_image }}" alt="{{ $article->localized_title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @endif
                </div>
                <div class="text-xs text-stone-500 mb-1.5">
                    {{ $article->category->name ?? 'Journal' }} &middot; {{ $article->reading_time ?? 5 }} min read
                </div>
                <h2 class="font-serif-editorial text-2xl font-semibold text-stone-900 group-hover:text-amber-700">
                    {{ $article->localized_title }}
                </h2>
                <p class="text-sm text-stone-600 mt-2 line-clamp-2">{{ $article->localized_excerpt }}</p>
            </a>
        @empty
            <div class="col-span-full py-16 text-center text-stone-500">No stories published yet.</div>
        @endforelse
    </div>

    <div class="mt-12">{{ $articles->links() }}</div>
</section>
@endsection
