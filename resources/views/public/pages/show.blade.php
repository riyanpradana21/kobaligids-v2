@extends('public.layouts.app')

@section('meta_title', $page->title . ' — Kobaligids')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-6">
    <h1 class="font-serif-editorial text-5xl font-semibold text-stone-900">{{ $page->title }}</h1>
    <div class="text-stone-700 leading-relaxed space-y-4">
        {!! nl2br(e($page->content)) !!}
    </div>
</section>
@endsection
