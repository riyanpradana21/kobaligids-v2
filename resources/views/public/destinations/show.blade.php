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
<article class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-6 text-xs uppercase tracking-widest text-amber-700 font-semibold">
        <a href="{{ route('destinations.index') }}" class="hover:underline">Destinations</a>
        <span> / {{ $destination->region ?? 'Bali' }}</span>
    </div>

    <h1 class="font-serif-editorial text-4xl sm:text-6xl font-semibold text-stone-900 leading-tight mb-5">
        {{ $destination->localized_name }}
    </h1>

    <p class="text-lg text-stone-600 leading-relaxed mb-8">{{ $destination->localized_short_description }}</p>

    @if($destination->featured_image)
        <div class="aspect-[16/9] rounded-3xl overflow-hidden bg-stone-200 mb-10">
            <img src="{{ $destination->featured_image }}" alt="{{ $destination->localized_name }}" class="w-full h-full object-cover">
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <div class="lg:col-span-2 space-y-6 text-stone-700 leading-relaxed text-base">
            {!! nl2br(e($destination->localized_full_description)) !!}

            @if($destination->cultural_significance)
                <div class="bg-amber-50/70 border border-amber-200/70 rounded-2xl p-6 mt-6">
                    <h2 class="font-serif-editorial text-2xl font-semibold text-stone-900 mb-2">Cultural Significance</h2>
                    <p class="text-sm text-stone-700">{{ $destination->cultural_significance }}</p>
                </div>
            @endif

            @if($destination->latitude && $destination->longitude)
                <div class="pt-4">
                    <h2 class="font-serif-editorial text-2xl font-semibold text-stone-900 mb-3">Location Map</h2>
                    <div id="dest-map" class="w-full h-72 rounded-2xl border border-stone-200 z-10"></div>
                </div>
            @endif
        </div>

        <aside class="space-y-6">
            <div class="bg-white rounded-2xl border border-stone-200 p-6 space-y-4">
                <h3 class="font-serif-editorial text-2xl font-semibold text-stone-900">Ask Your Local Guide</h3>
                <p class="text-sm text-stone-600">
                    Want to include {{ $destination->localized_name }} in a calm, culturally respectful Bali day trip?
                </p>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
                   onclick="trackWhatsApp('destination', {{ $destination->id }})"
                   class="block w-full text-center px-5 py-3 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold transition-colors">
                    Inquire via WhatsApp
                </a>
                @if($destination->address)
                    <div class="pt-3 border-t border-stone-100 text-xs text-stone-500">
                        <strong class="block text-stone-700 mb-0.5">Area / Address</strong>
                        {{ $destination->address }}
                    </div>
                @endif
            </div>
        </aside>
    </div>

    @if($relatedDestinations->count())
        <section class="mt-20 pt-12 border-t border-stone-200">
            <h2 class="font-serif-editorial text-3xl font-semibold text-stone-900 mb-8">Nearby & Related Places</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedDestinations as $rel)
                    <a href="{{ route('destinations.show', $rel->slug) }}" class="group block">
                        <div class="aspect-[4/3] rounded-xl overflow-hidden bg-stone-200 mb-3">
                            @if($rel->featured_image)
                                <img src="{{ $rel->featured_image }}" alt="{{ $rel->localized_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            @endif
                        </div>
                        <div class="font-serif-editorial text-xl font-semibold text-stone-900 group-hover:text-amber-700">{{ $rel->localized_name }}</div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection

@if($destination->latitude && $destination->longitude)
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const lat = {{ $destination->latitude }};
        const lng = {{ $destination->longitude }};
        const map = L.map('dest-map').setView([lat, lng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map).bindPopup(@json($destination->localized_name)).openPopup();
    });
</script>
@endpush
@endif
