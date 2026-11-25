@extends('public.layouts.app')

@section('meta_title', 'Balinese Culture & Arts — Kobaligids')
@section('meta_description', 'Discover sacred dances, gamelan music, temple ceremonies, woodcarving, and living Balinese traditions.')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="max-w-2xl mb-10">
        <span class="text-xs uppercase tracking-[0.2em] text-amber-700 font-semibold">Living Heritage</span>
        <h1 class="font-serif-editorial text-5xl font-semibold text-stone-900 mt-2">Culture & Arts of Bali</h1>
        <p class="text-stone-600 mt-3">Understand the philosophy of Tri Hita Karana, traditional performances, and artisanal crafts.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($items as $item)
            <a href="{{ route('culture.show', $item->slug) }}" class="group bg-white rounded-2xl border border-stone-200 overflow-hidden hover:shadow-md transition-shadow">
                <div class="aspect-[4/3] bg-stone-100 overflow-hidden">
                    @if($item->featured_image)
                        <img src="{{ $item->featured_image }}" alt="{{ $item->localized_title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @endif
                </div>
                <div class="p-6">
                    <span class="text-xs uppercase tracking-wider text-amber-700 font-semibold">{{ $item->category->name ?? 'Culture' }}</span>
                    <h2 class="font-serif-editorial text-2xl font-semibold text-stone-900 mt-1 group-hover:text-amber-700">{{ $item->localized_title }}</h2>
                    <p class="text-sm text-stone-600 mt-2 line-clamp-2">{{ $item->localized_short_description }}</p>
                </div>
            </a>
        @empty
            <div class="col-span-full py-16 text-center text-stone-500">No culture & arts entries available yet.</div>
        @endforelse
    </div>

    <div class="mt-12">{{ $items->links() }}</div>
</section>
@endsection
