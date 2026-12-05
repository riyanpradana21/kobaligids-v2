@extends('public.layouts.app')

@section('content')
    @php
        $hero = $sections['hero'] ?? null;
        $aboutGuide = $sections['about_guide'] ?? null;
        $guideImage = !empty($aboutGuide?->image_url) ? $aboutGuide->image_url : '/images/about-guide.jpg';
        $videoActive = $cultureVideo ? $cultureVideo->is_active : true;
        $videoPoster = $cultureVideo?->image_url ?: '/images/pesta-kesenian-bali-banner.jpg';
        $videoHeading = $cultureVideo?->title ?: __('video.title');
        $videoSub = $cultureVideo?->subtitle ?: __('video.tag');
        $videoDesc = $cultureVideo?->content ?: __('video.subtitle');
        $videoCaption = $cultureVideo?->settings['caption'] ?? __('video.caption');
        $videoTitle = $cultureVideo?->settings['video_title'] ?? $videoHeading;
        $videoPlayLabel = $cultureVideo?->button_text ?: __('video.play');

        $heroSlides = [
            [
                'image' => '/images/pesta-kesenian-bali-banner.jpg',
                'tag' => 'Bali Heritage',
                'title' => __('hero.img_dance'),
                'desc' => __('hero.img_dance_desc'),
            ],
            [
                'image' => '/images/Perang_pandan.jpg',
                'tag' => 'Tenganan Ritual',
                'title' => __('hero.img_ceremony'),
                'desc' => __('hero.img_ceremony_desc'),
            ],
            [
                'image' => '/images/BALI-WOOD-CARVING-AT-MAS-VILLAGE.jpg',
                'tag' => 'Mas Village, Ubud',
                'title' => __('hero.img_craft'),
                'desc' => __('hero.img_craft_desc'),
            ],
            [
                'image' => '/images/alief-priyanto-mvaryZ3NSgo-unsplash.jpg',
                'tag' => 'Uluwatu Cliff',
                'title' => __('hero.img_performance'),
                'desc' => __('hero.img_performance_desc'),
            ],
        ];
    @endphp

    {{-- 1. HERO SECTION: Atmospheric Backdrop + Left Copy + Right Cultural Slideshow with Captions --}}
    <section id="home" class="relative bg-[#0A0A0A] text-white overflow-hidden"
             x-data="{
                active: 0,
                slides: @js($heroSlides),
                timer: null,
                init() {
                    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        this.start();
                    }
                },
                start() {
                    this.stop();
                    this.timer = setInterval(() => { this.next(); }, 4800);
                },
                stop() {
                    if (this.timer) clearInterval(this.timer);
                },
                next() { this.active = (this.active + 1) % this.slides.length; },
                prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length; }
             }"
             @mouseenter="stop()"
             @mouseleave="init()">

        {{-- Atmospheric Synced Cultural Background Layer --}}
        <div class="absolute inset-0 z-0 pointer-events-none">
            <template x-for="(slide, idx) in slides" :key="'bg-' + idx">
                <div x-show="active === idx"
                     x-transition:enter="transition ease-out duration-1000"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-700"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0">
                    <img :src="slide.image" :alt="slide.title"
                         class="w-full h-full object-cover opacity-25 scale-105 blur-[2px]">
                </div>
            </template>
            <div class="absolute inset-0 bg-gradient-to-r from-[#0A0A0A] via-[#0A0A0A]/85 to-[#0A0A0A]/55"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-transparent to-[#0A0A0A]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(139,94,60,0.22),transparent_55%)]"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 pt-28 pb-20 sm:pt-32 sm:pb-24 lg:min-h-[92vh] lg:flex lg:items-center">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center w-full">

                {{-- LEFT: Clean Typography & CTAs --}}
                <div class="lg:col-span-6 space-y-6 text-left">
                    <div class="inline-flex items-center gap-3">
                        <span class="w-8 h-[1px] bg-[#A67B5B]"></span>
                        <span class="uppercase tracking-[0.28em] text-[10px] sm:text-[11px] text-[#D2A97D] font-bold">
                            {{ __('hero.eyebrow') }}
                        </span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-[1.1]">
                        {{ __('hero.headline_main') }}
                        <span class="block text-[#A67B5B] italic font-playfair font-normal text-3xl sm:text-4xl lg:text-[3.25rem] mt-1.5">
                            {{ __('hero.headline_accent') }}
                        </span>
                    </h1>

                    <p class="text-white/80 text-sm sm:text-base leading-relaxed max-w-lg font-light">
                        {{ __('hero.desc') }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="#destinations"
                           class="inline-flex items-center justify-center gap-2.5 bg-[#8B5E3C] text-white px-7 py-3.5 min-h-[46px] rounded-full text-xs font-bold uppercase tracking-[0.16em] transition-all duration-300 hover:bg-white hover:text-[#0A0A0A] shadow-lg">
                            <span>{{ __('hero.cta_primary') }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                        </a>

                        <a href="{{ route('about') }}"
                           class="inline-flex items-center justify-center px-7 py-3.5 min-h-[46px] rounded-full border border-white/25 bg-white/5 hover:bg-white/15 text-white text-xs font-bold uppercase tracking-[0.16em] transition-all duration-300">
                            {{ __('hero.cta_secondary') }}
                        </a>
                    </div>
                </div>

                {{-- RIGHT: Clean Editorial Auto-Sliding Cultural Frame with Descriptive Captions --}}
                <div class="lg:col-span-6">
                    <div id="hero-parallax-stage" class="relative mx-auto max-w-lg lg:max-w-[500px] lg:ml-auto">
                        <div class="hidden sm:block absolute -inset-3 rounded-tr-[72px] rounded-bl-[72px] rounded-tl-3xl rounded-br-3xl border border-[#8B5E3C]/30 -rotate-2 pointer-events-none"></div>

                        <div class="parallax-layer relative aspect-[4/4.7] sm:aspect-[4/4.9] rounded-tr-[56px] sm:rounded-tr-[68px] rounded-bl-[56px] sm:rounded-bl-[68px] rounded-tl-2xl rounded-br-2xl overflow-hidden bg-zinc-900 border border-white/15 shadow-2xl"
                             data-parallax-speed="10">

                            {{-- Slide Progress Indicators --}}
                            <div class="absolute top-5 left-6 right-6 z-20 flex gap-2">
                                <template x-for="(slide, idx) in slides" :key="idx">
                                    <button type="button" @click="active = idx"
                                            class="h-1 flex-1 rounded-full overflow-hidden bg-white/25 cursor-pointer"
                                            :aria-label="'Slide ' + (idx + 1)">
                                        <span class="block h-full bg-[#D2A97D] transition-all duration-500"
                                              :class="active === idx ? 'w-full' : (active > idx ? 'w-full opacity-60' : 'w-0')"></span>
                                    </button>
                                </template>
                            </div>

                            {{-- Slide Photos --}}
                            <template x-for="(slide, idx) in slides" :key="idx">
                                <div x-show="active === idx"
                                     x-transition:enter="transition ease-out duration-700"
                                     x-transition:enter-start="opacity-0 scale-105"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-500"
                                     x-transition:leave-start="opacity-100"
                                     x-transition:leave-end="opacity-0"
                                     class="absolute inset-0">
                                    <img :src="slide.image" :alt="slide.title"
                                         width="600" height="735"
                                         class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/25 to-black/30"></div>
                                </div>
                            </template>

                            {{-- Bottom Caption + Description + Controls --}}
                            <div class="absolute bottom-6 left-6 right-6 z-20 flex items-end justify-between gap-4">
                                <div class="space-y-1.5 max-w-[78%]">
                                    <span class="inline-block px-3 py-1 rounded-full bg-[#8B5E3C] text-[10px] uppercase tracking-widest font-bold text-white"
                                          x-text="slides[active].tag"></span>
                                    <h2 class="text-lg sm:text-xl font-bold text-white leading-snug"
                                        x-text="slides[active].title"></h2>
                                    <p class="text-xs text-white/80 font-light leading-relaxed line-clamp-2"
                                       x-text="slides[active].desc"></p>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    <button type="button" @click="prev()"
                                            class="w-10 h-10 rounded-full bg-black/55 hover:bg-[#8B5E3C] border border-white/20 text-white flex items-center justify-center transition-colors cursor-pointer"
                                            aria-label="Previous slide">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
                                    </button>
                                    <button type="button" @click="next()"
                                            class="w-10 h-10 rounded-full bg-black/55 hover:bg-[#8B5E3C] border border-white/20 text-white flex items-center justify-center transition-colors cursor-pointer"
                                            aria-label="Next slide">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. OUR SERVICES (Soft curved transition from Hero) --}}
    <section id="services" class="relative z-20 bg-[#FDFDFD] rounded-t-[36px] md:rounded-t-[64px] -mt-8 pt-16 pb-16 lg:pt-20 lg:pb-20">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                <div class="max-w-2xl">
                    <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('services.tag') }}</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-1.5 leading-tight">
                        {{ __('services.title_line1') }} <span class="text-[#8B5E3C]">{{ __('services.title_line2') }}</span>
                    </h2>
                </div>
                <p class="text-gray-500 text-sm max-w-md font-light leading-relaxed">
                    {{ __('services.subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="group bg-white border border-slate-100 rounded-3xl p-7 transition-all duration-300 hover:shadow-lg hover:border-[#8B5E3C]/30">
                    <div class="w-11 h-11 flex items-center justify-center rounded-xl bg-[#8B5E3C]/10 text-[#8B5E3C] mb-5 group-hover:bg-[#8B5E3C] group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2 text-gray-900">{{ __('services.card1_title') }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed font-light">{{ __('services.card1_desc') }}</p>
                </div>

                <div class="group bg-white border border-slate-100 rounded-3xl p-7 transition-all duration-300 hover:shadow-lg hover:border-[#8B5E3C]/30">
                    <div class="w-11 h-11 flex items-center justify-center rounded-xl bg-[#8B5E3C]/10 text-[#8B5E3C] mb-5 group-hover:bg-[#8B5E3C] group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2 text-gray-900">{{ __('services.card2_title') }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed font-light">{{ __('services.card2_desc') }}</p>
                </div>

                <div class="group bg-white border border-slate-100 rounded-3xl p-7 transition-all duration-300 hover:shadow-lg hover:border-[#8B5E3C]/30">
                    <div class="w-11 h-11 flex items-center justify-center rounded-xl bg-[#8B5E3C]/10 text-[#8B5E3C] mb-5 group-hover:bg-[#8B5E3C] group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 14h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16"/><path d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9"/><path d="m2 15 6 6"/><path d="M19.5 8.5c.7-.7 1.5-1.6 1.5-2.7A2.73 2.73 0 0 0 16 4a2.78 2.78 0 0 0-5 1.8c0 1.2.8 2 1.5 2.8L16 12Z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold mb-2 text-gray-900">{{ __('services.card3_title') }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed font-light">{{ __('services.card3_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. INSIDE NYOMAN + BIOGRAPHY MODAL --}}
    <section id="about" class="py-16 lg:py-24 bg-[#F8F9FA] rounded-b-[36px] md:rounded-b-[64px] relative z-20" x-data="{ bioOpen: false }">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6 space-y-6 order-2 lg:order-1">
                    <div class="inline-flex items-center gap-3">
                        <div class="w-9 h-9 bg-[#8B5E3C] rounded-xl flex items-center justify-center text-white text-xs font-bold">NS</div>
                        <span class="text-[10px] uppercase tracking-[0.28em] text-[#8B5E3C] font-bold">{{ __('about.guide_tag') }}</span>
                    </div>

                    <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-[#1A1A1A] leading-tight tracking-tight">
                        {{ __('nyoman.title_line1') }} <span class="text-[#8B5E3C]">{{ __('nyoman.title_line2') }}</span>
                    </h2>

                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed max-w-lg font-light">
                        {{ __('nyoman.intro') }}
                    </p>

                    <div class="flex flex-wrap items-center gap-5 pt-1">
                        <button type="button" @click="bioOpen = true"
                                class="inline-flex items-center gap-3 px-6 py-3 min-h-[44px] rounded-full bg-[#0A0A0A] hover:bg-[#8B5E3C] text-white text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer">
                            <span>{{ __('nyoman.read_bio') }}</span>
                        </button>
                        <a href="{{ route('about') }}" class="text-xs font-bold uppercase tracking-wider text-[#8B5E3C] hover:text-slate-900 transition-colors">
                            {{ __('hero.cta_secondary') }} &rarr;
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium text-gray-500 pt-4 border-t border-gray-200">
                        <span class="inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 bg-[#8B5E3C] rounded-full"></span>{{ __('nyoman.badge_local') }}</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 bg-[#8B5E3C] rounded-full"></span>{{ __('nyoman.badge_dutch') }}</span>
                        <a href="mailto:{{ $siteSettings['contact']['contact_email'] ?? 'kswastika494@gmail.com' }}" class="text-[#8B5E3C] hover:underline">
                            {{ $siteSettings['contact']['contact_email'] ?? 'kswastika494@gmail.com' }}
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 order-1 lg:order-2">
                    <div class="relative overflow-hidden rounded-tr-[56px] rounded-bl-[56px] rounded-tl-2xl rounded-br-2xl bg-white shadow-xl max-w-md mx-auto lg:ml-auto aspect-[4/4.6]">
                        <img src="{{ $guideImage }}" alt="Nyoman Suwastika - Personal Bali Guide" loading="lazy"
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/15 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 right-6 z-10">
                            <p class="text-white/95 text-sm leading-relaxed font-light italic">
                                {{ __('nyoman.quote') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Biography Modal --}}
        <div x-show="bioOpen" x-transition.opacity
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 md:p-8 bg-black/65 backdrop-blur-md"
             style="display:none;">
            <div @click.outside="bioOpen = false" class="bg-white w-full max-w-2xl rounded-[2rem] overflow-hidden shadow-2xl relative">
                <button type="button" @click="bioOpen = false"
                        class="absolute top-5 right-5 w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-900 hover:bg-[#8B5E3C] hover:text-white transition-colors z-10 cursor-pointer"
                        aria-label="Close biography">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
                <div class="p-7 md:p-10 max-h-[82vh] overflow-y-auto space-y-5">
                    <div>
                        <h4 class="text-xl font-bold text-slate-900">Nyoman Suwastika</h4>
                        <p class="text-[11px] uppercase tracking-widest text-[#8B5E3C] font-bold mt-0.5">{{ __('nyoman.bio_role') }}</p>
                    </div>
                    <div class="space-y-3.5 text-slate-600 text-sm md:text-base leading-relaxed font-light">
                        <p>{{ __('nyoman.bio_p1') }}</p>
                        <p>{{ __('nyoman.bio_p2') }}</p>
                        <p>{{ __('nyoman.bio_p3') }}</p>
                        <p class="bg-slate-50 p-4 rounded-2xl italic border-l-4 border-[#8B5E3C] text-slate-700">{{ __('nyoman.bio_quote') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. DARK EDITORIAL SUITE: Destinations + Seamless Atmospheric Blend into Culture Video --}}
    <div class="bg-[#0A0A0A] text-white -mt-12 pt-24 relative z-10 overflow-hidden">
        {{-- Subtle Ambient Warm Bronze Glow --}}
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[70vw] h-[360px] bg-[#8B5E3C]/10 blur-[140px] rounded-full pointer-events-none"></div>

        {{-- 4A. RECOMMENDED BALI DESTINATIONS CAROUSEL --}}
        <section id="destinations" class="relative z-10 pt-8 pb-20 lg:pb-28">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-5">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.35em] text-[#D2A97D] font-bold">{{ __('dest.tag') }}</span>
                        <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white mt-1.5">
                            {{ __('dest.title_line1') }} <span class="text-[#A67B5B] font-light italic">{{ __('dest.title_line2') }}</span>
                        </h2>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <button type="button" onclick="scrollCarousel('dest-carousel', -1)"
                                class="w-11 h-11 rounded-full border border-white/15 bg-white/5 flex items-center justify-center hover:bg-white hover:text-black transition-all cursor-pointer"
                                aria-label="Previous destinations">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button type="button" onclick="scrollCarousel('dest-carousel', 1)"
                                class="w-11 h-11 rounded-full bg-[#8B5E3C] flex items-center justify-center text-white hover:bg-[#704A2F] transition-all cursor-pointer"
                                aria-label="Next destinations">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                        </button>
                        <a href="{{ route('destinations.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[44px] rounded-full border border-white/20 hover:bg-[#8B5E3C] hover:border-[#8B5E3C] text-xs font-semibold transition-all">
                            <span>{{ __('dest.view_all') }} ({{ $totalDestinationsCount }})</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

                <div id="dest-carousel" class="flex flex-nowrap overflow-x-auto gap-6 pb-4 snap-x snap-mandatory no-scrollbar scroll-smooth">
                    @foreach($featuredDestinations as $dest)
                        <a href="{{ route('destinations.show', $dest->slug) }}"
                           class="carousel-card min-w-[82%] sm:min-w-[46%] lg:min-w-[calc(33.333%-16px)] snap-start group/card block">
                            <div class="relative overflow-hidden rounded-tr-[48px] rounded-bl-[48px] rounded-tl-2xl rounded-br-2xl aspect-[4/4.7] bg-zinc-900 border border-white/10 mb-4">
                                @if($dest->featured_image)
                                    <img src="{{ $dest->featured_image }}" alt="{{ $dest->localized_name }}" loading="lazy"
                                         class="w-full h-full object-cover group-hover/card:scale-105 transition-transform duration-700 opacity-90">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/15 to-transparent"></div>

                                <div class="absolute top-4 right-4">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-black/65 backdrop-blur-md border border-white/15 text-xs font-semibold text-white">
                                        <span class="text-amber-400">&#9733;</span>
                                        <span>{{ number_format($dest->rating ?? 4.8, 1) }}</span>
                                        <span class="text-[10px] text-white/60">({{ $dest->formatted_reviews }})</span>
                                    </span>
                                </div>

                                <div class="absolute bottom-5 left-5 right-5">
                                    <div class="text-[10px] uppercase tracking-[0.18em] text-[#D2A97D] font-semibold mb-1">
                                        {{ $dest->region ?? 'Bali' }}
                                    </div>
                                    <h3 class="text-xl font-bold text-white leading-tight group-hover/card:text-[#D2A97D] transition-colors">
                                        {{ $dest->localized_name }}
                                    </h3>
                                </div>
                            </div>
                            <p class="text-gray-400 text-xs leading-relaxed font-light line-clamp-2 px-1">
                                {{ $dest->localized_short_description }}
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 4B. FULL-WIDTH AMBIENT VIDEO SHOWCASE (Feathered Top & Bottom — Zero Cut Line!) --}}
        @if($videoActive)
            <section id="culture-video" class="relative w-full text-white overflow-hidden"
                     x-data="{
                        playingFull: false,
                        inView: false,
                        reduced: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                        init() {
                            const obs = new IntersectionObserver((entries) => {
                                if (entries[0].isIntersecting) {
                                    this.inView = true;
                                    obs.disconnect();
                                }
                            }, { rootMargin: '180px' });
                            obs.observe(this.$el);
                        }
                     }">
                <div class="relative w-full min-h-[76vh] lg:min-h-[88vh] flex items-center">
                    {{-- Active Muted Looping Video Background --}}
                    <div x-show="!playingFull" class="absolute inset-0 overflow-hidden bg-[#0A0A0A]">
                        <img src="{{ $videoPoster }}" alt="{{ $videoTitle }}" loading="lazy"
                             class="w-full h-full object-cover opacity-65">

                        <template x-if="inView && !reduced">
                            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                                @if($videoMeta['provider'] === 'mp4' && !empty($videoMeta['ambient_url']))
                                    <video src="{{ $videoMeta['ambient_url'] }}"
                                           poster="{{ $videoPoster }}"
                                           autoplay muted loop playsinline
                                           class="w-full h-full object-cover opacity-80"></video>
                                @elseif(!empty($videoMeta['ambient_url']))
                                    <iframe src="{{ $videoMeta['ambient_url'] }}"
                                            title="{{ $videoTitle }} Background"
                                            loading="lazy"
                                            tabindex="-1"
                                            aria-hidden="true"
                                            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[177.78vh] min-w-full min-h-full h-[56.25vw] border-0 opacity-75 pointer-events-none"
                                            allow="autoplay; encrypted-media"></iframe>
                                @endif
                            </div>
                        </template>

                        {{-- Feathered Atmospheric Mist Top & Bottom (Eliminates Harsh Cut Lines!) --}}
                        <div class="absolute top-0 inset-x-0 h-36 sm:h-48 bg-gradient-to-b from-[#0A0A0A] via-[#0A0A0A]/80 to-transparent pointer-events-none"></div>
                        <div class="absolute bottom-0 inset-x-0 h-36 sm:h-48 bg-gradient-to-t from-[#0A0A0A] via-[#0A0A0A]/80 to-transparent pointer-events-none"></div>
                        <div class="absolute inset-0 bg-gradient-to-r from-[#0A0A0A]/90 via-[#0A0A0A]/45 to-transparent pointer-events-none"></div>
                    </div>

                    {{-- Foreground Editorial Copy & Play Trigger --}}
                    <div x-show="!playingFull" class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 py-24 w-full">
                        <div class="max-w-2xl space-y-5">
                            <div class="inline-flex items-center gap-3">
                                <span class="w-8 h-[1px] bg-[#8B5E3C]"></span>
                                <span class="text-[10px] sm:text-[11px] uppercase tracking-[0.3em] text-[#D2A97D] font-bold">
                                    {{ $videoSub }}
                                </span>
                            </div>

                            <h2 class="text-3xl sm:text-5xl font-bold tracking-tight leading-[1.12]">
                                {{ $videoHeading }}
                            </h2>

                            <p class="text-white/80 text-sm sm:text-base leading-relaxed font-light">
                                {{ $videoDesc }}
                            </p>

                            <div class="flex flex-wrap items-center gap-3.5 pt-2">
                                @if(!empty($videoMeta['embed_url']))
                                    <button type="button" @click="playingFull = true"
                                            class="inline-flex items-center gap-3 px-7 py-3.5 min-h-[46px] rounded-full bg-[#8B5E3C] hover:bg-white hover:text-[#0A0A0A] text-white text-xs font-bold uppercase tracking-[0.16em] transition-all shadow-xl cursor-pointer">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                                        <span>{{ $videoPlayLabel }}</span>
                                    </button>
                                @endif

                                @if(!empty($videoMeta['watch_url']))
                                    <a href="{{ $videoMeta['watch_url'] }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-2 px-6 py-3.5 min-h-[46px] rounded-full border border-white/30 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white text-xs font-bold uppercase tracking-[0.15em] transition-all">
                                        <span>{{ __('video.watch_original') }}</span>
                                        <span>&nearr;</span>
                                    </a>
                                @endif
                            </div>

                            <p class="text-xs text-white/60 italic">{{ $videoCaption }}</p>
                        </div>
                    </div>

                    {{-- Full Interactive Video Player Mode --}}
                    <template x-if="playingFull">
                        <div class="relative z-20 w-full bg-black py-12">
                            <div class="max-w-6xl mx-auto px-4 sm:px-8">
                                <div class="flex items-center justify-between gap-4 mb-4">
                                    <span class="text-xs sm:text-sm font-semibold text-white/90 truncate">{{ $videoTitle }}</span>
                                    <button type="button" @click="playingFull = false"
                                            class="px-4 py-1.5 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs font-bold cursor-pointer">
                                        &times; Close
                                    </button>
                                </div>
                                <div class="relative w-full aspect-video rounded-2xl overflow-hidden bg-zinc-900 border border-white/10 shadow-2xl">
                                    @if($videoMeta['provider'] === 'mp4')
                                        <video src="{{ $videoMeta['embed_url'] }}" poster="{{ $videoPoster }}" controls playsinline class="w-full h-full object-cover">
                                            {{ __('video.fallback') }}
                                        </video>
                                    @elseif(!empty($videoMeta['embed_url']))
                                        <iframe src="{{ $videoMeta['embed_url'] }}"
                                                title="{{ $videoTitle }}"
                                                loading="lazy"
                                                class="w-full h-full border-0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </section>
        @endif
    </div>

    {{-- 5. BALINESE CULTURE & ARTS CAROUSEL (Curved Soft Lift Transition from Video) --}}
    <section id="culture" class="relative z-20 bg-[#FDFDFD] text-slate-900 rounded-t-[36px] md:rounded-t-[64px] -mt-10 pt-20 pb-16 lg:pt-24 lg:pb-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-5">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.35em] text-[#8B5E3C] font-bold">{{ __('culture.tag') }}</span>
                    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-[#1A1A1A] mt-1.5">
                        {{ __('culture.title_line1') }} <span class="text-[#8B5E3C] font-light italic">{{ __('culture.title_line2') }}</span>
                    </h2>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="button" onclick="scrollCarousel('culture-carousel', -1)"
                            class="w-11 h-11 rounded-full border border-slate-200 bg-white flex items-center justify-center hover:bg-slate-900 hover:text-white transition-all cursor-pointer"
                            aria-label="Previous culture">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button type="button" onclick="scrollCarousel('culture-carousel', 1)"
                            class="w-11 h-11 rounded-full bg-[#8B5E3C] flex items-center justify-center text-white hover:bg-[#704A2F] transition-all cursor-pointer"
                            aria-label="Next culture">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                    <a href="{{ route('culture.index') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[44px] rounded-full border border-slate-200 hover:bg-[#8B5E3C] hover:border-[#8B5E3C] hover:text-white text-xs font-semibold text-slate-800 transition-all">
                        <span>{{ __('culture.view_all') }} ({{ $totalCultureCount }})</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <div id="culture-carousel" class="flex flex-nowrap overflow-x-auto gap-6 pb-4 snap-x snap-mandatory no-scrollbar scroll-smooth">
                @foreach($cultureItems as $culture)
                    <a href="{{ route('culture.show', $culture->slug) }}"
                       class="carousel-card min-w-[82%] sm:min-w-[46%] lg:min-w-[calc(33.333%-16px)] snap-start group/card block">
                        <div class="relative overflow-hidden rounded-tr-[48px] rounded-bl-[48px] rounded-tl-2xl rounded-br-2xl aspect-[4/4.7] bg-gray-100 shadow-md mb-4">
                            @if($culture->featured_image)
                                <img src="{{ $culture->featured_image }}" alt="{{ $culture->localized_title }}" loading="lazy"
                                     class="w-full h-full object-cover group-hover/card:scale-105 transition-transform duration-700">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"></div>

                            <div class="absolute top-4 right-4">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-black/60 backdrop-blur-md text-xs font-semibold text-white">
                                    <span class="text-amber-400">&#9733;</span>
                                    <span>{{ number_format($culture->rating ?? 4.8, 1) }}</span>
                                    <span class="text-[10px] text-white/70">({{ $culture->formatted_reviews }})</span>
                                </span>
                            </div>

                            <div class="absolute bottom-5 left-5 right-5">
                                <div class="text-[10px] uppercase tracking-[0.18em] text-[#D2A97D] font-semibold mb-1">
                                    {{ $culture->cultural_region ?? 'Bali' }}
                                </div>
                                <h3 class="text-xl font-bold text-white leading-tight group-hover/card:text-[#D2A97D] transition-colors">
                                    {{ $culture->localized_title }}
                                </h3>
                            </div>
                        </div>
                        <p class="text-gray-500 text-xs leading-relaxed font-light line-clamp-2 px-1">
                            {{ $culture->localized_short_description }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. COMPACT LIVE BALI WEATHER STRIP --}}
    <section class="bg-[#F8F9FA] border-y border-slate-200/70 py-10" x-data="baliWeatherWidget()" x-init="fetchWeather()">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-1">
                <span class="text-[10px] uppercase tracking-[0.28em] text-[#8B5E3C] font-bold">{{ __('pulse.tag') }}</span>
                <div class="flex items-center gap-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-sm font-bold text-slate-900" x-text="'{{ __('pulse.local_time') }}: ' + localTime"></span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 flex-1 lg:max-w-3xl">
                <template x-for="spot in regions" :key="spot.name">
                    <div class="bg-white rounded-2xl px-4 py-3 border border-slate-200/80 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-900 truncate" x-text="spot.name"></div>
                            <div class="text-[11px] text-slate-500 truncate" x-text="spot.label"></div>
                        </div>
                        <div class="text-xl font-bold text-[#8B5E3C] shrink-0" x-text="spot.temp + '°'"></div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- 7. BALI TRAVEL JOURNAL --}}
    @if($latestArticles->count())
        <section id="journal" class="py-16 lg:py-20 bg-[#FDFDFD]">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('journal.tag') }}</span>
                        <h2 class="text-3xl font-bold text-slate-900 mt-1">{{ __('journal.title') }}</h2>
                    </div>
                    <a href="{{ route('journal.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#8B5E3C] hover:text-slate-900 transition-colors">
                        {{ __('journal.view_all') }} &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($latestArticles as $article)
                        <a href="{{ route('journal.show', $article->slug) }}" class="group bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-xs hover:shadow-lg transition-all flex flex-col">
                            <div class="aspect-[16/10] overflow-hidden bg-slate-200">
                                @if($article->featured_image)
                                    <img src="{{ $article->featured_image }}" alt="{{ $article->localized_title }}" loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                @endif
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="text-[10px] uppercase tracking-[0.2em] text-[#8B5E3C] font-bold mb-2">
                                    {{ $article->category->name ?? 'Journal' }} &middot; {{ $article->reading_time ?? 5 }} {{ __('journal.min_read') }}
                                </div>
                                <h3 class="text-base font-bold text-slate-900 group-hover:text-[#8B5E3C] transition-colors leading-snug">
                                    {{ $article->localized_title }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">{{ $article->localized_excerpt }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 8. CONTACT / GET IN TOUCH --}}
    <section id="contact" class="relative z-20 py-16 lg:py-24 bg-[#F8F9FA] rounded-b-[40px] md:rounded-b-[88px] shadow-[0_30px_80px_-20px_rgba(0,0,0,0.08)]" x-data="{ activeBento: 0 }">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
                <div class="lg:col-span-5">
                    <div class="relative overflow-hidden rounded-tr-[60px] rounded-bl-[60px] rounded-tl-2xl rounded-br-2xl aspect-[4/4.6] shadow-xl max-w-md mx-auto">
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&q=80&w=1200"
                             alt="Balinese Culture" loading="lazy"
                             class="w-full h-full object-cover">
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('contact.tag') }}</span>
                        <h2 class="text-3xl sm:text-5xl font-bold text-gray-900 tracking-tight leading-tight mt-1.5">
                            {{ __('contact.title_line1') }} <span class="text-[#8B5E3C] font-light italic">{{ __('contact.title_line2') }}</span>
                        </h2>
                        <p class="text-gray-500 text-sm sm:text-base font-light leading-relaxed max-w-xl mx-auto lg:mx-0 mt-3">
                            {{ __('contact.quote') }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-left">
                        @foreach([
                            ['title' => __('contact.bento1_title'), 'desc' => __('contact.bento1_desc')],
                            ['title' => __('contact.bento2_title'), 'desc' => __('contact.bento2_desc')],
                            ['title' => __('contact.bento3_title'), 'desc' => __('contact.bento3_desc')],
                            ['title' => __('contact.bento4_title'), 'desc' => __('contact.bento4_desc')],
                        ] as $idx => $bento)
                            <div @click="activeBento = {{ $idx }}"
                                 :class="activeBento === {{ $idx }} ? 'border-[#8B5E3C] bg-white shadow-xs' : 'border-slate-200/80 bg-white/60 hover:border-[#8B5E3C]/40'"
                                 class="p-3.5 border rounded-2xl transition-all cursor-pointer">
                                <h4 :class="activeBento === {{ $idx }} ? 'text-[#8B5E3C]' : 'text-gray-900'"
                                    class="font-bold text-xs sm:text-sm">{{ $bento['title'] }}</h4>
                                <p class="text-[11px] text-gray-400 mt-0.5">{{ $bento['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-4">
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                           onclick="trackWhatsApp('contact_section', null)"
                           class="inline-flex items-center gap-3 px-7 py-3.5 min-h-[46px] rounded-full bg-[#25D366] hover:bg-[#1ebe57] text-white text-xs font-bold uppercase tracking-wider shadow-md transition-all">
                            <span>{{ __('contact.start_conv') }}</span>
                        </a>
                        <a href="{{ route('contact') }}"
                           class="inline-flex items-center gap-2 px-6 py-3.5 min-h-[46px] rounded-full border border-slate-300 hover:border-[#8B5E3C] text-slate-700 hover:text-[#8B5E3C] text-xs font-bold uppercase tracking-wider transition-all">
                            <span>{{ __('nav.contact') }}</span>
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
            const step = card ? card.offsetWidth + 24 : 360;
            el.scrollBy({ left: dir * step, behavior: 'smooth' });
        }

        (function initHeroParallax() {
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const stage = document.getElementById('hero-parallax-stage');
            if (reduced || !stage) return;

            const layers = stage.querySelectorAll('.parallax-layer');
            if (!layers.length) return;

            let ticking = false;
            let pointerX = 0;
            let pointerY = 0;

            function applyTransforms() {
                ticking = false;
                if (window.innerWidth < 1024) {
                    layers.forEach((el) => { el.style.transform = ''; });
                    return;
                }
                const scrollFactor = Math.min(window.scrollY / 600, 1);
                layers.forEach((el) => {
                    const speed = parseFloat(el.dataset.parallaxSpeed || '0');
                    const y = (scrollFactor * speed) + (pointerY * (speed * 0.3));
                    const x = pointerX * (speed * 0.25);
                    el.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0)`;
                });
            }

            window.addEventListener('scroll', () => {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(applyTransforms);
                }
            }, { passive: true });

            stage.addEventListener('mousemove', (e) => {
                if (window.innerWidth < 1024) return;
                const rect = stage.getBoundingClientRect();
                pointerX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
                pointerY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(applyTransforms);
                }
            }, { passive: true });

            stage.addEventListener('mouseleave', () => {
                pointerX = 0;
                pointerY = 0;
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(applyTransforms);
                }
            });
        })();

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
