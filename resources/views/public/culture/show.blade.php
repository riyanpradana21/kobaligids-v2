@extends('public.layouts.app')

@section('meta_title', $item->seo?->meta_title ?: ($item->localized_title . ' — Kobaligids'))
@section('meta_description', $item->seo?->meta_description ?: $item->localized_short_description)
@section('meta_image', $item->featured_image)

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-4 text-xs uppercase tracking-widest text-amber-700 font-semibold">
        <a href="{{ route('culture.index') }}" class="hover:underline">Culture & Arts</a>
    </div>
    <h1 class="font-serif-editorial text-4xl sm:text-5xl font-semibold text-stone-900 mb-5">{{ $item->localized_title }}</h1>
    <p class="text-lg text-stone-600 leading-relaxed mb-8">{{ $item->localized_short_description }}</p>

    @if($item->featured_image)
        <div class="aspect-[16/9] rounded-3xl overflow-hidden bg-stone-200 mb-10">
            <img src="{{ $item->featured_image }}" alt="{{ $item->localized_title }}" class="w-full h-full object-cover">
        </div>
    @endif

    <div class="prose max-w-none text-stone-700 leading-relaxed space-y-5">
        {!! nl2br(e($item->localized_full_description)) !!}
    </div>

    <div class="mt-12 rounded-2xl bg-stone-900 text-white p-8 flex flex-col sm:flex-row items-center justify-between gap-6">
        <div>
            <h3 class="font-serif-editorial text-2xl font-semibold">Experience This Tradition Respectfully</h3>
            <p class="text-sm text-stone-300 mt-1">Ask our local Balinese guide about authentic performances and village visits.</p>
        </div>
        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" onclick="trackWhatsApp('culture', {{ $item->id }})"
           class="px-6 py-3 rounded-full bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold shrink-0">
            Ask on WhatsApp
        </a>
    </div>
</article>
@endsection
