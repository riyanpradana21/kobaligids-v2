@extends('public.layouts.app')

@section('meta_title', $article->seo?->meta_title ?: ($article->localized_title . ' — Kobaligids'))
@section('meta_description', $article->seo?->meta_description ?: $article->localized_excerpt)
@section('meta_image', $article->featured_image)
@section('og_type', 'article')

@section('content')
<article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-xs uppercase tracking-widest text-amber-700 font-semibold mb-4">
        <a href="{{ route('journal.index') }}" class="hover:underline">Journal</a>
        @if($article->category) &middot; {{ $article->category->name }} @endif
        &middot; {{ $article->reading_time ?? 5 }} min read
    </div>

    <h1 class="font-serif-editorial text-4xl sm:text-5xl font-semibold text-stone-900 leading-tight mb-5">
        {{ $article->localized_title }}
    </h1>

    <p class="text-lg text-stone-600 leading-relaxed mb-8">{{ $article->localized_excerpt }}</p>

    @if($article->featured_image)
        <div class="aspect-[16/9] rounded-3xl overflow-hidden bg-stone-200 mb-10">
            <img src="{{ $article->featured_image }}" alt="{{ $article->localized_title }}" class="w-full h-full object-cover">
        </div>
    @endif

    <div class="text-stone-700 leading-relaxed space-y-5 text-base">
        {!! nl2br(e($article->localized_content)) !!}
    </div>

    <div class="mt-12 rounded-2xl bg-amber-900/10 border border-amber-900/15 p-8 text-center">
        <h3 class="font-serif-editorial text-2xl font-semibold text-stone-900">Have Questions About Visiting Bali?</h3>
        <p class="text-sm text-stone-600 mt-2">Start a direct conversation with our local guide on WhatsApp.</p>
        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" onclick="trackWhatsApp('article', {{ $article->id }})"
           class="mt-5 inline-block px-6 py-3 rounded-full bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold">
            Chat on WhatsApp
        </a>
    </div>
</article>
@endsection
