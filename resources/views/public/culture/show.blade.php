@extends('public.layouts.app')

@section('meta_title', $item->seo?->meta_title ?: ($item->localized_title . ' — Kobaligids'))
@section('meta_description', $item->seo?->meta_description ?: $item->localized_short_description)
@section('meta_image', $item->featured_image)

@section('content')
@php
    $loc = $item->localized_location_details;
    $ev = $item->localized_event_details;
    $highlights = $ev['highlights'] ?? [];
    $tips = $ev['visitor_tips'] ?? [];
@endphp

<article class="bg-[#FDFDFD] pb-20">
    {{-- Hero Banner --}}
    <section class="relative bg-[#0A0A0A] text-white py-14 md:py-20 overflow-hidden">
        @if($item->featured_image)
            <img src="{{ $item->featured_image }}" alt="{{ $item->localized_title }}"
                 class="absolute inset-0 w-full h-full object-cover opacity-35">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-[#0A0A0A] via-[#0A0A0A]/75 to-[#0A0A0A]/60"></div>

        <div class="relative z-10 max-w-6xl mx-auto px-6 md:px-10">
            <div class="flex flex-wrap items-center gap-3 text-[11px] uppercase tracking-[0.22em] text-[#D2A97D] font-bold mb-5">
                <a href="{{ route('culture.index') }}" class="hover:text-white transition-colors">&larr; {{ __('detail.back_culture') }}</a>
                @if($item->cultural_region)
                    <span class="text-white/30">/</span>
                    <span>{{ $item->cultural_region }}</span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-3 mb-4">
                @if($item->is_recommended)
                    <span class="px-3.5 py-1 rounded-full bg-[#8B5E3C] text-white text-[11px] font-bold uppercase tracking-wider">
                        &#9733; {{ __('dest.recommended') }}
                    </span>
                @endif
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold">
                    <span class="text-amber-400">&#9733;</span>
                    <span>{{ number_format($item->rating ?? 4.85, 1) }}</span>
                    <span class="text-white/70">({{ number_format($item->review_count ?? 95) }} {{ __('dest.reviews') }} &middot; {{ $item->rating_source ?? 'Google Maps' }})</span>
                </span>
            </div>

            <h1 class="text-3xl sm:text-5xl md:text-6xl font-bold tracking-tight leading-tight max-w-4xl">
                {{ $item->localized_title }}
            </h1>
            <p class="text-white/80 text-base md:text-lg leading-relaxed max-w-3xl mt-4 font-light">
                {{ $item->localized_short_description }}
            </p>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-6 md:px-10 -mt-8 relative z-20">
        @if($item->featured_image)
            <div class="aspect-[16/9] md:aspect-[21/10] rounded-[2rem] overflow-hidden bg-slate-200 shadow-2xl border border-white/10 mb-12">
                <img src="{{ $item->featured_image }}" alt="{{ $item->localized_title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            {{-- Left Main Cultural Content --}}
            <div class="lg:col-span-8 space-y-8">
                <section class="bg-white rounded-3xl border border-slate-100 p-7 md:p-9 shadow-xs space-y-5">
                    <h2 class="text-2xl font-bold text-slate-900">{{ __('detail.overview') }}</h2>
                    <div class="text-slate-600 leading-relaxed text-sm md:text-base space-y-4">
                        {!! nl2br(e($item->localized_full_description)) !!}
                    </div>
                </section>

                {{-- Location & Venue Access --}}
                <section class="bg-white rounded-3xl border border-slate-100 p-7 md:p-9 shadow-xs space-y-6">
                    <h2 class="text-2xl font-bold text-slate-900 border-b border-slate-100 pb-4">{{ __('detail.location_access') }}</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        @if(!empty($loc['venue']))
                            <div class="p-4 rounded-2xl bg-[#F8F9FA]">
                                <span class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold block mb-1">{{ __('detail.village') }}</span>
                                <span class="font-semibold text-slate-900">{{ $loc['venue'] }}</span>
                            </div>
                        @endif
                        <div class="p-4 rounded-2xl bg-[#F8F9FA]">
                            <span class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold block mb-1">{{ __('detail.regency') }}</span>
                            <span class="font-semibold text-slate-900">{{ $loc['regency'] ?? $item->cultural_region ?? 'Bali' }}</span>
                        </div>
                        @if(!empty($loc['district']))
                            <div class="p-4 rounded-2xl bg-[#F8F9FA]">
                                <span class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold block mb-1">{{ __('detail.district') }}</span>
                                <span class="font-semibold text-slate-900">{{ $loc['district'] }}</span>
                            </div>
                        @endif
                        @if(!empty($loc['nearest_landmark']))
                            <div class="p-4 rounded-2xl bg-[#F8F9FA]">
                                <span class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold block mb-1">{{ __('detail.landmark') }}</span>
                                <span class="font-semibold text-slate-900">{{ $loc['nearest_landmark'] }}</span>
                            </div>
                        @endif
                        @if(!empty($loc['distance_denpasar']))
                            <div class="p-4 rounded-2xl bg-[#F8F9FA]">
                                <span class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold block mb-1">{{ __('detail.distance_denpasar') }}</span>
                                <span class="font-medium text-slate-800">{{ $loc['distance_denpasar'] }}</span>
                            </div>
                        @endif
                        @if(!empty($loc['distance_ubud']))
                            <div class="p-4 rounded-2xl bg-[#F8F9FA]">
                                <span class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold block mb-1">{{ __('detail.distance_ubud') }}</span>
                                <span class="font-medium text-slate-800">{{ $loc['distance_ubud'] }}</span>
                            </div>
                        @endif
                    </div>

                    @if(!empty($loc['address']))
                        <div class="p-4 rounded-2xl border border-slate-100 text-sm">
                            <span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold block mb-1">{{ __('detail.address') }}</span>
                            <span class="font-medium text-slate-800">{{ $loc['address'] }}</span>
                        </div>
                    @endif

                    @if(!empty($loc['access_notes']))
                        <div class="p-5 rounded-2xl bg-[#8B5E3C]/5 border border-[#8B5E3C]/20 text-sm text-slate-700 leading-relaxed">
                            <strong class="block text-[#8B5E3C] text-xs uppercase tracking-wider mb-1">{{ __('detail.access_notes') }}</strong>
                            {{ $loc['access_notes'] }}
                        </div>
                    @endif
                </section>

                {{-- Heritage Depth: History, Meaning, Practice --}}
                @if($item->localized_historical_background || $item->localized_cultural_meaning || $item->localized_traditional_practice)
                    <section class="bg-white rounded-3xl border border-slate-100 p-7 md:p-9 shadow-xs space-y-6">
                        @if($item->localized_historical_background)
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 mb-1.5">{{ __('detail.historical_background') }}</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $item->localized_historical_background }}</p>
                            </div>
                        @endif
                        @if($item->localized_cultural_meaning)
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 mb-1.5">{{ __('detail.cultural_meaning') }}</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $item->localized_cultural_meaning }}</p>
                            </div>
                        @endif
                        @if($item->localized_traditional_practice)
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 mb-1.5">{{ __('detail.traditional_practice') }}</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $item->localized_traditional_practice }}</p>
                            </div>
                        @endif
                    </section>
                @endif

                @if(!empty($highlights) || !empty($tips))
                    <section class="bg-white rounded-3xl border border-slate-100 p-7 md:p-9 shadow-xs space-y-6">
                        @if(!empty($highlights))
                            <div>
                                <h3 class="text-xl font-bold text-slate-900 mb-3">{{ __('detail.highlights') }}</h3>
                                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($highlights as $hl)
                                        <li class="flex items-start gap-2.5 text-sm text-slate-700 bg-[#F8F9FA] p-3.5 rounded-xl">
                                            <span class="text-[#8B5E3C] font-bold">&#10003;</span>
                                            <span>{{ $hl }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if(!empty($tips))
                            <div>
                                <h3 class="text-xl font-bold text-slate-900 mb-3">{{ __('detail.local_tips') }}</h3>
                                <ul class="space-y-2">
                                    @foreach($tips as $tip)
                                        <li class="flex items-start gap-2.5 text-sm text-slate-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#8B5E3C] mt-2 shrink-0"></span>
                                            <span>{{ $tip }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </section>
                @endif
            </div>

            {{-- Right Sidebar: Schedule / Practical Info + WhatsApp Concierge --}}
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-3xl border border-slate-100 p-6 md:p-7 shadow-xs space-y-4">
                    <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">{{ __('detail.visitor_info') }}</h3>

                    @php
                        $eventRows = [
                            ['label' => __('detail.schedule_season'), 'value' => $ev['schedule_season'] ?? null],
                            ['label' => __('detail.opening_hours'), 'value' => $ev['opening_hours'] ?? null],
                            ['label' => __('detail.entrance_fee'), 'value' => $ev['entrance_fee'] ?? null],
                            ['label' => __('detail.duration'), 'value' => $ev['recommended_duration'] ?? null],
                            ['label' => __('detail.dress_code'), 'value' => $ev['dress_code'] ?? null],
                            ['label' => __('detail.sources'), 'value' => $item->references_sources],
                        ];
                    @endphp

                    <div class="space-y-3.5 text-sm">
                        @foreach($eventRows as $row)
                            @if(!empty($row['value']))
                                <div>
                                    <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">{{ $row['label'] }}</div>
                                    <div class="text-slate-800 font-medium mt-0.5 leading-snug">{{ $row['value'] }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    @if($item->google_maps_url)
                        <a href="{{ $item->google_maps_url }}" target="_blank" rel="noopener"
                           class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-[#8B5E3C] hover:underline">
                            <span>{{ __('detail.open_maps') }}</span> &rarr;
                        </a>
                    @endif
                </div>

                <div class="bg-[#0A0A0A] text-white rounded-3xl p-6 md:p-7 space-y-4 shadow-xl">
                    <div class="flex items-center gap-3">
                        <img src="/images/about-guide.jpg" alt="Nyoman" class="w-12 h-12 rounded-full object-cover ring-2 ring-[#8B5E3C]">
                        <div>
                            <h3 class="font-bold text-base">{{ __('detail.ask_guide') }}</h3>
                            <p class="text-[11px] text-[#D2A97D]">Nyoman Suwastika</p>
                        </div>
                    </div>
                    <p class="text-xs text-white/75 leading-relaxed">{{ __('detail.ask_desc') }}</p>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
                       onclick="trackWhatsApp('culture', {{ $item->id }})"
                       class="block w-full text-center px-5 py-3 rounded-full bg-[#25D366] hover:bg-[#1ebe57] text-white text-xs font-bold uppercase tracking-wider transition-colors">
                        {{ __('detail.whatsapp_cta') }}
                    </a>
                </div>
            </aside>
        </div>

        @if($related->count())
            <section class="mt-20 pt-12 border-t border-slate-200">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mb-8">{{ __('detail.related') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($related as $rel)
                        <a href="{{ route('culture.show', $rel->slug) }}" class="group bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-xs hover:shadow-lg transition-all">
                            <div class="aspect-[4/3] bg-slate-200 overflow-hidden relative">
                                @if($rel->featured_image)
                                    <img src="{{ $rel->featured_image }}" alt="{{ $rel->localized_title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-black/65 text-white text-xs font-semibold">
                                    <span class="text-amber-400">&#9733;</span> {{ number_format($rel->rating ?? 4.8, 1) }}
                                </span>
                            </div>
                            <div class="p-5">
                                <div class="text-[10px] uppercase tracking-wider text-[#8B5E3C] font-bold">{{ $rel->cultural_region ?? 'Bali' }}</div>
                                <div class="text-lg font-bold text-slate-900 group-hover:text-[#8B5E3C] mt-1">{{ $rel->localized_title }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</article>
@endsection
