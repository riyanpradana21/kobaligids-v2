@extends('public.layouts.app')

@section('meta_title', $destination->seo?->meta_title ?: ($destination->localized_name . ' — Kobaligids'))
@section('meta_description', $destination->seo?->meta_description ?: $destination->localized_short_description)
@section('meta_image', $destination->featured_image)

@push('head')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "TouristDestination",
  "name": "{{ addslashes($destination->localized_name) }}",
  "description": "{{ addslashes($destination->localized_short_description ?? '') }}",
  "image": "{{ $destination->featured_image }}",
  "url": "{{ url()->current() }}"
}
</script>
@endpush

@section('content')
@php
    $loc = $destination->localized_location_details;
    $travel = $destination->localized_travel_details;
    $highlights = $destination->localized_highlights;
    $tips = $travel['local_tips'] ?? $destination->localized_things_to_know;
    $facilities = $travel['facilities'] ?? [];
@endphp

<article class="bg-[#FDFDFD] pb-20">
    {{-- Dark Hero Banner --}}
    <section class="relative bg-[#0A0A0A] text-white py-14 md:py-20 overflow-hidden">
        @if($destination->featured_image)
            <img src="{{ $destination->featured_image }}" alt="{{ $destination->localized_name }}"
                 class="absolute inset-0 w-full h-full object-cover opacity-35">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-[#0A0A0A] via-[#0A0A0A]/75 to-[#0A0A0A]/60"></div>

        <div class="relative z-10 max-w-6xl mx-auto px-6 md:px-10">
            <div class="flex flex-wrap items-center gap-3 text-[11px] uppercase tracking-[0.22em] text-[#D2A97D] font-bold mb-5">
                <a href="{{ route('destinations.index') }}" class="hover:text-white transition-colors">&larr; {{ __('detail.back_dest') }}</a>
                <span class="text-white/30">/</span>
                <span>{{ $destination->region ?? 'Bali' }}</span>
                @if($destination->category)
                    <span class="text-white/30">/</span>
                    <span>{{ $destination->category->name }}</span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-3 mb-4">
                @if($destination->is_recommended)
                    <span class="px-3.5 py-1 rounded-full bg-[#8B5E3C] text-white text-[11px] font-bold uppercase tracking-wider">
                        &#9733; {{ __('dest.recommended') }}
                    </span>
                @endif
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold">
                    <span class="text-amber-400">&#9733;</span>
                    <span>{{ number_format($destination->rating ?? 4.8, 1) }}</span>
                    <span class="text-white/70">({{ number_format($destination->review_count ?? 150) }} {{ __('dest.reviews') }} &middot; {{ $destination->rating_source ?? 'Google Maps' }})</span>
                </span>
            </div>

            <h1 class="text-3xl sm:text-5xl md:text-6xl font-bold tracking-tight leading-tight max-w-4xl">
                {{ $destination->localized_name }}
            </h1>
            <p class="text-white/80 text-base md:text-lg leading-relaxed max-w-3xl mt-4 font-light">
                {{ $destination->localized_short_description }}
            </p>
        </div>
    </section>

    {{-- Main Content Grid --}}
    <div class="max-w-6xl mx-auto px-6 md:px-10 -mt-8 relative z-20">
        @if($destination->featured_image)
            <div class="aspect-[16/9] md:aspect-[21/10] rounded-[2rem] overflow-hidden bg-slate-200 shadow-2xl border border-white/10 mb-12">
                <img src="{{ $destination->featured_image }}" alt="{{ $destination->localized_name }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            {{-- Left Column: Narrative + Location + Highlights + Cultural Significance --}}
            <div class="lg:col-span-8 space-y-10">
                {{-- Full Description --}}
                <section class="bg-white rounded-3xl border border-slate-100 p-7 md:p-9 shadow-xs space-y-5">
                    <h2 class="text-2xl font-bold text-slate-900">{{ __('detail.overview') }}</h2>
                    <div class="text-slate-600 leading-relaxed text-sm md:text-base space-y-4">
                        {!! nl2br(e($destination->localized_full_description)) !!}
                    </div>
                </section>

                {{-- Detailed Location & Access Guide (Independent of Google Maps) --}}
                <section class="bg-white rounded-3xl border border-slate-100 p-7 md:p-9 shadow-xs space-y-6">
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <h2 class="text-2xl font-bold text-slate-900">{{ __('detail.location_access') }}</h2>
                        @if($destination->latitude && $destination->longitude)
                            <span class="text-xs font-mono text-slate-400">{{ $destination->latitude }}, {{ $destination->longitude }}</span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-4 rounded-2xl bg-[#F8F9FA]">
                            <span class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold block mb-1">{{ __('detail.regency') }}</span>
                            <span class="font-semibold text-slate-900">{{ $loc['regency'] ?? $destination->region ?? 'Bali' }}</span>
                        </div>
                        @if(!empty($loc['district']))
                            <div class="p-4 rounded-2xl bg-[#F8F9FA]">
                                <span class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold block mb-1">{{ __('detail.district') }}</span>
                                <span class="font-semibold text-slate-900">{{ $loc['district'] }}</span>
                            </div>
                        @endif
                        @if(!empty($loc['village']))
                            <div class="p-4 rounded-2xl bg-[#F8F9FA]">
                                <span class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold block mb-1">{{ __('detail.village') }}</span>
                                <span class="font-semibold text-slate-900">{{ $loc['village'] }}</span>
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

                    @if(!empty($loc['address']) || $destination->address)
                        <div class="p-4 rounded-2xl border border-slate-100 text-sm">
                            <span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold block mb-1">{{ __('detail.address') }}</span>
                            <span class="font-medium text-slate-800">{{ $loc['address'] ?? $destination->address }}</span>
                        </div>
                    @endif

                    @if(!empty($loc['access_notes']))
                        <div class="p-5 rounded-2xl bg-[#8B5E3C]/5 border border-[#8B5E3C]/20 text-sm text-slate-700 leading-relaxed">
                            <strong class="block text-[#8B5E3C] text-xs uppercase tracking-wider mb-1">{{ __('detail.access_notes') }}</strong>
                            {{ $loc['access_notes'] }}
                        </div>
                    @endif
                </section>

                {{-- Highlights & Facilities --}}
                @if(!empty($highlights) || !empty($facilities) || !empty($tips))
                    <section class="bg-white rounded-3xl border border-slate-100 p-7 md:p-9 shadow-xs space-y-6">
                        @if(!empty($highlights))
                            <div>
                                <h3 class="text-xl font-bold text-slate-900 mb-3">{{ __('detail.highlights') }}</h3>
                                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($highlights as $hl)
                                        <li class="flex items-start gap-2.5 text-sm text-slate-700 bg-[#F8F9FA] p-3.5 rounded-xl">
                                            <span class="text-[#8B5E3C] font-bold mt-0.5">&#10003;</span>
                                            <span>{{ $hl }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(!empty($tips))
                            <div>
                                <h3 class="text-xl font-bold text-slate-900 mb-3">{{ __('detail.local_tips') }}</h3>
                                <ul class="space-y-2.5">
                                    @foreach($tips as $tip)
                                        <li class="flex items-start gap-2.5 text-sm text-slate-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#8B5E3C] mt-2 shrink-0"></span>
                                            <span>{{ $tip }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(!empty($facilities))
                            <div>
                                <h3 class="text-base font-bold text-slate-900 mb-2.5">{{ __('detail.facilities') }}</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($facilities as $fac)
                                        <span class="px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">{{ $fac }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </section>
                @endif

                {{-- Cultural Significance --}}
                @if($destination->localized_cultural_significance)
                    <section class="bg-[#0A0A0A] text-white rounded-3xl p-7 md:p-9 space-y-3">
                        <span class="text-[10px] uppercase tracking-[0.28em] text-[#D2A97D] font-bold">{{ __('detail.cultural_significance') }}</span>
                        <p class="text-white/85 text-sm md:text-base leading-relaxed font-light">
                            {{ $destination->localized_cultural_significance }}
                        </p>
                    </section>
                @endif
            </div>

            {{-- Right Sidebar: Practical Visitor Info + WhatsApp Concierge --}}
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-3xl border border-slate-100 p-6 md:p-7 shadow-xs space-y-4">
                    <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">{{ __('detail.visitor_info') }}</h3>

                    @php
                        $infoRows = [
                            ['label' => __('detail.best_time'), 'value' => $travel['best_time'] ?? ($destination->localized_visitor_info['best_time'] ?? null)],
                            ['label' => __('detail.opening_hours'), 'value' => $travel['opening_hours'] ?? ($destination->localized_visitor_info['opening_hours'] ?? null)],
                            ['label' => __('detail.entrance_fee'), 'value' => $travel['entrance_fee'] ?? ($destination->localized_visitor_info['entrance_fee_info'] ?? null)],
                            ['label' => __('detail.duration'), 'value' => $travel['recommended_duration'] ?? ($destination->localized_visitor_info['recommended_duration'] ?? null)],
                            ['label' => __('detail.difficulty'), 'value' => $travel['difficulty'] ?? null],
                            ['label' => __('detail.dress_code'), 'value' => $travel['dress_code'] ?? ($destination->localized_visitor_info['dress_code'] ?? null)],
                        ];
                    @endphp

                    <div class="space-y-3.5 text-sm">
                        @foreach($infoRows as $row)
                            @if(!empty($row['value']))
                                <div>
                                    <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">{{ $row['label'] }}</div>
                                    <div class="text-slate-800 font-medium mt-0.5 leading-snug">{{ $row['value'] }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    @if($destination->google_maps_url)
                        <a href="{{ $destination->google_maps_url }}" target="_blank" rel="noopener"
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
                       onclick="trackWhatsApp('destination', {{ $destination->id }})"
                       class="block w-full text-center px-5 py-3 rounded-full bg-[#25D366] hover:bg-[#1ebe57] text-white text-xs font-bold uppercase tracking-wider transition-colors">
                        {{ __('detail.whatsapp_cta') }}
                    </a>
                </div>
            </aside>
        </div>

        {{-- Related Destinations --}}
        @if($relatedDestinations->count())
            <section class="mt-20 pt-12 border-t border-slate-200">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mb-8">{{ __('detail.related') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedDestinations as $rel)
                        <a href="{{ route('destinations.show', $rel->slug) }}" class="group bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-xs hover:shadow-lg transition-all">
                            <div class="aspect-[4/3] bg-slate-200 overflow-hidden relative">
                                @if($rel->featured_image)
                                    <img src="{{ $rel->featured_image }}" alt="{{ $rel->localized_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-black/65 text-white text-xs font-semibold">
                                    <span class="text-amber-400">&#9733;</span> {{ number_format($rel->rating ?? 4.8, 1) }}
                                </span>
                            </div>
                            <div class="p-5">
                                <div class="text-[10px] uppercase tracking-wider text-[#8B5E3C] font-bold">{{ $rel->region }}</div>
                                <div class="text-lg font-bold text-slate-900 group-hover:text-[#8B5E3C] mt-1">{{ $rel->localized_name }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</article>
@endsection
