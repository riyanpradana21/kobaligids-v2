@extends('public.layouts.app')

@section('meta_title', __('nav.about') . ' — Kobaligids')

@section('content')
<section class="max-w-5xl mx-auto px-6 md:px-10 py-16 space-y-10">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
        <div class="md:col-span-5">
            <div class="aspect-[4/5] rounded-tr-[68px] rounded-bl-[68px] rounded-tl-2xl rounded-br-2xl overflow-hidden shadow-2xl">
                <img src="/images/about-guide.jpg" alt="Nyoman Suwastika" class="w-full h-full object-cover">
            </div>
        </div>
        <div class="md:col-span-7 space-y-5">
            <span class="text-[10px] uppercase tracking-[0.3em] text-[#8B5E3C] font-bold">{{ __('nav.about') }}</span>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900">
                {{ __('nyoman.title_line1') }} <span class="text-[#8B5E3C]">{{ __('nyoman.title_line2') }}</span>
            </h1>
            <p class="text-slate-600 leading-relaxed text-sm md:text-base">{{ __('nyoman.bio_p1') }}</p>
            <p class="text-slate-600 leading-relaxed text-sm md:text-base">{{ __('nyoman.bio_p2') }}</p>
            <p class="text-slate-600 leading-relaxed text-sm md:text-base">{{ __('nyoman.bio_p3') }}</p>
            <blockquote class="bg-[#F8F9FA] border-l-4 border-[#8B5E3C] p-5 rounded-2xl italic text-slate-700 text-sm">
                {{ __('nyoman.bio_quote') }}
            </blockquote>
            <div class="pt-2">
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" onclick="trackWhatsApp('about', null)"
                   class="inline-flex px-7 py-3.5 rounded-full bg-[#8B5E3C] hover:bg-[#704A2F] text-white text-xs font-bold uppercase tracking-wider transition-colors">
                    {{ __('detail.whatsapp_cta') }}
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
