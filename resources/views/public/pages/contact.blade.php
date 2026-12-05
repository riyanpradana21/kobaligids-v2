@extends('public.layouts.app')

@section('meta_title', $page?->seo?->meta_title ?: (__('nav.contact') . ' — Kobaligids'))
@section('meta_description', $page?->seo?->meta_description ?: __('contact.hero_desc'))

@section('content')
@php
    $waPhone = $siteSettings['contact']['phone_number'] ?? '+62 813-3863-1929';
    $email = $siteSettings['contact']['contact_email'] ?? 'kswastika494@gmail.com';
    $address = $siteSettings['contact']['location_address'] ?? 'Denpasar City, Bali, Indonesia';
    $ig = $siteSettings['social']['instagram_url'] ?? null;
    $fb = $siteSettings['social']['facebook_url'] ?? null;
    $li = $siteSettings['social']['linkedin_url'] ?? null;
@endphp

<div class="bg-[#FDFDFD]">
    {{-- Section 1: Contact Hero --}}
    <section class="relative bg-[#0A0A0A] text-white py-16 sm:py-24 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(139,94,60,0.22),transparent_55%)] pointer-events-none"></div>
        <div class="relative z-10 max-w-5xl mx-auto px-5 sm:px-8 text-center space-y-5">
            <span class="inline-flex items-center gap-3 text-[10px] sm:text-xs uppercase tracking-[0.35em] text-[#D2A97D] font-bold">
                {{ __('contact.tag') }}
            </span>
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-bold tracking-tight">
                {{ __('contact.hero_title') }}
            </h1>
            <p class="text-white/80 text-sm sm:text-base lg:text-lg max-w-2xl mx-auto font-light leading-relaxed">
                {{ __('contact.hero_desc') }}
            </p>
            <div class="pt-2">
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" onclick="trackWhatsApp('contact_hero', null)"
                   class="inline-flex items-center gap-2.5 px-8 py-4 min-h-[48px] rounded-full bg-[#25D366] hover:bg-[#1ebe57] text-white text-xs font-bold uppercase tracking-wider transition-all shadow-xl">
                    <span>{{ __('wa.send_btn') }}</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Section 2: Contact Information Cards --}}
    <section class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-16">
        <div class="mb-10">
            <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('contact.info_tag') }}</span>
            <h2 class="text-2xl sm:text-4xl font-bold text-slate-900 mt-1.5">{{ __('contact.info_title') }}</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" onclick="trackWhatsApp('contact_card', null)"
               class="bg-white rounded-3xl border border-slate-100 p-6 shadow-xs hover:border-[#25D366] transition-all space-y-2">
                <span class="text-[10px] uppercase tracking-wider text-emerald-700 font-bold">WhatsApp</span>
                <div class="text-base font-bold text-slate-900">{{ $waPhone }}</div>
                <p class="text-xs text-slate-500">{{ __('wa.send_btn') }} &rarr;</p>
            </a>

            <a href="mailto:{{ $email }}"
               class="bg-white rounded-3xl border border-slate-100 p-6 shadow-xs hover:border-[#8B5E3C] transition-all space-y-2">
                <span class="text-[10px] uppercase tracking-wider text-[#8B5E3C] font-bold">{{ __('footer.email') }}</span>
                <div class="text-base font-bold text-slate-900 break-all">{{ $email }}</div>
                <p class="text-xs text-slate-500">mailto:{{ $email }}</p>
            </a>

            <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-xs space-y-2">
                <span class="text-[10px] uppercase tracking-wider text-[#8B5E3C] font-bold">{{ __('footer.location') }}</span>
                <div class="text-base font-bold text-slate-900">{{ $address }}</div>
                <p class="text-xs text-slate-500">Bali, Indonesia</p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-xs space-y-3">
                <span class="text-[10px] uppercase tracking-wider text-[#8B5E3C] font-bold">Social Media</span>
                <div class="flex flex-wrap gap-2.5 text-xs font-semibold">
                    @if($ig)<a href="{{ $ig }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-[#8B5E3C] hover:text-white transition-colors">Instagram</a>@endif
                    @if($fb)<a href="{{ $fb }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-[#8B5E3C] hover:text-white transition-colors">Facebook</a>@endif
                    @if($li)<a href="{{ $li }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-[#8B5E3C] hover:text-white transition-colors">LinkedIn</a>@endif
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: WhatsApp Contact Highlight --}}
    <section class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 pb-16">
        <div class="bg-[#0A0A0A] text-white rounded-[2.25rem] p-7 sm:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center shadow-2xl">
            <div class="lg:col-span-8 space-y-4">
                <span class="text-[10px] uppercase tracking-[0.3em] text-[#D2A97D] font-bold">WhatsApp Direct</span>
                <h2 class="text-2xl sm:text-4xl font-bold">{{ __('contact.wa_hl_title') }}</h2>
                <p class="text-white/75 text-sm sm:text-base max-w-xl font-light">{{ __('contact.wa_hl_desc') }}</p>
                <div class="pt-2">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" onclick="trackWhatsApp('contact_highlight', null)"
                       class="inline-flex items-center gap-2.5 px-7 py-3.5 min-h-[46px] rounded-full bg-[#25D366] hover:bg-[#1ebe57] text-white text-xs font-bold uppercase tracking-wider transition-colors">
                        <span>{{ __('wa.send_btn') }}</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-4 flex justify-center lg:justify-end">
                <img src="/images/about-guide.jpg" alt="Nyoman Suwastika" class="w-40 h-40 sm:w-48 sm:h-48 rounded-full object-cover ring-4 ring-[#8B5E3C]/50 shadow-xl">
            </div>
        </div>
    </section>

    {{-- Section 4: How to Connect --}}
    <section class="py-16 bg-[#F8F9FA] border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="max-w-2xl mb-10">
                <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('contact.steps_tag') }}</span>
                <h2 class="text-2xl sm:text-4xl font-bold text-slate-900 mt-1.5">{{ __('contact.steps_title') }}</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    ['t' => __('contact.step1_t'), 'd' => __('contact.step1_d')],
                    ['t' => __('contact.step2_t'), 'd' => __('contact.step2_d')],
                    ['t' => __('contact.step3_t'), 'd' => __('contact.step3_d')],
                ] as $step)
                    <div class="bg-white rounded-3xl border border-slate-100 p-7 shadow-xs space-y-2.5">
                        <h3 class="text-lg font-bold text-[#8B5E3C]">{{ $step['t'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $step['d'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 5: Verified Business Location + Map --}}
    @if(!empty($address))
        <section class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 space-y-4">
                    <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('contact.loc_tag') }}</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ __('contact.loc_title') }}</h2>
                    <p class="text-sm text-slate-600">{{ $address }}</p>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($address) }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-slate-200 hover:border-[#8B5E3C] text-xs font-bold text-slate-800 hover:text-[#8B5E3C] transition-colors">
                        <span>{{ __('detail.open_maps') }}</span> &rarr;
                    </a>
                </div>
                <div class="lg:col-span-7">
                    <div class="w-full h-72 sm:h-80 rounded-3xl overflow-hidden border border-slate-200 shadow-sm bg-slate-100">
                        <iframe title="Denpasar City Bali Map"
                                loading="lazy"
                                class="w-full h-full border-0"
                                src="https://www.openstreetmap.org/export/embed.html?bbox=115.16%2C-8.72%2C115.27%2C-8.60&layer=mapnik"></iframe>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Section 6: Frequently Asked Questions --}}
    <section class="max-w-4xl mx-auto px-5 sm:px-8 py-16" x-data="{ openFaq: 0 }">
        <div class="text-center mb-10">
            <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('contact.faq_tag') }}</span>
            <h2 class="text-2xl sm:text-4xl font-bold text-slate-900 mt-1.5">{{ __('contact.faq_title') }}</h2>
        </div>

        <div class="space-y-3">
            @foreach([
                ['q' => __('contact.faq1_q'), 'a' => __('contact.faq1_a')],
                ['q' => __('contact.faq2_q'), 'a' => __('contact.faq2_a')],
                ['q' => __('contact.faq3_q'), 'a' => __('contact.faq3_a')],
                ['q' => __('contact.faq4_q'), 'a' => __('contact.faq4_a')],
                ['q' => __('contact.faq5_q'), 'a' => __('contact.faq5_a')],
            ] as $idx => $faq)
                <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
                    <button type="button" @click="openFaq = openFaq === {{ $idx }} ? -1 : {{ $idx }}"
                            class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-bold text-sm sm:text-base text-slate-900 cursor-pointer">
                        <span>{{ $faq['q'] }}</span>
                        <span class="text-[#8B5E3C] text-lg shrink-0" x-text="openFaq === {{ $idx }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === {{ $idx }}" x-transition class="px-6 pb-5 text-sm text-slate-600 leading-relaxed" style="display:none;">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Section 7: Final CTA --}}
    <section class="max-w-5xl mx-auto px-5 sm:px-8 pb-16">
        <div class="rounded-[2.25rem] bg-[#F8F9FA] border border-slate-200/80 p-8 sm:p-14 text-center space-y-5">
            <h2 class="text-2xl sm:text-4xl font-bold text-slate-900">{{ __('contact.final_title') }}</h2>
            <div class="flex flex-wrap justify-center gap-3.5 pt-1">
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" onclick="trackWhatsApp('contact_final', null)"
                   class="px-7 py-3.5 min-h-[46px] inline-flex items-center rounded-full bg-[#25D366] hover:bg-[#1ebe57] text-white text-xs font-bold uppercase tracking-wider transition-colors">
                    {{ __('wa.send_btn') }}
                </a>
                <a href="{{ route('destinations.index') }}"
                   class="px-7 py-3.5 min-h-[46px] inline-flex items-center rounded-full bg-[#0A0A0A] hover:bg-[#8B5E3C] text-white text-xs font-bold uppercase tracking-wider transition-colors">
                    {{ __('dest.view_all') }}
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
