@extends('public.layouts.app')

@section('meta_title', __('nav.culture') . ' — Kobaligids')
@section('meta_description', 'Discover sacred dances, gamelan music, temple ceremonies, woodcarving, and living Balinese traditions.')

@section('content')
<section class="max-w-7xl mx-auto px-6 md:px-12 py-14">
    <div class="max-w-2xl mb-10">
        <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('culture.tag') }}</span>
        <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mt-2">{{ __('culture.title_line1') }} <span class="text-[#8B5E3C]">{{ __('culture.title_line2') }}</span></h1>
        <p class="text-slate-500 mt-3 text-sm md:text-base">{{ __('services.card2_desc') }}</p>
    </div>

    <form method="GET" action="{{ route('culture.index') }}" class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-4 mb-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('nav.search_btn') }}..."
               class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:outline-none focus:border-[#8B5E3C]">
        <select name="category" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm focus:outline-none focus:border-[#8B5E3C]">
            <option value="">{{ __('index.all_categories') }}</option>
            @foreach($categories as $c)
                <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
            @endforeach
        </select>
        <label class="flex items-center gap-2 px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="recommended" value="1" @checked(request()->boolean('recommended')) class="rounded text-[#8B5E3C]">
            <span>&#9733; {{ __('index.recommended_only') }}</span>
        </label>
        <button type="submit" class="rounded-2xl bg-[#8B5E3C] hover:bg-[#704A2F] text-white text-xs font-bold uppercase tracking-wider py-2.5 transition-colors cursor-pointer">
            {{ __('index.filter_btn') }}
        </button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($items as $item)
            <a href="{{ route('culture.show', $item->slug) }}" class="group bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-xs hover:shadow-xl transition-all duration-500">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                    @if($item->featured_image)
                        <img src="{{ $item->featured_image }}" alt="{{ $item->localized_title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    @endif
                    <div class="absolute top-4 left-4 right-4 flex items-center justify-between">
                        @if($item->is_recommended)
                            <span class="px-3 py-1 rounded-full bg-[#8B5E3C] text-white text-[10px] font-bold uppercase tracking-wider">&#9733; {{ __('dest.recommended') }}</span>
                        @else
                            <span></span>
                        @endif
                        <span class="px-3 py-1 rounded-full bg-black/65 backdrop-blur-md text-white text-xs font-semibold">
                            <span class="text-amber-400">&#9733;</span> {{ number_format($item->rating ?? 4.85, 1) }} ({{ $item->formatted_reviews }})
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-[10px] uppercase tracking-widest text-[#8B5E3C] font-bold">{{ $item->category->name ?? $item->cultural_region ?? 'Culture' }}</span>
                    <h2 class="text-xl font-bold text-slate-900 mt-1.5 group-hover:text-[#8B5E3C] transition-colors">{{ $item->localized_title }}</h2>
                    <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">{{ $item->localized_short_description }}</p>
                </div>
            </a>
        @empty
            <div class="col-span-full py-16 text-center text-slate-500">{{ __('index.no_results') }}</div>
        @endforelse
    </div>

    <div class="mt-12">{{ $items->links() }}</div>
</section>
@endsection
