@extends('public.layouts.app')

@section('meta_title', $page?->seo?->meta_title ?: (__('nav.about') . ' — Kobaligids'))
@section('meta_description', $page?->seo?->meta_description ?: __('about.hero_desc'))
@section('meta_image', '/images/about-guide.jpg')

@section('content')
@php
    $meta = $page?->meta_data ?? [];
    $guideName = $meta['guide_name'] ?? ($siteSettings['guide']['guide_name'] ?? 'Nyoman Suwastika');
    $guideNickname = $meta['guide_nickname'] ?? ($siteSettings['guide']['guide_nickname'] ?? 'Komang / Ko');
    $residence = $meta['current_residence'] ?? ($siteSettings['contact']['location_address'] ?? 'Denpasar City, Bali');
    $languagesSpoken = !empty($meta['languages_spoken']) && is_array($meta['languages_spoken'])
        ? implode(', ', $meta['languages_spoken'])
        : __('about.guide_langs_val');
@endphp

<div class="bg-[#FDFDFD]">
    {{-- Section 1: About Hero --}}
    <section class="relative bg-[#0A0A0A] text-white py-16 sm:py-24 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(139,94,60,0.22),transparent_55%)] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-5">
                <span class="inline-flex items-center gap-3 text-[10px] sm:text-xs uppercase tracking-[0.35em] text-[#D2A97D] font-bold">
                    <span class="w-8 h-[1px] bg-[#8B5E3C]"></span>
                    <span>{{ __('about.hero_tag') }}</span>
                </span>
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-[1.1]">
                    {{ __('about.hero_title') }}
                </h1>
                <p class="text-white/80 text-sm sm:text-base lg:text-lg leading-relaxed max-w-2xl font-light">
                    {{ __('about.hero_desc') }}
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" onclick="trackWhatsApp('about_hero', null)"
                       class="px-7 py-3.5 min-h-[46px] inline-flex items-center rounded-full bg-[#8B5E3C] hover:bg-white hover:text-black text-white text-xs font-bold uppercase tracking-wider transition-all">
                        {{ __('detail.whatsapp_cta') }}
                    </a>
                    <a href="{{ route('destinations.index') }}"
                       class="px-7 py-3.5 min-h-[46px] inline-flex items-center rounded-full border border-white/25 hover:bg-white/10 text-white text-xs font-bold uppercase tracking-wider transition-all">
                        {{ __('hero.cta_primary') }}
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="aspect-[4/3] lg:aspect-[4/5] rounded-tr-[56px] rounded-bl-[56px] rounded-tl-2xl rounded-br-2xl overflow-hidden border border-white/15 shadow-2xl">
                    <img src="/images/ubud-rice-terrace.jpg" alt="Authentic Bali Landscapes" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: Our Story --}}
    <section class="py-16 sm:py-24 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
            <div class="lg:col-span-5">
                <div class="aspect-[4/5] rounded-[2rem] overflow-hidden shadow-xl bg-slate-100">
                    <img src="/images/penglipuran-village.jpg" onerror="this.src='/images/ruben-hutabarat-ONeVbWrlt0A-unsplash.jpg'"
                         alt="Traditional Balinese Village Life" loading="lazy" class="w-full h-full object-cover">
                </div>
            </div>
            <div class="lg:col-span-7 space-y-5">
                <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('about.story_tag') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 leading-tight">{{ __('about.story_title') }}</h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">{{ __('about.story_p1') }}</p>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">{{ __('about.story_p2') }}</p>
            </div>
        </div>
    </section>

    {{-- Section 3: Our Philosophy --}}
    <section class="py-16 sm:py-24 bg-[#F8F9FA] border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="max-w-2xl mb-12">
                <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('about.phil_tag') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mt-2">{{ __('about.phil_title') }}</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['t' => __('about.phil1_t'), 'd' => __('about.phil1_d'), 'n' => '01'],
                    ['t' => __('about.phil2_t'), 'd' => __('about.phil2_d'), 'n' => '02'],
                    ['t' => __('about.phil3_t'), 'd' => __('about.phil3_d'), 'n' => '03'],
                    ['t' => __('about.phil4_t'), 'd' => __('about.phil4_d'), 'n' => '04'],
                    ['t' => __('about.phil5_t'), 'd' => __('about.phil5_d'), 'n' => '05'],
                ] as $phil)
                    <div class="bg-white rounded-3xl p-7 border border-slate-100 shadow-xs hover:border-[#8B5E3C]/40 transition-colors">
                        <span class="text-xs font-bold text-[#8B5E3C] tracking-widest block mb-3">{{ $phil['n'] }}</span>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $phil['t'] }}</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ $phil['d'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 4: Discover Bali Through Local Perspectives --}}
    <section class="py-16 sm:py-24 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
            <div class="lg:col-span-6 space-y-5 order-2 lg:order-1">
                <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('about.persp_tag') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 leading-tight">{{ __('about.persp_title') }}</h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">{{ __('about.persp_desc') }}</p>
                <div class="pt-3 text-xs font-bold uppercase tracking-widest text-[#8B5E3C]">
                    {{ __('about.persp_items') }}
                </div>
            </div>
            <div class="lg:col-span-6 order-1 lg:order-2">
                <div class="aspect-[16/10] rounded-3xl overflow-hidden shadow-xl">
                    <img src="/images/Perang_pandan.jpg" alt="Balinese Local Tradition" loading="lazy" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- Section 5: Why Choose Kobaligids --}}
    <section class="py-16 sm:py-20 bg-[#0A0A0A] text-white">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="max-w-2xl mb-12">
                <span class="text-[10px] uppercase tracking-[0.3em] text-[#D2A97D] font-bold">{{ __('about.why_tag') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold mt-2">{{ __('about.why_title') }}</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['t' => __('about.why1_t'), 'd' => __('about.why1_d')],
                    ['t' => __('about.why2_t'), 'd' => __('about.why2_d')],
                    ['t' => __('about.why3_t'), 'd' => __('about.why3_d')],
                    ['t' => __('about.why4_t'), 'd' => __('about.why4_d')],
                ] as $why)
                    <div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-2.5">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#8B5E3C]"></div>
                        <h3 class="text-base font-bold text-white">{{ $why['t'] }}</h3>
                        <p class="text-xs sm:text-sm text-white/70 leading-relaxed">{{ $why['d'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 6: Bali Culture and Heritage --}}
    <section class="py-16 sm:py-24 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 space-y-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="max-w-2xl">
                <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('about.heritage_tag') }}</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mt-2">{{ __('about.heritage_title') }}</h2>
                <p class="text-slate-500 text-sm sm:text-base mt-2">{{ __('about.heritage_desc') }}</p>
            </div>
            <a href="{{ route('culture.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3 min-h-[44px] rounded-full bg-[#8B5E3C] hover:bg-[#704A2F] text-white text-xs font-bold uppercase tracking-wider transition-colors self-start">
                <span>{{ __('about.heritage_cta') }}</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="aspect-[4/3] rounded-3xl overflow-hidden shadow-md">
                <img src="/images/pesta-kesenian-bali-banner.jpg" alt="{{ __('hero.img_dance') }}" loading="lazy" class="w-full h-full object-cover">
            </div>
            <div class="aspect-[4/3] rounded-3xl overflow-hidden shadow-md">
                <img src="/images/BALI-WOOD-CARVING-AT-MAS-VILLAGE.jpg" alt="{{ __('hero.img_craft') }}" loading="lazy" class="w-full h-full object-cover">
            </div>
            <div class="aspect-[4/3] rounded-3xl overflow-hidden shadow-md">
                <img src="/images/road-trip-with-raj-sELcHR_bGVs-unsplash.jpg" alt="Sacred Balinese Architecture" loading="lazy" class="w-full h-full object-cover">
            </div>
        </div>
    </section>

    {{-- Section 7: Meet the Guide --}}
    <section class="py-16 sm:py-20 bg-[#F8F9FA] border-t border-slate-200/70">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="bg-white rounded-[2.25rem] border border-slate-100 shadow-lg p-6 sm:p-10 lg:p-12 grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="md:col-span-5">
                    <div class="aspect-[4/5] rounded-tr-[56px] rounded-bl-[56px] rounded-tl-2xl rounded-br-2xl overflow-hidden shadow-xl">
                        <img src="{{ $page?->featured_image ?: '/images/about-guide.jpg' }}" alt="{{ $guideName }}" class="w-full h-full object-cover">
                    </div>
                </div>
                <div class="md:col-span-7 space-y-5">
                    <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('about.guide_tag') }}</span>
                    <h2 class="text-2xl sm:text-4xl font-bold text-slate-900">{{ $guideName }} <span class="text-base font-normal text-slate-400">({{ $guideNickname }})</span></h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">{{ __('nyoman.bio_p1') }}</p>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">{{ __('nyoman.bio_p3') }}</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100 text-xs">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold block">{{ __('about.guide_langs') }}</span>
                            <span class="text-slate-800 font-semibold mt-0.5 block">{{ $languagesSpoken }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold block">{{ __('nyoman.bio_location') }}</span>
                            <span class="text-slate-800 font-semibold mt-0.5 block">{{ $residence }}</span>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold block">{{ __('about.guide_areas') }}</span>
                            <span class="text-slate-800 font-semibold mt-0.5 block">{{ __('about.guide_areas_val') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 8: Closing CTA --}}
    <section class="py-16 sm:py-24 max-w-5xl mx-auto px-5 sm:px-8">
        <div class="rounded-[2.25rem] bg-[#0A0A0A] text-white p-8 sm:p-14 text-center space-y-5 shadow-2xl">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight">{{ __('about.cta_title') }}</h2>
            <p class="text-white/75 text-sm sm:text-base max-w-xl mx-auto font-light">{{ __('about.cta_desc') }}</p>
            <div class="flex flex-wrap justify-center gap-3.5 pt-2">
                <a href="{{ route('contact') }}"
                   class="px-7 py-3.5 min-h-[46px] inline-flex items-center rounded-full border border-white/25 hover:bg-white/10 text-white text-xs font-bold uppercase tracking-wider transition-all">
                    {{ __('nav.contact') }}
                </a>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" onclick="trackWhatsApp('about_cta', null)"
                   class="px-7 py-3.5 min-h-[46px] inline-flex items-center rounded-full bg-[#25D366] hover:bg-[#1ebe57] text-white text-xs font-bold uppercase tracking-wider transition-all">
                    {{ __('wa.send_btn') }}
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
