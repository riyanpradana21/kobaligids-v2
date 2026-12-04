@extends('public.layouts.app')

@section('meta_title', __('nav.contact') . ' — Kobaligids')

@section('content')
<section class="max-w-5xl mx-auto px-6 md:px-10 py-16">
    <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('contact.tag') }}</span>
    <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mt-2 mb-4">
        {{ __('contact.title_line1') }} <span class="text-[#8B5E3C] font-light italic">{{ __('contact.title_line2') }}</span>
    </h1>
    <p class="text-slate-500 text-base md:text-lg mb-10 max-w-2xl font-light">
        {{ __('contact.quote') }}
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-[#0A0A0A] text-white rounded-3xl p-8 space-y-4 shadow-xl">
            <h2 class="text-2xl font-bold">{{ __('wa.header_name') }}</h2>
            <p class="text-sm text-white/75">{{ __('detail.ask_desc') }}</p>
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" onclick="trackWhatsApp('contact', null)"
               class="inline-block px-7 py-3.5 rounded-full bg-[#25D366] hover:bg-[#1ebe57] text-white text-xs font-bold uppercase tracking-wider transition-colors">
                {{ __('wa.send_btn') }}
            </a>
        </div>
        <div class="bg-white rounded-3xl border border-slate-100 p-8 space-y-4 text-sm text-slate-600 shadow-xs">
            <h2 class="text-2xl font-bold text-slate-900">{{ __('footer.inquiries') }}</h2>
            <div><strong class="text-slate-900">{{ __('footer.location') }}:</strong> {{ $siteSettings['contact']['location_address'] ?? 'Denpasar City, Bali, Indonesia' }}</div>
            @if(!empty($siteSettings['contact']['contact_email']))
                <div><strong class="text-slate-900">{{ __('footer.email') }}:</strong> {{ $siteSettings['contact']['contact_email'] }}</div>
            @endif
            <div><strong class="text-slate-900">WhatsApp:</strong> {{ $siteSettings['contact']['phone_number'] ?? '+62 813-3863-1929' }}</div>
            <div><strong class="text-slate-900">Languages:</strong> English, Nederlands, Bahasa Indonesia, Français</div>
        </div>
    </div>
</section>
@endsection
