@extends('public.layouts.app')

@section('meta_title', $article->seo?->meta_title ?: ($article->localized_title . ' — Kobaligids'))
@section('meta_description', $article->seo?->meta_description ?: $article->localized_excerpt)
@section('meta_image', $article->featured_image)
@section('og_type', 'article')

@section('content')
<article class="max-w-4xl mx-auto px-6 md:px-10 py-14">
    <div class="text-[11px] uppercase tracking-[0.22em] text-[#8B5E3C] font-bold mb-4">
        <a href="{{ route('journal.index') }}" class="hover:underline">&larr; {{ __('nav.journal') }}</a>
        @if($article->category) &middot; {{ $article->category->name }} @endif
        &middot; {{ $article->reading_time ?? 5 }} {{ __('journal.min_read') }}
    </div>

    <h1 class="text-3xl sm:text-5xl font-bold text-slate-900 leading-tight mb-5">
        {{ $article->localized_title }}
    </h1>

    <p class="text-base md:text-lg text-slate-500 leading-relaxed mb-8 font-light">{{ $article->localized_excerpt }}</p>

    @if($article->featured_image)
        <div class="aspect-[16/9] rounded-3xl overflow-hidden bg-slate-200 mb-10 shadow-lg">
            <img src="{{ $article->featured_image }}" alt="{{ $article->localized_title }}" class="w-full h-full object-cover">
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-slate-100 p-7 md:p-10 shadow-xs text-slate-600 leading-relaxed space-y-5 text-sm md:text-base">
        {!! nl2br(e($article->localized_content)) !!}
    </div>

    <div class="mt-12 rounded-3xl bg-[#0A0A0A] text-white p-8 text-center space-y-4">
        <h3 class="text-2xl font-bold">{{ __('detail.ask_guide') }}</h3>
        <p class="text-sm text-white/75 max-w-lg mx-auto">{{ __('detail.ask_desc') }}</p>
        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" onclick="trackWhatsApp('article', {{ $article->id }})"
           class="inline-block px-7 py-3.5 rounded-full bg-[#25D366] hover:bg-[#1ebe57] text-white text-xs font-bold uppercase tracking-wider transition-colors">
            {{ __('detail.whatsapp_cta') }}
        </a>
    </div>
</article>
@endsection
