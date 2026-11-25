@extends('public.layouts.app')

@section('meta_title', 'About Your Bali Guide — Kobaligids')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-8">
    <span class="text-xs uppercase tracking-[0.2em] text-amber-700 font-semibold">About Kobaligids</span>
    <h1 class="font-serif-editorial text-5xl font-semibold text-stone-900">
        {{ $page?->title ?? 'Personal Local Guidance Across Bali' }}
    </h1>
    <div class="text-stone-700 leading-relaxed space-y-5 text-base">
        @if($page)
            {!! nl2br(e($page->content)) !!}
        @else
            <p>Kobaligids connects international travelers—especially visitors from the Netherlands, Belgium, and Europe—with authentic Balinese culture, sacred landscapes, and thoughtful local hospitality.</p>
        @endif
    </div>
    <div class="pt-4">
        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" onclick="trackWhatsApp('about', null)"
           class="inline-flex px-7 py-3.5 rounded-full bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold">
            Connect via WhatsApp
        </a>
    </div>
</section>
@endsection
