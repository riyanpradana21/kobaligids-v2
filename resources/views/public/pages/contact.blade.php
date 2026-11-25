@extends('public.layouts.app')

@section('meta_title', 'Contact Kobaligids — Direct WhatsApp Inquiry')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <span class="text-xs uppercase tracking-[0.2em] text-amber-700 font-semibold">Direct Contact</span>
    <h1 class="font-serif-editorial text-5xl font-semibold text-stone-900 mt-2 mb-6">
        {{ $page?->title ?? 'Start a Conversation' }}
    </h1>
    <p class="text-stone-600 text-lg mb-10">
        No automated forms or booking portals. Reach out directly on WhatsApp to ask about Bali destinations, cultural etiquette, or local guiding.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-stone-200 p-8 space-y-4">
            <h2 class="font-serif-editorial text-2xl font-semibold text-stone-900">WhatsApp Concierge</h2>
            <p class="text-sm text-stone-600">Fastest response for travel questions and personal recommendations.</p>
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" onclick="trackWhatsApp('contact', null)"
               class="inline-block px-6 py-3 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold">
                Message on WhatsApp
            </a>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-8 space-y-3 text-sm text-stone-600">
            <h2 class="font-serif-editorial text-2xl font-semibold text-stone-900">Details</h2>
            <div><strong>Location:</strong> {{ $siteSettings['contact']['address'] ?? 'Ubud, Gianyar, Bali' }}</div>
            @if(!empty($siteSettings['contact']['email']))
                <div><strong>Email:</strong> {{ $siteSettings['contact']['email'] }}</div>
            @endif
            <div><strong>Languages:</strong> English, Nederlands, Bahasa Indonesia, Français</div>
        </div>
    </div>
</section>
@endsection
