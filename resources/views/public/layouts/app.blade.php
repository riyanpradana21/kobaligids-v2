<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = $siteSettings['general']['site_name'] ?? 'Kobaligids';
        $defaultTitle = $siteSettings['seo']['default_meta_title'] ?? 'Kobaligids — Authentic & Private Bali Travel Guide';
        $defaultDesc = $siteSettings['seo']['default_meta_description'] ?? 'Discover the hidden soul of Bali with Kobaligids. Personalised boutique journeys tailored for travelers.';
        $metaTitle = trim($__env->yieldContent('meta_title')) ?: $defaultTitle;
        $metaDescription = trim($__env->yieldContent('meta_description')) ?: $defaultDesc;
        $metaImage = trim($__env->yieldContent('meta_image')) ?: '/images/ubud-rice-terrace.jpg';
        $canonicalUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
        $isHome = request()->routeIs('home');

        $rawWa = $siteSettings['contact']['whatsapp_number'] ?? '6281338631929';
        $cleanWa = preg_replace('/[^0-9]/', '', $rawWa);
        $localeOptions = [
            'en' => ['short' => 'EN', 'name' => 'English', 'flag' => '🇬🇧'],
            'nl' => ['short' => 'NL', 'name' => 'Nederlands', 'flag' => '🇳🇱'],
            'id' => ['short' => 'ID', 'name' => 'Indonesia', 'flag' => '🇮🇩'],
            'fr' => ['short' => 'FR', 'name' => 'Français', 'flag' => '🇫🇷'],
        ];
        $activeLocaleMeta = $localeOptions[$currentLocale] ?? $localeOptions['en'];
    @endphp

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="#8B5E3C">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    {{-- Brand Favicon & Browser Identity --}}
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">

    @foreach(['en', 'nl', 'id', 'fr'] as $langCode)
        <link rel="alternate" hreflang="{{ $langCode }}" href="{{ url()->current() }}?lang={{ $langCode }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if($metaImage)
        <meta property="og:image" content="{{ str_starts_with($metaImage, 'http') ? $metaImage : url($metaImage) }}">
    @endif

    {{-- Google Fonts: Poppins (primary) + Playfair Display italic accent --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;1,400;1,500&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700;1,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    @stack('head')
</head>
<body class="bg-[#FDFDFD] text-slate-900 font-sans antialiased overflow-x-hidden selection:bg-[#8B5E3C]/20 selection:text-slate-900"
      x-data="{ mobileMenu: false, searchOpen: false, langOpen: false, scrolled: false }"
      @scroll.window="scrolled = window.scrollY > 32">

    {{-- Kobaligids Signature SaaS Navbar --}}
    <nav class="{{ $isHome ? 'fixed top-0' : 'sticky top-0' }} w-full z-50 transition-all duration-500"
         :class="{{ $isHome ? "scrolled ? 'bg-white/90 backdrop-blur-xl py-3 border-b border-gray-100/80 shadow-sm' : 'bg-transparent py-5'" : "'bg-white/95 backdrop-blur-xl py-3.5 border-b border-gray-100 shadow-xs'" }}">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex justify-between items-center gap-4">
            {{-- Signature Compass Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3.5 group shrink-0">
                <div class="relative w-10 h-10 md:w-11 md:h-11 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[#8B5E3C]/20 blur-xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="absolute inset-0 bg-gradient-to-br from-[#8B5E3C] to-[#5D3A1A] rounded-xl md:rounded-2xl rotate-6 group-hover:rotate-[15deg] transition-transform duration-500 shadow-md"></div>
                    <div class="absolute inset-0 bg-white/15 backdrop-blur-md rounded-xl md:rounded-2xl -rotate-6 group-hover:rotate-0 transition-transform duration-500 border border-white/25"></div>
                    <svg class="relative w-5 h-5 text-white group-hover:rotate-45 transition-transform duration-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
                    </svg>
                </div>

                <div class="flex flex-col">
                    <span class="text-xl md:text-2xl font-extrabold tracking-tight leading-none italic transition-colors duration-300"
                          :class="{{ $isHome ? "scrolled ? 'text-slate-900' : 'text-white'" : "'text-slate-900'" }}">
                        Koba<span class="text-[#8B5E3C]">ligids</span>
                    </span>
                    <span class="text-[8px] md:text-[9px] uppercase tracking-[0.35em] font-bold mt-1 transition-colors duration-300"
                          :class="{{ $isHome ? "scrolled ? 'text-slate-400' : 'text-white/65'" : "'text-slate-400'" }}">
                        Netherlands <span class="text-[#8B5E3C]">&times;</span> Bali
                    </span>
                </div>
            </a>

            {{-- Desktop Nav Links --}}
            <ul class="hidden lg:flex items-center gap-1">
                @php
                    $navLinks = [
                        ['label' => __('nav.home'), 'url' => route('home'), 'active' => request()->routeIs('home')],
                        ['label' => __('nav.about'), 'url' => $isHome ? '#about' : route('about'), 'active' => request()->routeIs('about')],
                        ['label' => __('nav.destinations'), 'url' => route('destinations.index'), 'active' => request()->routeIs('destinations.*')],
                        ['label' => __('nav.culture'), 'url' => route('culture.index'), 'active' => request()->routeIs('culture.*')],
                        ['label' => __('nav.journal'), 'url' => route('journal.index'), 'active' => request()->routeIs('journal.*')],
                        ['label' => __('nav.contact'), 'url' => $isHome ? '#contact' : route('contact'), 'active' => request()->routeIs('contact')],
                    ];
                @endphp
                @foreach($navLinks as $link)
                    <li>
                        <a href="{{ $link['url'] }}"
                           class="relative px-3.5 py-2 text-[11px] font-bold uppercase tracking-[0.14em] transition-all duration-300 group/link inline-block {{ $link['active'] ? 'text-[#8B5E3C]' : '' }}"
                           :class="{{ $isHome ? "scrolled ? 'text-slate-600 hover:text-slate-900' : 'text-white/85 hover:text-white'" : "'text-slate-600 hover:text-slate-900'" }}">
                            <span class="relative z-10">{{ $link['label'] }}</span>
                            <span class="absolute bottom-0 left-3.5 right-3.5 h-[2px] bg-[#8B5E3C] transition-transform duration-300 origin-left {{ $link['active'] ? 'scale-x-100' : 'scale-x-0 group-hover/link:scale-x-100' }}"></span>
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- Right Actions: Compact Language Dropdown + Search + CTA --}}
            <div class="flex items-center gap-2.5">
                {{-- Compact Language Dropdown --}}
                <div class="relative" @click.outside="langOpen = false">
                    <button type="button" @click="langOpen = !langOpen"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold border transition-all"
                            :class="{{ $isHome ? "scrolled ? 'border-slate-200 bg-slate-50 text-slate-700 hover:border-[#8B5E3C]' : 'border-white/20 bg-white/10 text-white backdrop-blur-md hover:bg-white/20'" : "'border-slate-200 bg-slate-50 text-slate-700 hover:border-[#8B5E3C]'" }}">
                        <span>{{ $activeLocaleMeta['flag'] }}</span>
                        <span>{{ $activeLocaleMeta['short'] }}</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="langOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
                    </button>

                    <div x-show="langOpen" x-transition
                         class="absolute right-0 mt-2 w-44 rounded-2xl bg-white shadow-xl border border-slate-100 py-1.5 z-50 text-slate-700"
                         style="display:none;">
                        @foreach($localeOptions as $code => $meta)
                            <a href="{{ route('lang.switch', $code) }}"
                               class="flex items-center justify-between px-4 py-2 text-xs font-medium hover:bg-[#8B5E3C]/10 hover:text-[#8B5E3C] transition-colors {{ $currentLocale === $code ? 'bg-[#8B5E3C]/10 text-[#8B5E3C] font-semibold' : '' }}">
                                <span class="flex items-center gap-2">
                                    <span>{{ $meta['flag'] }}</span>
                                    <span>{{ $meta['name'] }}</span>
                                </span>
                                <span class="text-[10px] uppercase tracking-wider opacity-60">{{ $meta['short'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Search Toggle --}}
                <button type="button" @click="searchOpen = !searchOpen"
                        class="p-2 rounded-full transition-colors"
                        :class="{{ $isHome ? "scrolled ? 'text-slate-600 hover:bg-slate-100' : 'text-white/85 hover:bg-white/10'" : "'text-slate-600 hover:bg-slate-100'" }}"
                        aria-label="Search">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </button>

                {{-- Primary CTA --}}
                <a href="{{ route('destinations.index') }}"
                   class="hidden md:inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#8B5E3C] hover:bg-[#704A2F] text-white text-[10px] font-bold uppercase tracking-[0.18em] transition-all duration-300 shadow-lg shadow-[#8B5E3C]/20">
                    <span>{{ __('nav.lets_explore') }}</span>
                </a>

                {{-- Mobile Hamburger --}}
                <button type="button" @click="mobileMenu = !mobileMenu"
                        class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl transition-all"
                        :class="{{ $isHome ? "scrolled ? 'bg-slate-100 text-slate-900' : 'bg-white/10 text-white backdrop-blur-md'" : "'bg-slate-100 text-slate-900'" }}"
                        aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Expandable Search Bar --}}
        <div x-show="searchOpen" x-transition class="border-t border-slate-200/70 bg-white/95 backdrop-blur-xl px-5 py-4 text-slate-900 shadow-md" style="display:none;">
            <form action="{{ route('search') }}" method="GET" class="max-w-3xl mx-auto flex gap-2.5">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('nav.search_placeholder') }}"
                       class="flex-1 rounded-full border border-slate-200 bg-slate-50 px-5 py-2.5 text-sm focus:outline-none focus:border-[#8B5E3C]">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-[#8B5E3C] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#704A2F] transition-colors">
                    {{ __('nav.search_btn') }}
                </button>
            </form>
        </div>

        {{-- Mobile Fullscreen Drawer --}}
        <div x-show="mobileMenu" x-transition
             class="fixed inset-0 h-screen bg-white z-[9999] flex flex-col p-6 lg:hidden text-slate-900"
             style="display:none;">
            <div class="flex justify-between items-center py-3 mb-6 border-b border-slate-100">
                <span class="text-xl font-extrabold tracking-tight italic">Koba<span class="text-[#8B5E3C]">ligids</span></span>
                <button type="button" @click="mobileMenu = false" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="flex flex-col gap-1 flex-1 overflow-y-auto">
                <a href="{{ route('home') }}" @click="mobileMenu = false" class="text-2xl font-bold py-3.5 border-b border-slate-100 flex justify-between items-center hover:text-[#8B5E3C]">{{ __('nav.home') }} <span>&rarr;</span></a>
                <a href="{{ route('destinations.index') }}" @click="mobileMenu = false" class="text-2xl font-bold py-3.5 border-b border-slate-100 flex justify-between items-center hover:text-[#8B5E3C]">{{ __('nav.destinations') }} <span>&rarr;</span></a>
                <a href="{{ route('culture.index') }}" @click="mobileMenu = false" class="text-2xl font-bold py-3.5 border-b border-slate-100 flex justify-between items-center hover:text-[#8B5E3C]">{{ __('nav.culture') }} <span>&rarr;</span></a>
                <a href="{{ route('journal.index') }}" @click="mobileMenu = false" class="text-2xl font-bold py-3.5 border-b border-slate-100 flex justify-between items-center hover:text-[#8B5E3C]">{{ __('nav.journal') }} <span>&rarr;</span></a>
                <a href="{{ route('about') }}" @click="mobileMenu = false" class="text-2xl font-bold py-3.5 border-b border-slate-100 flex justify-between items-center hover:text-[#8B5E3C]">{{ __('nav.about') }} <span>&rarr;</span></a>
                <a href="{{ route('contact') }}" @click="mobileMenu = false" class="text-2xl font-bold py-3.5 border-b border-slate-100 flex justify-between items-center hover:text-[#8B5E3C]">{{ __('nav.contact') }} <span>&rarr;</span></a>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-2">
                @foreach($localeOptions as $code => $meta)
                    <a href="{{ route('lang.switch', $code) }}"
                       class="px-3.5 py-2 rounded-full text-xs font-semibold border {{ $currentLocale === $code ? 'bg-[#8B5E3C] text-white border-[#8B5E3C]' : 'border-slate-200 text-slate-700' }}">
                        {{ $meta['flag'] }} {{ $meta['short'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    {{-- Kobaligids Signature Dark Obsidian Footer --}}
    <footer class="relative w-full bg-[#050505] text-white overflow-hidden border-t border-white/5 {{ $isHome ? '-mt-16 pt-24' : 'mt-20 pt-20' }}">
        <div class="absolute top-2 left-1/2 -translate-x-1/2 opacity-[0.025] select-none pointer-events-none w-full text-center z-0">
            <span class="text-[20vw] font-black leading-none uppercase italic tracking-tighter block">KOBALI</span>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 pb-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                {{-- Brand & Contact --}}
                <div class="lg:col-span-5 space-y-8">
                    <div class="space-y-4">
                        <h2 class="text-3xl md:text-4xl font-bold tracking-tight italic">
                            KOBALI<span class="text-[#8B5E3C] font-light">GIDS</span>
                        </h2>
                        <p class="text-white/60 max-w-sm font-light leading-relaxed text-sm">
                            {{ __('footer.desc') }}
                        </p>
                    </div>

                    <div class="space-y-4 border-l-2 border-[#8B5E3C]/40 pl-5">
                        <div>
                            <p class="text-[10px] text-[#8B5E3C] font-bold tracking-[0.28em] uppercase mb-1">{{ __('footer.location') }}</p>
                            <p class="text-sm text-white/85">{{ $siteSettings['contact']['location_address'] ?? 'Denpasar City, Bali, Indonesia' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-[#8B5E3C] font-bold tracking-[0.28em] uppercase mb-1">{{ __('footer.inquiries') }}</p>
                            <p class="text-sm text-white/85">{{ $siteSettings['contact']['phone_number'] ?? '+62 813-3863-1929' }}</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        @if(!empty($siteSettings['social']['instagram_url']))
                            <a href="{{ $siteSettings['social']['instagram_url'] }}" target="_blank" rel="noopener" aria-label="Instagram"
                               class="w-10 h-10 border border-white/10 rounded-full flex items-center justify-center text-white/60 hover:bg-[#8B5E3C] hover:border-[#8B5E3C] hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="20" x="2" y="2" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                            </a>
                        @endif
                        @if(!empty($siteSettings['social']['facebook_url']))
                            <a href="{{ $siteSettings['social']['facebook_url'] }}" target="_blank" rel="noopener" aria-label="Facebook"
                               class="w-10 h-10 border border-white/10 rounded-full flex items-center justify-center text-white/60 hover:bg-[#8B5E3C] hover:border-[#8B5E3C] hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                            </a>
                        @endif
                        <a href="mailto:{{ $siteSettings['contact']['contact_email'] ?? 'kswastika494@gmail.com' }}" aria-label="Email"
                           class="w-10 h-10 border border-white/10 rounded-full flex items-center justify-center text-white/60 hover:bg-[#8B5E3C] hover:border-[#8B5E3C] hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Navigate & Direct Info --}}
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-10">
                    <div class="space-y-4">
                        <p class="text-[10px] uppercase tracking-[0.35em] text-[#8B5E3C] font-bold">{{ __('footer.navigate') }}</p>
                        <ul class="space-y-3 text-xs text-white/60 font-medium">
                            <li><a href="{{ route('destinations.index') }}" class="hover:text-white transition-colors">{{ __('nav.destinations') }} &rarr;</a></li>
                            <li><a href="{{ route('culture.index') }}" class="hover:text-white transition-colors">{{ __('nav.culture') }} &rarr;</a></li>
                            <li><a href="{{ route('journal.index') }}" class="hover:text-white transition-colors">{{ __('nav.journal') }} &rarr;</a></li>
                            <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">{{ __('nav.about') }} &rarr;</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">{{ __('nav.contact') }} &rarr;</a></li>
                        </ul>
                    </div>

                    <div class="space-y-4">
                        <p class="text-[10px] uppercase tracking-[0.35em] text-[#8B5E3C] font-bold">{{ __('footer.email') }}</p>
                        <a href="mailto:{{ $siteSettings['contact']['contact_email'] ?? 'kswastika494@gmail.com' }}"
                           class="text-sm text-white/90 border-b border-[#8B5E3C]/50 pb-1 inline-block hover:text-[#A67B5B] transition-colors">
                            {{ $siteSettings['contact']['contact_email'] ?? 'kswastika494@gmail.com' }}
                        </a>
                        <div class="pt-4">
                            <p class="text-[10px] uppercase tracking-[0.28em] text-white/40 mb-2">Languages</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($localeOptions as $code => $meta)
                                    <a href="{{ route('lang.switch', $code) }}"
                                       class="px-2.5 py-1 rounded-full text-[11px] border {{ $currentLocale === $code ? 'border-[#8B5E3C] text-[#A67B5B] bg-[#8B5E3C]/10' : 'border-white/15 text-white/50 hover:text-white' }}">
                                        {{ $meta['flag'] }} {{ $meta['short'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 pt-6 border-t border-white/10 flex flex-col sm:flex-row justify-between items-center gap-4 text-[10px] text-white/40 tracking-[0.3em] uppercase">
                <p class="font-bold">&copy; {{ date('Y') }} {{ strtoupper($siteName) }}. {{ __('footer.rights') }}</p>
                <p class="font-semibold text-[#8B5E3C]">{{ __('footer.crafted') }}</p>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp Chat Popover Widget (Icon-only trigger, expands into chat card) --}}
    <div class="fixed bottom-6 right-6 z-50"
         x-data="{
            waOpen: false,
            customMsg: '',
            phone: '{{ $cleanWa }}',
            openWhatsApp() {
                const text = this.customMsg.trim() || @js(__('wa.greeting'));
                if (typeof trackWhatsApp === 'function') {
                    trackWhatsApp('floating_chat_card', null);
                }
                window.open(`https://wa.me/${this.phone}?text=${encodeURIComponent(text)}`, '_blank', 'noopener');
            }
         }">

        {{-- Interactive Chat Card --}}
        <div x-show="waOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 scale-95"
             @click.outside="waOpen = false"
             class="mb-4 w-[330px] sm:w-[360px] rounded-3xl bg-white shadow-2xl border border-slate-200/80 overflow-hidden"
             style="display:none;">
            {{-- Chat Card Header --}}
            <div class="bg-[#075E54] text-white px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <img src="/images/about-guide.jpg" alt="Nyoman Suwastika" class="w-11 h-11 rounded-full object-cover ring-2 ring-white/30">
                        <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-[#25D366] ring-2 ring-[#075E54]"></span>
                    </div>
                    <div>
                        <div class="text-sm font-bold leading-tight">{{ __('wa.header_name') }}</div>
                        <div class="text-[11px] text-emerald-100/90 mt-0.5">{{ __('wa.header_status') }}</div>
                    </div>
                </div>
                <button type="button" @click="waOpen = false" class="p-1.5 rounded-full hover:bg-white/10 text-white/80 hover:text-white transition-colors" aria-label="Close">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Chat Body --}}
            <div class="bg-[#ECE5DD] p-4 space-y-3">
                <div class="bg-white rounded-2xl rounded-tl-sm px-4 py-3 shadow-xs text-xs text-slate-700 leading-relaxed max-w-[90%]">
                    <p>{{ __('wa.greeting') }}</p>
                    <span class="block text-[10px] text-slate-400 text-right mt-1">{{ now()->setTimezone('Asia/Makassar')->format('H:i') }} WITA</span>
                </div>

                {{-- Quick Topic Chips --}}
                <div class="flex flex-wrap gap-1.5 pt-1">
                    @foreach([__('wa.chip1'), __('wa.chip2'), __('wa.chip3')] as $chip)
                        <button type="button"
                                @click="customMsg = @js($chip)"
                                class="px-3 py-1.5 rounded-full bg-white/90 hover:bg-white text-[11px] font-medium text-[#075E54] border border-emerald-700/15 shadow-2xs transition-colors">
                            {{ $chip }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Message Composer & Direct WhatsApp CTA --}}
            <div class="bg-white p-3.5 border-t border-slate-100 space-y-2.5">
                <textarea rows="2" x-model="customMsg"
                          placeholder="{{ __('wa.placeholder') }}"
                          class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:border-[#25D366] resize-none"></textarea>
                <button type="button" @click="openWhatsApp()"
                        class="w-full py-2.5 px-4 rounded-full bg-[#25D366] hover:bg-[#1ebe57] text-white text-xs font-bold flex items-center justify-center gap-2 shadow-md transition-all cursor-pointer">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.641-3.094-1.328-5.109-4.469-5.266-4.672-.156-.203-1.25-1.672-1.25-3.188s.797-2.266 1.078-2.578c.281-.313.609-.391.813-.391.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.406-.469.547-.156.156-.328.328-.141.641.188.313.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.609 1.609.313.156.5.125.688-.078.188-.203.797-.938 1.016-1.25.219-.313.422-.266.703-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
                    <span>{{ __('wa.send_btn') }}</span>
                </button>
            </div>
        </div>

        {{-- Icon-only Circular Trigger Button (NO text label) --}}
        <button type="button" @click="waOpen = !waOpen"
                class="relative w-14 h-14 rounded-full bg-[#25D366] hover:bg-[#1ebe57] text-white shadow-2xl flex items-center justify-center transition-all duration-300 hover:scale-110 ml-auto cursor-pointer"
                aria-label="WhatsApp Chat">
            <span class="absolute inset-0 rounded-full bg-[#25D366] animate-ping opacity-20 pointer-events-none"></span>
            <svg x-show="!waOpen" class="w-7 h-7 fill-current relative z-10" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.641-3.094-1.328-5.109-4.469-5.266-4.672-.156-.203-1.25-1.672-1.25-3.188s.797-2.266 1.078-2.578c.281-.313.609-.391.813-.391.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.406-.469.547-.156.156-.328.328-.141.641.188.313.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.609 1.609.313.156.5.125.688-.078.188-.203.797-.938 1.016-1.25.219-.313.422-.266.703-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
            <svg x-show="waOpen" class="w-6 h-6 relative z-10" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" style="display:none;"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>

    <script>
        function trackWhatsApp(contentType, contentId) {
            fetch('{{ route('analytics.track') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    event_type: 'whatsapp_click',
                    content_type: contentType,
                    content_id: contentId,
                    url: window.location.href
                })
            }).catch(() => {});
        }
    </script>

    @stack('scripts')
</body>
</html>
