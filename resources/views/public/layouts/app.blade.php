<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = $siteSettings['general']['site_name'] ?? 'Kobaligids';
        $defaultTitle = $siteSettings['seo']['meta_title'] ?? 'Kobaligids — Authentic Bali Tourism & Cultural Guide';
        $defaultDesc = $siteSettings['seo']['meta_description'] ?? 'Discover authentic Bali destinations, living culture, and private local guiding tailored for international travelers.';
        $metaTitle = trim($__env->yieldContent('meta_title')) ?: $defaultTitle;
        $metaDescription = trim($__env->yieldContent('meta_description')) ?: $defaultDesc;
        $metaImage = trim($__env->yieldContent('meta_image')) ?: ($siteSettings['seo']['og_image'] ?? '/images/ubud-rice-terrace.jpg');
        $canonicalUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
    @endphp

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    {{-- Hreflang Tags --}}
    @foreach(['en', 'nl', 'id', 'fr'] as $langCode)
        <link rel="alternate" hreflang="{{ $langCode }}" href="{{ url()->current() }}?lang={{ $langCode }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if($metaImage)
        <meta property="og:image" content="{{ str_starts_with($metaImage, 'http') ? $metaImage : url($metaImage) }}">
    @endif

    {{-- Editorial Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Leaflet Map CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    @vite(['resources/css/app.css'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @stack('head')
</head>
<body class="bg-[#FAF6F0] text-[#1C1917] font-sans antialiased selection:bg-[#C89B54]/30 selection:text-stone-900"
      x-data="{ mobileMenu: false, searchOpen: false, scrolled: false }"
      @scroll.window="scrolled = window.scrollY > 24">

    @php
        $rawWa = $siteSettings['contact']['whatsapp_number'] ?? '6281234567890';
        $cleanWa = preg_replace('/[^0-9]/', '', $rawWa);
        $headerWaUrl = "https://wa.me/{$cleanWa}?text=" . urlencode('Hello Kobaligids, I would like to ask about exploring Bali.');
    @endphp

    {{-- Editorial Header --}}
    <header class="sticky top-0 z-40 transition-all duration-300"
            :class="scrolled ? 'bg-[#FAF6F0]/95 backdrop-blur-md shadow-xs border-b border-stone-200/70' : 'bg-[#FAF6F0]/85 backdrop-blur-sm border-b border-stone-200/30'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-6">
            {{-- Custom SVG Balinese Emblem Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-full bg-[#1A221C] flex items-center justify-center ring-1 ring-[#C89B54]/40 shadow-xs group-hover:bg-[#9A4D1E] transition-colors duration-300">
                    <svg class="w-5 h-5 text-[#E5C287]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3c2.2 2.4 3.5 4.8 3.5 7.2 0 2.1-1.5 3.8-3.5 3.8s-3.5-1.7-3.5-3.8C8.5 7.8 9.8 5.4 12 3z"/>
                        <path d="M5.5 11.5c2 .3 4 1.6 5 3.5-2.3.5-4.5-.6-5-3.5z"/>
                        <path d="M18.5 11.5c-2 .3-4 1.6-5 3.5 2.3.5 4.5-.6 5-3.5z"/>
                        <path d="M4 18.5h16"/>
                        <path d="M7 21h10"/>
                    </svg>
                </div>
                <div>
                    <span class="font-editorial text-[22px] font-semibold tracking-tight text-stone-900 block leading-none group-hover:text-[#9A4D1E] transition-colors">
                        {{ $siteName }}
                    </span>
                    <span class="text-[9.5px] uppercase tracking-[0.26em] text-stone-500 font-semibold mt-0.5 block">
                        Bali Cultural Guide
                    </span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-8 text-[13px] font-medium tracking-wide text-stone-700">
                @if($headerMenu && $headerMenu->items->count())
                    @foreach($headerMenu->items as $item)
                        <a href="{{ $item->url }}"
                           class="relative py-1 hover:text-[#9A4D1E] transition-colors {{ request()->is(ltrim($item->url, '/')) ? 'text-[#9A4D1E] font-semibold' : '' }}">
                            {{ $item->label }}
                        </a>
                    @endforeach
                @else
                    <a href="{{ route('home') }}" class="hover:text-[#9A4D1E] transition-colors {{ request()->routeIs('home') ? 'text-[#9A4D1E] font-semibold' : '' }}">Home</a>
                    <a href="{{ route('destinations.index') }}" class="hover:text-[#9A4D1E] transition-colors {{ request()->routeIs('destinations.*') ? 'text-[#9A4D1E] font-semibold' : '' }}">Destinations</a>
                    <a href="{{ route('culture.index') }}" class="hover:text-[#9A4D1E] transition-colors {{ request()->routeIs('culture.*') ? 'text-[#9A4D1E] font-semibold' : '' }}">Culture &amp; Arts</a>
                    <a href="{{ route('journal.index') }}" class="hover:text-[#9A4D1E] transition-colors {{ request()->routeIs('journal.*') ? 'text-[#9A4D1E] font-semibold' : '' }}">Journal</a>
                    <a href="{{ route('about') }}" class="hover:text-[#9A4D1E] transition-colors {{ request()->routeIs('about') ? 'text-[#9A4D1E] font-semibold' : '' }}">About</a>
                    <a href="{{ route('contact') }}" class="hover:text-[#9A4D1E] transition-colors {{ request()->routeIs('contact') ? 'text-[#9A4D1E] font-semibold' : '' }}">Contact</a>
                @endif
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center bg-[#EFE9DF] rounded-full p-0.5 text-[11px] font-semibold">
                    @foreach(['en', 'nl', 'id', 'fr'] as $code)
                        <a href="{{ route('lang.switch', $code) }}"
                           class="px-2.5 py-1 rounded-full uppercase transition-all {{ $currentLocale === $code ? 'bg-white text-stone-900 shadow-xs' : 'text-stone-500 hover:text-stone-900' }}">
                            {{ $code }}
                        </a>
                    @endforeach
                </div>

                <button type="button" @click="searchOpen = !searchOpen"
                        class="p-2.5 rounded-full text-stone-600 hover:bg-[#EFE9DF] transition-colors" aria-label="Search">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </button>

                <a href="{{ $headerWaUrl }}" target="_blank" rel="noopener"
                   onclick="trackWhatsApp('header', null)"
                   class="hidden md:inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#1A221C] hover:bg-[#9A4D1E] text-white text-xs font-semibold tracking-wide transition-all duration-300 shadow-xs">
                    <span>WhatsApp Guide</span>
                </a>

                <button type="button" @click="mobileMenu = !mobileMenu"
                        class="lg:hidden p-2 rounded-xl text-stone-700 hover:bg-[#EFE9DF]" aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Expandable Search Bar --}}
        <div x-show="searchOpen" x-transition class="border-t border-stone-200/70 bg-[#FAF6F0] px-4 py-4" style="display:none;">
            <form action="{{ route('search') }}" method="GET" class="max-w-3xl mx-auto flex gap-2.5">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search Bali temples, waterfalls, culture, or travel stories..."
                       class="flex-1 rounded-full border border-stone-300 bg-white px-5 py-2.5 text-sm focus:outline-none focus:border-[#9A4D1E]">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-[#1A221C] text-white text-sm font-medium hover:bg-[#9A4D1E] transition-colors">
                    Search
                </button>
            </form>
        </div>

        {{-- Mobile Drawer --}}
        <div x-show="mobileMenu" x-transition class="lg:hidden border-t border-stone-200 bg-[#FAF6F0] px-6 py-5 space-y-3" style="display:none;">
            <a href="{{ route('home') }}" class="block py-1.5 text-sm font-medium">Home</a>
            <a href="{{ route('destinations.index') }}" class="block py-1.5 text-sm font-medium">Destinations</a>
            <a href="{{ route('culture.index') }}" class="block py-1.5 text-sm font-medium">Culture &amp; Arts</a>
            <a href="{{ route('journal.index') }}" class="block py-1.5 text-sm font-medium">Journal</a>
            <a href="{{ route('about') }}" class="block py-1.5 text-sm font-medium">About</a>
            <a href="{{ route('contact') }}" class="block py-1.5 text-sm font-medium">Contact</a>
            <div class="pt-3 border-t border-stone-200 flex gap-2">
                @foreach(['en', 'nl', 'id', 'fr'] as $code)
                    <a href="{{ route('lang.switch', $code) }}"
                       class="px-3 py-1 rounded-full text-xs uppercase border {{ $currentLocale === $code ? 'bg-[#1A221C] text-white border-[#1A221C]' : 'border-stone-300 text-stone-600' }}">
                        {{ $code }}
                    </a>
                @endforeach
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Luxury Editorial Footer --}}
    <footer class="bg-[#141A15] text-stone-300 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid grid-cols-1 md:grid-cols-12 gap-10">
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center ring-1 ring-[#C89B54]/40">
                        <svg class="w-5 h-5 text-[#E5C287]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3c2.2 2.4 3.5 4.8 3.5 7.2 0 2.1-1.5 3.8-3.5 3.8s-3.5-1.7-3.5-3.8C8.5 7.8 9.8 5.4 12 3z"/>
                            <path d="M5.5 11.5c2 .3 4 1.6 5 3.5-2.3.5-4.5-.6-5-3.5z"/>
                            <path d="M18.5 11.5c-2 .3-4 1.6-5 3.5 2.3.5 4.5-.6 5-3.5z"/>
                            <path d="M4 18.5h16"/>
                            <path d="M7 21h10"/>
                        </svg>
                    </div>
                    <div class="font-editorial text-3xl font-semibold text-white">{{ $siteName }}</div>
                </div>
                <p class="text-sm text-stone-400 max-w-md leading-relaxed">
                    {{ $siteSettings['general']['site_tagline'] ?? 'Curated Bali tourism, living traditions, and personal local guidance for travelers seeking the authentic heart of the Island of the Gods.' }}
                </p>
                <div class="text-xs text-stone-400">
                    {{ $siteSettings['contact']['address'] ?? 'Ubud & Gianyar, Bali, Indonesia' }}
                </div>
            </div>

            <div class="md:col-span-3">
                <h4 class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#E5C287] mb-4">Explore Bali</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('destinations.index') }}" class="hover:text-white transition-colors">Destinations</a></li>
                    <li><a href="{{ route('culture.index') }}" class="hover:text-white transition-colors">Culture &amp; Arts</a></li>
                    <li><a href="{{ route('journal.index') }}" class="hover:text-white transition-colors">Travel Journal</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Your Guide</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact via WhatsApp</a></li>
                </ul>
            </div>

            <div class="md:col-span-4">
                <h4 class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#E5C287] mb-4">Direct Concierge</h4>
                <ul class="space-y-2.5 text-sm">
                    <li>
                        <a href="{{ $headerWaUrl }}" target="_blank" rel="noopener" onclick="trackWhatsApp('footer', null)" class="hover:text-white transition-colors">
                            WhatsApp: {{ $siteSettings['contact']['whatsapp_number'] ?? '+62 812 3456 7890' }}
                        </a>
                    </li>
                    @if(!empty($siteSettings['contact']['email']))
                        <li><a href="mailto:{{ $siteSettings['contact']['email'] }}" class="hover:text-white transition-colors">{{ $siteSettings['contact']['email'] }}</a></li>
                    @endif
                    @if(!empty($siteSettings['social']['instagram']))
                        <li><a href="{{ $siteSettings['social']['instagram'] }}" target="_blank" rel="noopener" class="hover:text-white transition-colors">Instagram</a></li>
                    @endif
                    <li><a href="{{ route('pages.show', 'privacy-policy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-6 text-center text-xs text-stone-500">
            &copy; {{ date('Y') }} {{ $siteName }}. Crafted for mindful travelers in Bali.
        </div>
    </footer>

    {{-- Floating WhatsApp Concierge --}}
    <a href="{{ $headerWaUrl }}" target="_blank" rel="noopener"
       onclick="trackWhatsApp('floating', null)"
       class="fixed bottom-6 right-6 z-40 inline-flex items-center gap-2.5 px-5 py-3 rounded-full bg-emerald-800 hover:bg-emerald-900 text-white shadow-xl transition-all duration-300 hover:scale-105 text-sm font-medium"
       aria-label="Chat via WhatsApp">
        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.641-3.094-1.328-5.109-4.469-5.266-4.672-.156-.203-1.25-1.672-1.25-3.188s.797-2.266 1.078-2.578c.281-.313.609-.391.813-.391.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.406-.469.547-.156.156-.328.328-.141.641.188.313.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.609 1.609.313.156.5.125.688-.078.188-.203.797-.938 1.016-1.25.219-.313.422-.266.703-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
        <span class="hidden sm:inline">Chat on WhatsApp</span>
    </a>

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
