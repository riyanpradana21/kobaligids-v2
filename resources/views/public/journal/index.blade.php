@extends('public.layouts.app')

@section('meta_title', __('nav.journal') . ' — Kobaligids')
@section('meta_description', 'In-depth Bali travel stories, cultural etiquette guides, and seasonal insights for international visitors.')

@section('content')
<section class="max-w-7xl mx-auto px-6 md:px-12 py-14">
    <div class="max-w-2xl mb-10">
        <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('journal.tag') }}</span>
        <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mt-2">{{ __('journal.title') }}</h1>
        <p class="text-slate-500 mt-3 text-sm md:text-base">{{ __('services.card2_desc') }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($articles as $article)
            <a href="{{ route('journal.show', $article->slug) }}" class="group bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-xs hover:shadow-xl transition-all duration-500">
                <div class="aspect-[16/10] overflow-hidden bg-slate-200">
                    @if($article->featured_image)
                        <img src="{{ $article->featured_image }}" alt="{{ $article->localized_title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    @endif
                </div>
                <div class="p-6">
                    <div class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold mb-2">
                        {{ $article->category->name ?? __('nav.journal') }} &middot; {{ $article->reading_time ?? 5 }} {{ __('journal.min_read') }}
                    </div>
                    <h2 class="text-xl font-bold text-slate-900 group-hover:text-[#8B5E3C] transition-colors">
                        {{ $article->localized_title }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">{{ $article->localized_excerpt }}</p>
                </div>
            </a>
        @empty
            <div class="col-span-full py-16 text-center text-slate-500">{{ __('index.no_results') }}</div>
        @endforelse
    </div>

    <div class="mt-12">{{ $articles->links() }}</div>
</section>
@endsection
