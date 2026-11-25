@extends('public.layouts.app')

@section('meta_title', 'Page Not Found — Kobaligids')

@section('content')
<section class="max-w-3xl mx-auto px-4 py-28 text-center">
    <div class="text-xs uppercase tracking-[0.25em] text-amber-700 font-semibold mb-3">404</div>
    <h1 class="font-serif-editorial text-5xl font-semibold text-stone-900 mb-4">This Path Leads Nowhere</h1>
    <p class="text-stone-600 mb-8">The page you are looking for may have moved or no longer exists.</p>
    <a href="{{ route('home') }}" class="inline-block px-7 py-3 rounded-full bg-stone-900 hover:bg-amber-700 text-white text-sm font-semibold">
        Return to Homepage
    </a>
</section>
@endsection
