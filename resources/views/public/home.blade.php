@extends('public.layouts.app')

@section('content')
    @php
        $hero = $sections['hero'] ?? null;
        $aboutGuide = $sections['about_guide'] ?? null;
        $heroImage = !empty($hero?->image_url)
            ? $hero->image_url
            : 'https://images.unsplash.com/photo-1573790387438-4da905039392?q=80&w=2500&auto=format&fit=crop';
        $guideImage = !empty($aboutGuide?->image_url) ? $aboutGuide->image_url : '/images/about-guide.jpg';
    @endphp

    {{-- 1. HERO SECTION (Matching kobaligids_dev_web) --}}
    <section id="home" class="relative min-h-screen flex items-center justify-center text-white overflow-hidden bg-[#0A0A0A]">
        <div class="absolute inset-0 z-0">
            <img src="{{ $heroImage }}" alt="Bali Serene Landscape"
                 class="w-full h-full object-cover scale-105 animate-[slowZoom_20s_ease-in-out_infinite]">
            <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/25 to-[#0A0A0A] z-[1]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(0,0,0,0.45)_0%,transparent_70%)] z-[1]"></div>
        </div>

        <div class="relative z-10 max-w-5xl mx-auto w-full px-6 md:px-8 pt-24 pb-16">
            <div class="flex flex-col items-center text-center">
                <div class="flex items-center gap-4 mb-6 md:mb-8 animate-[fadeIn_1.2s_ease-out]">
                    <span class="w-8 h-[1px] bg-[#8B5E3C]/60 hidden md:block"></span>
                    <p class="uppercase tracking-[0.35em] md:tracking-[0.65em] text-[9px] md:text-[10px] text-[#D2A97D] font-bold">
                        {{ __('hero.pretitle') }}
                    </p>
                    <span class="w-8 h-[1px] bg-[#8B5E3C]/60 hidden md:block"></span>
                </div>

                <div class="mb-6 md:mb-8 animate-fade-up">
                    <h1 class="text-4xl sm:text-5xl md:text-7xl font-semibold tracking-tight leading-[1.15]">
                        {{ __('hero.title_line1') }} <br>
                        <span class="text-[#A67B5B] italic font-playfair font-normal text-3xl sm:text-4xl md:text-6xl block mt-2.5 drop-shadow-[0_2px_12px_rgba(0,0,0,0.5)]">
                            {{ __('hero.title_line2') }}
                        </span>
                    </h1>
                </div>

                <p class="text-white/75 text-xs sm:text-sm md:text-base leading-relaxed max-w-xl font-light tracking-wide mb-10 animate-fade-up-delay-1">
                    {{ __('hero.subtitle') }}
                </p>

                <div class="flex flex-wrap items-center justify-center gap-4 animate-fade-up-delay-2">
                    <a href="#destinations"
                       class="group relative inline-flex items-center gap-3.5 bg-[#8B5E3C] text-white px-8 md:px-10 py-3.5 md:py-4 rounded-full text-[10px] font-bold uppercase tracking-[0.2em] transition-all duration-500 hover:bg-white hover:text-black overflow-hidden shadow-2xl shadow-black/50">
                        <span class="relative z-10">{{ __('hero.cta') }}</span>
                        <svg class="relative z-10 w-3.5 h-3.5 transition-transform duration-500 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/15 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                    </a>
                </div>
            </div>
        </div>

        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 opacity-60 animate-bounce z-10">
            <div class="w-[1px] h-9 bg-gradient-to-b from-transparent via-[#8B5E3C] to-transparent"></div>
        </div>
    </section>

    {{-- 2. OUR SERVICES (Matching kobaligids_dev_web) --}}
    <section id="services" class="py-20 md:py-28 bg-[#FDFDFD] overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <div class="max-w-3xl mb-12 md:mb-16">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-[1px] bg-[#8B5E3C]/50"></div>
                    <p class="uppercase tracking-[0.3em] text-[10px] md:text-xs text-[#8B5E3C] font-bold">
                        {{ __('services.tag') }}
                    </p>
                </div>

                <h2 class="text-3xl md:text-5xl font-bold text-gray-900 mb-5 leading-[1.15] tracking-tight">
                    {{ __('services.title_line1') }} <br class="hidden md:block">
                    <span class="text-[#8B5E3C]">{{ __('services.title_line2') }}</span>
                </h2>

                <p class="text-gray-500 text-sm md:text-lg leading-relaxed max-w-2xl font-light">
                    {{ __('services.subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-9">
                <div class="group relative bg-white border border-gray-100 rounded-[2rem] p-8 md:p-10 transition-all duration-500 hover:shadow-[0_30px_60px_rgba(139,94,60,0.08)] hover:-translate-y-2 flex flex-col items-start">
                    <div class="w-13 h-13 flex items-center justify-center rounded-2xl bg-[#8B5E3C]/5 mb-7 group-hover:bg-[#8B5E3C] transition-all duration-500 group-hover:rotate-6">
                        <svg class="w-5 h-5 text-[#8B5E3C] group-hover:text-white transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-900 group-hover:text-[#8B5E3C] transition-colors">
                        {{ __('services.card1_title') }}
                    </h3>
                    <p class="text-gray-500 text-sm leading-relaxed font-light">{{ __('services.card1_desc') }}</p>
                    <div class="absolute bottom-0 left-10 right-10 h-[2px] bg-gradient-to-r from-transparent via-[#8B5E3C]/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="group relative bg-white border border-gray-100 rounded-[2rem] p-8 md:p-10 transition-all duration-500 hover:shadow-[0_30px_60px_rgba(139,94,60,0.08)] hover:-translate-y-2 flex flex-col items-start">
                    <div class="w-13 h-13 flex items-center justify-center rounded-2xl bg-[#8B5E3C]/5 mb-7 group-hover:bg-[#8B5E3C] transition-all duration-500 group-hover:rotate-6">
                        <svg class="w-5 h-5 text-[#8B5E3C] group-hover:text-white transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-900 group-hover:text-[#8B5E3C] transition-colors">
                        {{ __('services.card2_title') }}
                    </h3>
                    <p class="text-gray-500 text-sm leading-relaxed font-light">{{ __('services.card2_desc') }}</p>
                    <div class="absolute bottom-0 left-10 right-10 h-[2px] bg-gradient-to-r from-transparent via-[#8B5E3C]/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>

                <div class="group relative bg-white border border-gray-100 rounded-[2rem] p-8 md:p-10 transition-all duration-500 hover:shadow-[0_30px_60px_rgba(139,94,60,0.08)] hover:-translate-y-2 flex flex-col items-start">
                    <div class="w-13 h-13 flex items-center justify-center rounded-2xl bg-[#8B5E3C]/5 mb-7 group-hover:bg-[#8B5E3C] transition-all duration-500 group-hover:rotate-6">
                        <svg class="w-5 h-5 text-[#8B5E3C] group-hover:text-white transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16"/><path d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9"/><path d="m2 15 6 6"/><path d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z"/></svg>
                    </div>
                    <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-900 group-hover:text-[#8B5E3C] transition-colors">
                        {{ __('services.card3_title') }}
                    </h3>
                    <p class="text-gray-500 text-sm leading-relaxed font-light">{{ __('services.card3_desc') }}</p>
                    <div class="absolute bottom-0 left-10 right-10 h-[2px] bg-gradient-to-r from-transparent via-[#8B5E3C]/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. INSIDE NYOMAN + BIOGRAPHY MODAL (Matching kobaligids_dev_web) --}}
    <section id="about" class="py-20 md:py-28 bg-[#F8F9FA] overflow-hidden" x-data="{ bioOpen: false }">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-24 items-center">
                <div class="flex flex-col justify-center order-2 lg:order-1">
                    <div class="mb-8 flex items-center gap-3">
                        <div class="w-10 h-10 bg-[#8B5E3C] rounded-xl rotate-12 flex items-center justify-center shadow-lg shadow-[#8B5E3C]/20">
                            <span class="text-white text-xs font-bold">NS</span>
                        </div>
                        <div class="h-[1px] w-12 bg-gray-300"></div>
                    </div>

                    <h2 class="text-5xl md:text-7xl lg:text-[84px] font-bold text-[#1A1A1A] leading-[0.95] tracking-tight mb-8">
                        {{ __('nyoman.title_line1') }} <br>
                        <span class="text-[#8B5E3C]">{{ __('nyoman.title_line2') }}</span>
                    </h2>

                    <p class="text-gray-500 text-base md:text-lg leading-relaxed font-light max-w-md mb-10">
                        {{ __('nyoman.intro') }}
                    </p>

                    <button type="button" @click="bioOpen = true" class="w-fit flex items-center gap-4 group mb-12 cursor-pointer">
                        <div class="w-12 h-12 rounded-full border border-[#8B5E3C] flex items-center justify-center group-hover:bg-[#8B5E3C] transition-all duration-500">
                            <svg class="w-4 h-4 text-[#8B5E3C] group-hover:text-white transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <span class="text-[11px] uppercase tracking-[0.25em] font-bold text-slate-900 border-b border-slate-300 group-hover:border-[#8B5E3C] transition-all">
                            {{ __('nyoman.read_bio') }}
                        </span>
                    </button>

                    <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-[11px] uppercase tracking-widest font-semibold text-gray-500 border-t border-gray-200 pt-8">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-[#8B5E3C] rounded-full"></span>
                            <span>{{ __('nyoman.badge_local') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-[#8B5E3C] rounded-full"></span>
                            <span>{{ __('nyoman.badge_dutch') }}</span>
                        </div>
                        <a href="mailto:{{ $siteSettings['contact']['contact_email'] ?? 'kswastika494@gmail.com' }}"
                           class="text-[#8B5E3C] hover:underline normal-case tracking-normal font-medium">
                            {{ $siteSettings['contact']['contact_email'] ?? 'kswastika494@gmail.com' }}
                        </a>
                    </div>
                </div>

                <div class="relative order-1 lg:order-2">
                    <div class="relative overflow-hidden rounded-[2.5rem] bg-white shadow-2xl">
                        <div class="relative h-[440px] md:h-[600px] w-full group">
                            <img src="{{ $guideImage }}" alt="Nyoman Suwastika - Personal Bali Guide"
                                 class="w-full h-full object-cover transition-transform duration-[2s] group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent opacity-75"></div>
                            <div class="absolute bottom-8 left-8 right-8 z-10">
                                <p class="text-white/95 text-sm md:text-lg leading-relaxed max-w-sm font-light italic">
                                    {{ __('nyoman.quote') }}
                                </p>
                            </div>
                        </div>
                        <div class="absolute top-6 left-6 right-6 flex gap-2 z-20">
                            <div class="h-[2px] flex-1 bg-white/40 overflow-hidden rounded-full">
                                <div class="h-full bg-white w-full animate-[progress_6s_linear_infinite]"></div>
                            </div>
                            <div class="h-[2px] flex-1 bg-white/15 rounded-full"></div>
                            <div class="h-[2px] flex-1 bg-white/15 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Biography Modal --}}
        <div x-show="bioOpen" x-transition.opacity
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 md:p-8 bg-black/65 backdrop-blur-md"
             style="display:none;">
            <div @click.outside="bioOpen = false"
                 class="bg-white w-full max-w-2xl rounded-[2.25rem] overflow-hidden shadow-2xl relative">
                <button type="button" @click="bioOpen = false"
                        class="absolute top-6 right-6 w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-900 hover:bg-[#8B5E3C] hover:text-white transition-colors z-10 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
                <div class="p-8 md:p-12 max-h-[82vh] overflow-y-auto">
                    <div class="flex items-center gap-4 mb-7">
                        <div class="p-3 bg-[#8B5E3C]/10 rounded-2xl text-[#8B5E3C]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-slate-900">Nyoman Suwastika</h4>
                            <p class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold">{{ __('nyoman.bio_role') }}</p>
                        </div>
                    </div>
                    <div class="space-y-4 text-slate-600 text-sm md:text-base leading-relaxed font-light">
                        <p>{{ __('nyoman.bio_p1') }}</p>
                        <p>{{ __('nyoman.bio_p2') }}</p>
                        <p>{{ __('nyoman.bio_p3') }}</p>
                        <p class="bg-slate-50 p-5 rounded-2xl italic border-l-4 border-[#8B5E3C] text-slate-700">{{ __('nyoman.bio_quote') }}</p>
                    </div>
                    <div class="mt-8 pt-6 border-t border-slate-100 flex gap-8">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">{{ __('nyoman.bio_location') }}</span>
                            <span class="text-xs font-bold text-slate-900">Denpasar, Bali</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">{{ __('nyoman.bio_nickname') }}</span>
                            <span class="text-xs font-bold text-slate-900 italic">Komang / Ko</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. RECOMMENDED BALI DESTINATIONS CAROUSEL (5 Top Rated + Left/Right Controls + View All) --}}
    <section id="destinations" class="relative py-20 md:py-28 bg-[#0A0A0A] text-white overflow-hidden">
        <div class="absolute top-10 right-[-2%] opacity-[0.03] select-none pointer-events-none z-0">
            <span class="text-[15vw] font-black leading-none uppercase italic text-gray-500 block">DESTINY</span>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 w-full">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-[1px] bg-[#8B5E3C]"></div>
                        <p class="uppercase tracking-[0.4em] text-[10px] text-[#D2A97D] font-bold">
                            {{ __('dest.tag') }}
                        </p>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold tracking-tight leading-tight text-white">
                        {{ __('dest.title_line1') }} <br>
                        <span class="text-[#A67B5B] font-light italic text-3xl md:text-4xl">
                            {{ __('dest.title_line2') }}
                        </span>
                    </h2>
                </div>

                {{-- Right side of Head Title: Left/Right Arrows + View All Button --}}
                <div class="flex items-center gap-3 z-20">
                    <button type="button" onclick="scrollCarousel('dest-carousel', -1)"
                            class="w-12 h-12 rounded-full border border-white/15 bg-white/5 flex items-center justify-center hover:bg-white hover:text-black transition-all duration-300 cursor-pointer"
                            aria-label="Previous destinations">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button type="button" onclick="scrollCarousel('dest-carousel', 1)"
                            class="w-12 h-12 rounded-full bg-[#8B5E3C] flex items-center justify-center text-white hover:bg-[#704A2F] transition-all duration-300 shadow-lg shadow-[#8B5E3C]/25 cursor-pointer"
                            aria-label="Next destinations">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                    <a href="{{ route('destinations.index') }}"
                       class="ml-2 inline-flex items-center gap-2 px-5 py-3 rounded-full border border-white/20 hover:border-[#8B5E3C] hover:bg-[#8B5E3C] text-xs font-semibold tracking-wide transition-all">
                        <span>{{ __('dest.view_all') }} ({{ $totalDestinationsCount }})</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- Horizontal Carousel (5 Curated Recommended Destinations) --}}
            <div id="dest-carousel" class="flex flex-nowrap overflow-x-auto gap-7 pb-6 snap-x snap-mandatory no-scrollbar scroll-smooth">
                @foreach($featuredDestinations as $dest)
                    <a href="{{ route('destinations.show', $dest->slug) }}"
                       class="carousel-card min-w-[85%] sm:min-w-[48%] lg:min-w-[calc(33.333%-19px)] snap-start group/card block">
                        <div class="flex flex-col space-y-5">
                            <div class="relative overflow-hidden rounded-tr-[68px] rounded-bl-[68px] rounded-tl-2xl rounded-br-2xl aspect-[4/5] bg-zinc-900 border border-white/10 shadow-2xl">
                                @if($dest->featured_image)
                                    <img src="{{ $dest->featured_image }}" alt="{{ $dest->localized_name }}"
                                         class="w-full h-full object-cover scale-100 group-hover/card:scale-110 transition-transform duration-1000 opacity-85 group-hover/card:opacity-100">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/15 to-transparent"></div>

                                {{-- Top Badges: Recommended + Google Maps Rating --}}
                                <div class="absolute top-5 left-5 right-5 flex items-center justify-between gap-2">
                                    @if($dest->is_recommended)
                                        <span class="px-3 py-1 rounded-full bg-[#8B5E3C] text-white text-[10px] font-bold uppercase tracking-wider shadow-md">
                                            &#9733; {{ __('dest.recommended') }}
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-black/50 backdrop-blur-md text-white/90 text-[10px] font-semibold uppercase tracking-wider">
                                            {{ $dest->region }}
                                        </span>
                                    @endif

                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-black/65 backdrop-blur-md border border-white/15 text-xs font-semibold text-white">
                                        <span class="text-amber-400">&#9733;</span>
                                        <span>{{ number_format($dest->rating ?? 4.8, 1) }}</span>
                                        <span class="text-[10px] text-white/60">({{ $dest->formatted_reviews }})</span>
                                    </span>
                                </div>

                                <div class="absolute bottom-7 left-7 right-6">
                                    <div class="text-[10px] uppercase tracking-[0.2em] text-[#D2A97D] font-semibold mb-1.5">
                                        {{ $dest->region ?? 'Bali' }} @if($dest->category) &middot; {{ $dest->category->name }} @endif
                                    </div>
                                    <h3 class="text-2xl font-bold tracking-tight text-white leading-tight group-hover/card:text-[#D2A97D] transition-colors">
                                        {{ $dest->localized_name }}
                                    </h3>
                                </div>
                            </div>

                            <div class="px-1 flex flex-col space-y-4">
                                <p class="text-gray-400 text-xs leading-relaxed font-light line-clamp-3">
                                    {{ $dest->localized_short_description }}
                                </p>
                                <div class="inline-flex items-center gap-3 w-fit">
                                    <div class="w-9 h-9 rounded-full border border-white/15 flex items-center justify-center group-hover/card:bg-[#8B5E3C] group-hover/card:border-[#8B5E3C] transition-all duration-300">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></svg>
                                    </div>
                                    <span class="text-[10px] uppercase tracking-[0.25em] font-bold text-gray-300 group-hover/card:text-[#D2A97D] transition-colors">
                                        {{ __('dest.inquire') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. CURATED TRAVELER HIGHLIGHTS & LIVE BALI PULSE (Replaces Explore Bali by Region Map) --}}
    <section class="bg-[#F8F9FA] border-y border-slate-200/70 py-14" x-data="baliWeatherWidget()" x-init="fetchWeather()">
        <div class="max-w-7xl mx-auto px-6 md:px-12 space-y-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('pulse.tag') }}</span>
                    <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">{{ __('pulse.title') }}</h2>
                    <p class="text-xs md:text-sm text-slate-500 mt-1">{{ __('pulse.subtitle') }}</p>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-semibold text-slate-700 self-start">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span x-text="'{{ __('pulse.local_time') }}: ' + localTime"></span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                {{-- Top Rated Recommendations Cards --}}
                <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
                    @if($topRatedDestination)
                        <a href="{{ route('destinations.show', $topRatedDestination->slug) }}"
                           class="group bg-white rounded-2xl p-4 border border-slate-200/80 hover:border-[#8B5E3C] hover:shadow-lg transition-all flex items-center gap-4">
                            <img src="{{ $topRatedDestination->featured_image }}" alt="{{ $topRatedDestination->localized_name }}"
                                 class="w-20 h-20 rounded-xl object-cover shrink-0">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 text-[10px] uppercase tracking-wider font-bold text-[#8B5E3C]">
                                    <span>{{ __('pulse.top_dest') }}</span>
                                    <span class="text-amber-500">&#9733; {{ number_format($topRatedDestination->rating, 1) }}</span>
                                </div>
                                <h3 class="font-bold text-slate-900 truncate mt-0.5 group-hover:text-[#8B5E3C] transition-colors">
                                    {{ $topRatedDestination->localized_name }}
                                </h3>
                                <p class="text-xs text-slate-500 truncate mt-0.5">{{ $topRatedDestination->region }} &middot; {{ $topRatedDestination->formatted_reviews }} {{ __('dest.reviews') }}</p>
                            </div>
                        </a>
                    @endif

                    @if($topRatedCulture)
                        <a href="{{ route('culture.show', $topRatedCulture->slug) }}"
                           class="group bg-white rounded-2xl p-4 border border-slate-200/80 hover:border-[#8B5E3C] hover:shadow-lg transition-all flex items-center gap-4">
                            <img src="{{ $topRatedCulture->featured_image }}" alt="{{ $topRatedCulture->localized_title }}"
                                 class="w-20 h-20 rounded-xl object-cover shrink-0">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 text-[10px] uppercase tracking-wider font-bold text-[#8B5E3C]">
                                    <span>{{ __('pulse.top_culture') }}</span>
                                    <span class="text-amber-500">&#9733; {{ number_format($topRatedCulture->rating, 1) }}</span>
                                </div>
                                <h3 class="font-bold text-slate-900 truncate mt-0.5 group-hover:text-[#8B5E3C] transition-colors">
                                    {{ $topRatedCulture->localized_title }}
                                </h3>
                                <p class="text-xs text-slate-500 truncate mt-0.5">{{ $topRatedCulture->cultural_region }} &middot; {{ $topRatedCulture->formatted_reviews }} {{ __('dest.reviews') }}</p>
                            </div>
                        </a>
                    @endif
                </div>

                {{-- 4-Region Live Weather Bento --}}
                <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                    <template x-for="spot in regions" :key="spot.name">
                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 flex flex-col justify-between hover:border-[#8B5E3C]/50 transition-colors">
                            <div>
                                <div class="text-xs font-bold text-slate-900" x-text="spot.name"></div>
                                <div class="text-[11px] text-slate-500 mt-1" x-text="spot.label"></div>
                            </div>
                            <div class="mt-5 flex items-end justify-between">
                                <div class="text-3xl font-bold text-[#8B5E3C]" x-text="spot.temp + '°'"></div>
                                <div class="text-[10px] font-medium text-slate-400" x-text="spot.wind + ' km/h'"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. RECOMMENDED BALINESE CULTURE & ARTS CAROUSEL (5 Top Rated + Left/Right Controls + View All) --}}
    <section id="culture" class="relative py-20 md:py-28 bg-[#FDFDFD] text-slate-900 overflow-hidden">
        <div class="absolute top-10 left-[-2%] opacity-[0.03] select-none pointer-events-none z-0">
            <span class="text-[15vw] font-black leading-none uppercase italic text-gray-400 block">CULTURE</span>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 w-full">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-[1px] bg-[#8B5E3C]/60"></div>
                        <p class="uppercase tracking-[0.4em] text-[10px] text-[#8B5E3C] font-bold">
                            {{ __('culture.tag') }}
                        </p>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold tracking-tight leading-tight text-[#1A1A1A]">
                        {{ __('culture.title_line1') }} <br>
                        <span class="text-[#8B5E3C] font-light italic text-3xl md:text-4xl">
                            {{ __('culture.title_line2') }}
                        </span>
                    </h2>
                </div>

                {{-- Right side of Head Title: Left/Right Arrows + View All Button --}}
                <div class="flex items-center gap-3 z-20">
                    <button type="button" onclick="scrollCarousel('culture-carousel', -1)"
                            class="w-12 h-12 rounded-full border border-slate-200 bg-white shadow-xs flex items-center justify-center hover:bg-slate-900 hover:text-white transition-all duration-300 cursor-pointer"
                            aria-label="Previous culture">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button type="button" onclick="scrollCarousel('culture-carousel', 1)"
                            class="w-12 h-12 rounded-full bg-[#8B5E3C] flex items-center justify-center text-white hover:bg-[#704A2F] transition-all duration-300 shadow-lg shadow-[#8B5E3C]/20 cursor-pointer"
                            aria-label="Next culture">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                    <a href="{{ route('culture.index') }}"
                       class="ml-2 inline-flex items-center gap-2 px-5 py-3 rounded-full border border-slate-200 hover:border-[#8B5E3C] hover:bg-[#8B5E3C] hover:text-white text-xs font-semibold text-slate-800 transition-all">
                        <span>{{ __('culture.view_all') }} ({{ $totalCultureCount }})</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- Horizontal Carousel (5 Curated Recommended Culture & Arts) --}}
            <div id="culture-carousel" class="flex flex-nowrap overflow-x-auto gap-7 pb-6 snap-x snap-mandatory no-scrollbar scroll-smooth">
                @foreach($cultureItems as $culture)
                    <a href="{{ route('culture.show', $culture->slug) }}"
                       class="carousel-card min-w-[85%] sm:min-w-[48%] lg:min-w-[calc(33.333%-19px)] snap-start group/card block">
                        <div class="flex flex-col space-y-5">
                            <div class="relative overflow-hidden rounded-tr-[68px] rounded-bl-[68px] rounded-tl-2xl rounded-br-2xl aspect-[4/5] bg-gray-100 shadow-lg">
                                @if($culture->featured_image)
                                    <img src="{{ $culture->featured_image }}" alt="{{ $culture->localized_title }}"
                                         class="w-full h-full object-cover group-hover/card:scale-110 transition-transform duration-1000">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/15 to-transparent"></div>

                                <div class="absolute top-5 left-5 right-5 flex items-center justify-between gap-2">
                                    @if($culture->is_recommended)
                                        <span class="px-3 py-1 rounded-full bg-[#8B5E3C] text-white text-[10px] font-bold uppercase tracking-wider shadow-md">
                                            &#9733; {{ __('dest.recommended') }}
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-white/90 text-slate-900 text-[10px] font-semibold uppercase tracking-wider">
                                            {{ $culture->category->name ?? 'Heritage' }}
                                        </span>
                                    @endif

                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-black/60 backdrop-blur-md text-xs font-semibold text-white">
                                        <span class="text-amber-400">&#9733;</span>
                                        <span>{{ number_format($culture->rating ?? 4.8, 1) }}</span>
                                        <span class="text-[10px] text-white/70">({{ $culture->formatted_reviews }})</span>
                                    </span>
                                </div>

                                <div class="absolute bottom-7 left-7 right-6">
                                    <div class="text-[10px] uppercase tracking-[0.2em] text-[#D2A97D] font-semibold mb-1.5">
                                        {{ $culture->cultural_region ?? 'Bali' }}
                                    </div>
                                    <h3 class="text-xl md:text-2xl font-bold tracking-tight text-white leading-tight group-hover/card:text-[#D2A97D] transition-colors">
                                        {{ $culture->localized_title }}
                                    </h3>
                                </div>
                            </div>

                            <div class="px-1 space-y-4">
                                <p class="text-gray-500 text-xs leading-relaxed font-light line-clamp-3">
                                    {{ $culture->localized_short_description }}
                                </p>
                                <div class="inline-flex items-center gap-3 w-fit">
                                    <div class="w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center group-hover/card:bg-[#8B5E3C] group-hover/card:border-[#8B5E3C] transition-all duration-300">
                                        <svg class="w-4 h-4 text-slate-800 group-hover/card:text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10"/></svg>
                                    </div>
                                    <span class="text-[10px] uppercase tracking-[0.25em] font-bold text-slate-800 group-hover/card:text-[#8B5E3C] transition-colors">
                                        {{ __('culture.inquire') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. BALI TRAVEL JOURNAL --}}
    @if($latestArticles->count())
        <section id="journal" class="py-20 bg-[#F8F9FA] border-t border-slate-200/60">
            <div class="max-w-7xl mx-auto px-6 md:px-12">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('journal.tag') }}</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mt-1.5">{{ __('journal.title') }}</h2>
                    </div>
                    <a href="{{ route('journal.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#8B5E3C] hover:text-slate-900 transition-colors">
                        {{ __('journal.view_all') }} &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                    @foreach($latestArticles as $article)
                        <a href="{{ route('journal.show', $article->slug) }}" class="group bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-xs hover:shadow-xl transition-all duration-500 flex flex-col">
                            <div class="aspect-[16/10] overflow-hidden bg-slate-200">
                                @if($article->featured_image)
                                    <img src="{{ $article->featured_image }}" alt="{{ $article->localized_title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                @endif
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="text-[10px] uppercase tracking-[0.2em] text-[#8B5E3C] font-bold mb-2">
                                    {{ $article->category->name ?? 'Journal' }} &middot; {{ $article->reading_time ?? 5 }} {{ __('journal.min_read') }}
                                </div>
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-[#8B5E3C] transition-colors leading-snug">
                                    {{ $article->localized_title }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-2.5 line-clamp-2 leading-relaxed">{{ $article->localized_excerpt }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 8. CONTACT / GET IN TOUCH (Matching kobaligids_dev_web Seamless Overlap into Dark Footer) --}}
    <section id="contact" class="relative z-20 py-24 md:py-32 bg-white rounded-b-[48px] md:rounded-b-[96px] shadow-[0_35px_90px_-20px_rgba(0,0,0,0.08)]" x-data="{ activeBento: 0 }">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <div class="flex flex-col lg:flex-row items-center gap-14 lg:gap-24">
                {{-- Left Visual Composition --}}
                <div class="relative w-full lg:w-1/2">
                    <div class="relative z-10 overflow-hidden rounded-tr-[80px] md:rounded-tr-[110px] rounded-bl-[80px] md:rounded-bl-[110px] rounded-tl-3xl rounded-br-3xl aspect-[4/5] shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&q=80&w=1200"
                             alt="Balinese Culture"
                             class="w-full h-full object-cover scale-105 hover:scale-110 transition-transform duration-1000">
                        <div class="absolute inset-0 bg-[#8B5E3C]/10 mix-blend-multiply"></div>
                    </div>

                    <div class="absolute -bottom-5 -right-2 md:-bottom-7 md:-right-7 z-20 bg-white p-4 md:p-6 shadow-xl rounded-2xl border border-gray-100">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 bg-[#8B5E3C]/10 rounded-full flex items-center justify-center">
                                <span class="text-[#8B5E3C] font-bold text-sm">10+</span>
                            </div>
                            <div>
                                <p class="text-[9px] uppercase tracking-widest text-gray-400 font-bold">{{ __('contact.years') }}</p>
                                <p class="text-xs md:text-sm font-bold text-gray-900">{{ __('contact.expertise') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Content & Interactive Bento --}}
                <div class="w-full lg:w-1/2 space-y-8 text-center lg:text-left">
                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-3">
                            <span class="w-8 h-[1px] bg-[#8B5E3C]"></span>
                            <p class="uppercase tracking-[0.35em] text-[10px] text-[#8B5E3C] font-bold">{{ __('contact.tag') }}</p>
                        </div>

                        <h2 class="text-4xl md:text-6xl font-bold text-gray-900 tracking-tight leading-[1.05]">
                            {{ __('contact.title_line1') }} <br>
                            <span class="text-[#8B5E3C] font-light italic">{{ __('contact.title_line2') }}</span>
                        </h2>

                        <p class="text-gray-500 text-sm md:text-lg font-light leading-relaxed max-w-xl mx-auto lg:mx-0">
                            {{ __('contact.quote') }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3.5 text-left">
                        @foreach([
                            ['title' => __('contact.bento1_title'), 'desc' => __('contact.bento1_desc')],
                            ['title' => __('contact.bento2_title'), 'desc' => __('contact.bento2_desc')],
                            ['title' => __('contact.bento3_title'), 'desc' => __('contact.bento3_desc')],
                            ['title' => __('contact.bento4_title'), 'desc' => __('contact.bento4_desc')],
                        ] as $idx => $bento)
                            <div @click="activeBento = {{ $idx }}"
                                 :class="activeBento === {{ $idx }} ? 'border-[#8B5E3C] bg-[#8B5E3C]/5' : 'border-gray-100 hover:border-[#8B5E3C]/40'"
                                 class="p-4 border rounded-2xl transition-all cursor-pointer">
                                <h4 :class="activeBento === {{ $idx }} ? 'text-[#8B5E3C]' : 'text-gray-900'"
                                    class="font-bold text-sm transition-colors">{{ $bento['title'] }}</h4>
                                <p class="text-[11px] text-gray-400 mt-0.5">{{ $bento['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-6 border-t border-gray-100">
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
                           onclick="trackWhatsApp('contact_section', null)"
                           class="group inline-flex items-center gap-4">
                            <div class="relative">
                                <div class="w-13 h-13 bg-[#25D366] rounded-full flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.641-3.094-1.328-5.109-4.469-5.266-4.672-.156-.203-1.25-1.672-1.25-3.188s.797-2.266 1.078-2.578c.281-.313.609-.391.813-.391.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.406-.469.547-.156.156-.328.328-.141.641.188.313.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.609 1.609.313.156.5.125.688-.078.188-.203.797-.938 1.016-1.25.219-.313.422-.266.703-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
                                </div>
                                <div class="absolute inset-0 border-2 border-[#25D366] rounded-full animate-ping opacity-20"></div>
                            </div>
                            <div class="text-left">
                                <p class="text-[9px] uppercase tracking-[0.25em] text-gray-400 font-bold">{{ __('contact.book_label') }}</p>
                                <p class="text-base font-bold text-gray-900 border-b border-black/10 pb-0.5 group-hover:text-[#8B5E3C] group-hover:border-[#8B5E3C] transition-all">
                                    {{ __('contact.start_conv') }}
                                </p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function scrollCarousel(id, dir) {
            const el = document.getElementById(id);
            if (!el) return;
            const card = el.querySelector('.carousel-card');
            const step = card ? card.offsetWidth + 28 : 360;
            el.scrollBy({ left: dir * step, behavior: 'smooth' });
        }

        function baliWeatherWidget() {
            const labels = {
                clear: @js(__('pulse.clear')),
                partlyCloudy: @js(__('pulse.partly_cloudy')),
                misty: @js(__('pulse.misty')),
                shower: @js(__('pulse.shower')),
                breeze: @js(__('pulse.breeze')),
            };

            return {
                localTime: new Intl.DateTimeFormat('en-GB', {
                    timeZone: 'Asia/Makassar',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                }).format(new Date()),
                regions: [
                    { name: 'Ubud', lat: -8.5069, lon: 115.2625, temp: 27, wind: 9, label: labels.partlyCloudy },
                    { name: 'South Bali', lat: -8.6705, lon: 115.2126, temp: 30, wind: 14, label: labels.breeze },
                    { name: 'Bedugul', lat: -8.2750, lon: 115.1667, temp: 22, wind: 8, label: labels.misty },
                    { name: 'Karangasem', lat: -8.4480, lon: 115.6120, temp: 28, wind: 12, label: labels.clear }
                ],
                weatherLabel(code) {
                    if (code === 0) return labels.clear;
                    if (code <= 3) return labels.partlyCloudy;
                    if (code <= 48) return labels.misty;
                    if (code <= 67) return labels.shower;
                    return labels.breeze;
                },
                async fetchWeather() {
                    await Promise.all(this.regions.map(async (spot) => {
                        try {
                            const res = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${spot.lat}&longitude=${spot.lon}&current=temperature_2m,weather_code,wind_speed_10m`);
                            if (!res.ok) return;
                            const data = await res.json();
                            if (data.current) {
                                spot.temp = Math.round(data.current.temperature_2m);
                                spot.wind = Math.round(data.current.wind_speed_10m);
                                spot.label = this.weatherLabel(data.current.weather_code);
                            }
                        } catch (e) {}
                    }));
                }
            };
        }
    </script>
@endpush
