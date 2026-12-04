@extends('public.layouts.app')

@section('meta_title', __('nav.search_btn') . ' — Kobaligids')

@section('content')
<section class="max-w-5xl mx-auto px-6 md:px-10 py-14">
    <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">{{ __('nav.search_btn') }} Kobaligids</h1>
    <form action="{{ route('search') }}" method="GET" class="flex gap-3 mb-12">
        <input type="text" name="q" value="{{ $query }}" placeholder="{{ __('nav.search_placeholder') }}"
               class="flex-1 rounded-full border border-slate-200 bg-white px-5 py-3 text-sm focus:outline-none focus:border-[#8B5E3C]">
        <button type="submit" class="px-7 py-3 rounded-full bg-[#8B5E3C] hover:bg-[#704A2F] text-white text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer">
            {{ __('nav.search_btn') }}
        </button>
    </form>

    @if($query !== '')
        <div class="space-y-12">
            @if($destinations->count())
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-4">{{ __('nav.destinations') }} ({{ $destinations->count() }})</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($destinations as $d)
                            <a href="{{ route('destinations.show', $d->slug) }}" class="bg-white rounded-2xl border border-slate-100 p-5 hover:border-[#8B5E3C] shadow-xs transition-all">
                                <div class="font-bold text-slate-900">{{ $d->localized_name }}</div>
                                <div class="text-xs text-[#8B5E3C] font-medium mt-1">{{ $d->region }} &middot; &#9733; {{ number_format($d->rating ?? 4.8, 1) }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($culture->count())
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-4">{{ __('nav.culture') }} ({{ $culture->count() }})</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($culture as $c)
                            <a href="{{ route('culture.show', $c->slug) }}" class="bg-white rounded-2xl border border-slate-100 p-5 hover:border-[#8B5E3C] shadow-xs transition-all">
                                <div class="font-bold text-slate-900">{{ $c->localized_title }}</div>
                                <div class="text-xs text-[#8B5E3C] font-medium mt-1">{{ $c->cultural_region }} &middot; &#9733; {{ number_format($c->rating ?? 4.85, 1) }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($articles->count())
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-4">{{ __('nav.journal') }} ({{ $articles->count() }})</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($articles as $a)
                            <a href="{{ route('journal.show', $a->slug) }}" class="bg-white rounded-2xl border border-slate-100 p-5 hover:border-[#8B5E3C] shadow-xs transition-all">
                                <div class="font-bold text-slate-900">{{ $a->localized_title }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!$destinations->count() && !$culture->count() && !$articles->count())
                <p class="text-slate-500">{{ __('index.no_results') }}</p>
            @endif
        </div>
    @endif
</section>
@endsection
