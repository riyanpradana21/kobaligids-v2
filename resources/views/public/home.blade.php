@extends('public.layouts.app')

@section('content')
    @php
        $hero = $sections['hero'] ?? null;
        $aboutGuide = $sections['about_guide'] ?? null;
        $cta = $sections['contact_cta'] ?? null;
        $heroImage = !empty($hero?->image_url) ? $hero->image_url : '/images/ubud-rice-terrace.jpg';
        $guideImage = !empty($aboutGuide?->image_url) ? $aboutGuide->image_url : '/images/about-guide.jpg';
    @endphp

    {{-- Full‑Bleed Hero – Yoitrans style --}}
    <section class="relative overflow-hidden bg-cover bg-center min-h-[78vh] flex items-center text-white"
        style="background-image: url('{{ $heroImage ?? '/images/yoitrans-hero.jpg' }}');">

        <div class="absolute inset-0 bg-gradient-to-t from-[#000000]/70 via-[#000000]/30 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#0d0d0d]/70 via-[#0d0d0d]/30 to-transparent"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 w-full">
            <div class="max-w-2xl">
                <span
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[11px] uppercase tracking-[0.26em] text-[#E5C287] font-semibold mb-6 animate-fade-up">
                    {{ $hero->subtitle ?? 'Authentic Bali Cultural & Travel Guide' }}
                </span>

                <h1
                    class="font-playfair text-5xl sm:text-6xl lg:text-[4.8rem] font-bold leading-tight tracking-tight mb-6 animate-fade-up-delay-1">
                    {{ $hero->title ?? 'Discover the Soul of Bali Beyond the Usual Trails' }}
                </h1>

                <p class="text-base sm:text-lg text-stone-200/95 leading-relaxed max-w-xl mb-9 animate-fade-up-delay-2">
                    {{ $hero->content ?? 'Explore sacred temples, terraced valleys, living arts, and genuine Balinese hospitality with personal local guidance tailored for international travelers.' }}
                </p>

                <div class="flex flex-wrap gap-4 animate-fade-up-delay-2">
                    <a href="{{ $hero->button_url ?? route('destinations.index') }}"
                        class="px-7 py-3.5 rounded-full bg-transparent border border-[#E5C287] text-[#E5C287] font-semibold hover:bg-[#E5C287]/10 transition">
                        {{ $hero->button_text ?? 'Explore Destinations' }}
                    </a>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
                        class="px-7 py-3.5 rounded-full bg-white/10 backdrop-blur-md border border-white/30 text-white font-semibold hover:bg-white/20 transition">
                        Ask Local Guide on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Live Bali Weather Strip (Between Hero & Destinations) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10" x-data="baliWeatherWidget()" x-init="fetchWeather()">
        <div
            class="rounded-3xl bg-[#F2ECE1] border border-stone-200/80 px-6 py-5 sm:px-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#1A221C] text-[#E5C287] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="4" />
                        <path
                            d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                    </svg>
                </div>
                <div>
                    <div class="text-[11px] uppercase tracking-[0.22em] text-[#9A4D1E] font-semibold">Live Island Conditions
                    </div>
                    <div class="font-editorial text-2xl font-semibold text-stone-900">Today’s Weather in Bali</div>
                    <div class="text-xs text-stone-500 mt-0.5" x-text="'Local Time (WITA): ' + localTime"></div>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 flex-1 lg:max-w-3xl">
                <template x-for="spot in regions" :key="spot.name">
                    <div
                        class="bg-white/85 backdrop-blur-xs rounded-2xl px-4 py-3 border border-stone-200/60 flex items-center justify-between">
                        <div>
                            <div class="text-xs font-semibold text-stone-900" x-text="spot.name"></div>
                            <div class="text-[11px] text-stone-500 mt-0.5" x-text="spot.label"></div>
                        </div>
                        <div class="text-right">
                            <div class="font-editorial text-2xl font-semibold text-[#1A221C]" x-text="spot.temp + '°'">
                            </div>
                            <div class="text-[10px] text-stone-400" x-text="spot.wind + ' km/h'"></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- Curated Destinations (Editorial Gallery Cards) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
            <div>
                <span class="text-xs uppercase tracking-[0.24em] text-[#9A4D1E] font-semibold">Curated Places</span>
                <h2 class="font-editorial text-4xl sm:text-5xl font-semibold text-stone-900 mt-2">
                    Iconic &amp; Hidden Bali Destinations
                </h2>
            </div>
            <a href="{{ route('destinations.index') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-[#9A4D1E] hover:text-stone-900 transition-colors">
                <span>View all destinations</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
            @foreach ($featuredDestinations as $dest)
                <a href="{{ route('destinations.show', $dest->slug) }}" class="group block">
                    <div class="relative aspect-[4/5] rounded-[1.75rem] overflow-hidden bg-stone-200 mb-5 shadow-xs">
                        @if ($dest->featured_image)
                            <img src="{{ $dest->featured_image }}" alt="{{ $dest->localized_name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                        @endif
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/10 to-transparent opacity-80 group-hover:opacity-90 transition-opacity">
                        </div>
                        <span
                            class="absolute top-5 left-5 px-3.5 py-1 rounded-full bg-[#FAF6F0]/90 backdrop-blur-xs text-[10px] font-semibold uppercase tracking-[0.18em] text-stone-900">
                            {{ $dest->region ?? 'Bali' }}
                        </span>
                        <div class="absolute bottom-5 left-5 right-5 text-white">
                            @if ($dest->category)
                                <div class="text-[10px] uppercase tracking-[0.2em] text-[#E5C287] font-semibold mb-1">
                                    {{ $dest->category->name }}
                                </div>
                            @endif
                            <h3
                                class="font-editorial text-3xl font-semibold leading-tight group-hover:text-[#E5C287] transition-colors">
                                {{ $dest->localized_name }}
                            </h3>
                        </div>
                    </div>
                    <p class="text-sm text-stone-600 line-clamp-2 leading-relaxed px-1">
                        {{ $dest->localized_short_description }}
                    </p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Interactive Bali Map --}}
    @if ($mapDestinations->count())
        <section class="bg-[#F2ECE1] border-y border-stone-200/80 py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-8 max-w-2xl">
                    <span class="text-xs uppercase tracking-[0.24em] text-[#9A4D1E] font-semibold">Interactive Island
                        Map</span>
                    <h2 class="font-editorial text-4xl font-semibold text-stone-900 mt-2">
                        Explore Bali by Region
                    </h2>
                    <p class="text-sm text-stone-600 mt-2">
                        Click any marker across Ubud, Karangasem, Tabanan, and South Bali to preview the destination.
                    </p>
                </div>
                <div id="bali-home-map"
                    class="w-full h-[460px] rounded-[1.75rem] border border-stone-300/70 shadow-sm z-10 overflow-hidden">
                </div>
            </div>
        </section>
    @endif

    {{-- Culture & Living Arts --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
            <div>
                <span class="text-xs uppercase tracking-[0.24em] text-[#9A4D1E] font-semibold">Living Heritage</span>
                <h2 class="font-editorial text-4xl sm:text-5xl font-semibold text-stone-900 mt-2">
                    Balinese Culture &amp; Arts
                </h2>
            </div>
            <a href="{{ route('culture.index') }}"
                class="text-sm font-semibold text-[#9A4D1E] hover:text-stone-900 transition-colors">
                Explore all traditions &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-7">
            @foreach ($cultureItems as $culture)
                <a href="{{ route('culture.show', $culture->slug) }}" class="group block">
                    <div class="aspect-[3/4] rounded-[1.5rem] bg-stone-200 overflow-hidden mb-4">
                        @if ($culture->featured_image)
                            <img src="{{ $culture->featured_image }}" alt="{{ $culture->localized_title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                        @endif
                    </div>
                    <span class="text-[10.5px] uppercase tracking-[0.2em] text-[#9A4D1E] font-semibold">
                        {{ $culture->category->name ?? 'Tradition' }}
                    </span>
                    <h3
                        class="font-editorial text-2xl font-semibold text-stone-900 mt-1 group-hover:text-[#9A4D1E] transition-colors">
                        {{ $culture->localized_title }}
                    </h3>
                    <p class="text-xs text-stone-600 mt-2 line-clamp-2 leading-relaxed">
                        {{ $culture->localized_short_description }}
                    </p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Meet Your Local Guide (Inside Nyoman) with the 3 Guiding Pillars --}}
    <section class="bg-[#1A221C] text-stone-100 py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5">
                <div class="aspect-[4/5] rounded-[2rem] overflow-hidden bg-stone-800 shadow-2xl ring-1 ring-white/10">
                    <img src="{{ $guideImage }}" alt="{{ $aboutGuide->title ?? 'Nyoman — Your Balinese Guide' }}"
                        class="w-full h-full object-cover">
                </div>
            </div>
            <div class="lg:col-span-7 space-y-7">
                <div>
                    <span class="text-xs uppercase tracking-[0.26em] text-[#E5C287] font-semibold">
                        {{ $aboutGuide->subtitle ?? 'Personal Local Guidance' }}
                    </span>
                    <h2 class="font-editorial text-4xl sm:text-5xl font-semibold leading-tight mt-2">
                        {{ $aboutGuide->title ?? 'Experience Bali Through Local Eyes' }}
                    </h2>
                    <p class="text-stone-300 leading-relaxed text-base sm:text-lg mt-4">
                        {{ $aboutGuide->content ?? 'With years of guiding travelers from the Netherlands, Belgium, and across Europe, we share Bali respectfully—connecting you with quiet villages, sacred ceremonies, and authentic stories.' }}
                    </p>
                </div>

                {{-- 3 Guiding Pillars Placed Inside Nyoman Section --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-4 border-t border-white/10">
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                        <div class="text-[11px] uppercase tracking-[0.2em] text-[#E5C287] font-semibold">Personal &amp;
                            Local</div>
                        <p class="text-xs text-stone-300 mt-2 leading-relaxed">
                            Guided by Balinese locals fluent in English, Dutch, Indonesian, and French.
                        </p>
                    </div>
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                        <div class="text-[11px] uppercase tracking-[0.2em] text-[#E5C287] font-semibold">Cultural Respect
                        </div>
                        <p class="text-xs text-stone-300 mt-2 leading-relaxed">
                            Mindful visits to sacred water temples, artisan villages, and hidden nature.
                        </p>
                    </div>
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                        <div class="text-[11px] uppercase tracking-[0.2em] text-[#E5C287] font-semibold">Direct
                            Conversation</div>
                        <p class="text-xs text-stone-300 mt-2 leading-relaxed">
                            No automated bookings—talk directly with your guide via WhatsApp.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
                        onclick="trackWhatsApp('guide_section', null)"
                        class="px-7 py-3.5 rounded-full bg-[#9A4D1E] hover:bg-[#7F3E17] text-white text-sm font-semibold transition-all duration-300">
                        Message on WhatsApp
                    </a>
                    <a href="{{ route('about') }}"
                        class="px-7 py-3.5 rounded-full border border-stone-500 hover:border-white text-sm font-semibold transition-colors">
                        Read Our Story
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Travel Journal --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
            <div>
                <span class="text-xs uppercase tracking-[0.24em] text-[#9A4D1E] font-semibold">Editorial Stories</span>
                <h2 class="font-editorial text-4xl sm:text-5xl font-semibold text-stone-900 mt-2">
                    From the Bali Journal
                </h2>
            </div>
            <a href="{{ route('journal.index') }}"
                class="text-sm font-semibold text-[#9A4D1E] hover:text-stone-900 transition-colors">
                Read all stories &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($latestArticles as $article)
                <a href="{{ route('journal.show', $article->slug) }}" class="group block">
                    <div class="aspect-[16/10] rounded-[1.5rem] overflow-hidden bg-stone-200 mb-5">
                        @if ($article->featured_image)
                            <img src="{{ $article->featured_image }}" alt="{{ $article->localized_title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                        @endif
                    </div>
                    <div class="text-[11px] uppercase tracking-[0.18em] text-stone-500 font-medium mb-2">
                        {{ $article->category->name ?? 'Journal' }} &middot; {{ $article->reading_time ?? 5 }} min read
                    </div>
                    <h3
                        class="font-editorial text-2xl font-semibold text-stone-900 group-hover:text-[#9A4D1E] transition-colors">
                        {{ $article->localized_title }}
                    </h3>
                    <p class="text-sm text-stone-600 mt-2 line-clamp-2 leading-relaxed">{{ $article->localized_excerpt }}
                    </p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Final WhatsApp CTA --}}
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-[2.25rem] bg-[#F2ECE1] border border-stone-300/60 p-10 sm:p-16 text-center">
            <span class="text-xs uppercase tracking-[0.24em] text-[#9A4D1E] font-semibold">Personal Inquiry</span>
            <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-stone-900 mt-2">
                {{ $cta->title ?? 'Planning Your Journey to Bali?' }}
            </h2>
            <p class="text-stone-600 mt-4 max-w-xl mx-auto text-sm sm:text-base leading-relaxed">
                {{ $cta->content ?? 'Have questions about destinations, cultural etiquette, or local guidance? Reach out directly via WhatsApp for a personal conversation.' }}
            </p>
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" onclick="trackWhatsApp('bottom_cta', null)"
                class="mt-8 inline-flex items-center gap-2 px-8 py-4 rounded-full bg-[#1A221C] hover:bg-[#9A4D1E] text-white text-sm font-semibold transition-all duration-300 shadow-md hover:-translate-y-0.5">
                Chat Directly on WhatsApp
            </a>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function baliWeatherWidget() {
            return {
                localTime: new Intl.DateTimeFormat('en-GB', {
                    timeZone: 'Asia/Makassar',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                }).format(new Date()),
                regions: [{
                        name: 'Ubud',
                        lat: -8.5069,
                        lon: 115.2625,
                        temp: 27,
                        wind: 9,
                        label: 'Warm & Lush'
                    },
                    {
                        name: 'South Bali',
                        lat: -8.6705,
                        lon: 115.2126,
                        temp: 30,
                        wind: 14,
                        label: 'Coastal Breeze'
                    },
                    {
                        name: 'Bedugul',
                        lat: -8.2750,
                        lon: 115.1667,
                        temp: 22,
                        wind: 8,
                        label: 'Cool Highlands'
                    },
                    {
                        name: 'Karangasem',
                        lat: -8.4480,
                        lon: 115.6120,
                        temp: 28,
                        wind: 12,
                        label: 'Sunny Skies'
                    }
                ],
                weatherLabel(code) {
                    if (code === 0) return 'Clear Sky';
                    if (code <= 3) return 'Partly Cloudy';
                    if (code <= 48) return 'Misty';
                    if (code <= 67) return 'Tropical Shower';
                    return 'Warm Breeze';
                },
                async fetchWeather() {
                    await Promise.all(this.regions.map(async (spot) => {
                        try {
                            const res = await fetch(
                                `https://api.open-meteo.com/v1/forecast?latitude=${spot.lat}&longitude=${spot.lon}&current=temperature_2m,weather_code,wind_speed_10m`
                                );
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

    @if ($mapDestinations->count())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const map = L.map('bali-home-map').setView([-8.4095, 115.1889], 10);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                const spots = @json($mapDestinations);
                spots.forEach((spot) => {
                    if (spot.latitude && spot.longitude) {
                        L.marker([spot.latitude, spot.longitude])
                            .addTo(map)
                            .bindPopup(`
                        <div style="min-width:190px;font-family:'Plus Jakarta Sans',sans-serif">
                            <strong style="font-size:14px;color:#1c1917">${spot.name}</strong><br>
                            <small style="color:#78716c">${spot.region || 'Bali'}</small><br>
                            <a href="/destinations/${spot.slug}" style="color:#9A4D1E;font-weight:600;display:inline-block;margin-top:6px;text-decoration:none">Explore &rarr;</a>
                        </div>
                    `);
                    }
                });
            });
        </script>
    @endif
@endpush
