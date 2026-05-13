@extends('public.layouts.app')

@section('title', ($page->seo_title ?? $page->title) . ($website?->name ? ' — ' . $website->name : ''))
@section('description', $page->seo_description ?? $website?->seo_defaults['default_description'] ?? '')

@section('content')

    {{-- ── L3 page: banner header + GO BACK ────────────────────────────── --}}
    @if($page->page_level == 3)
    <div class="relative bg-gray-900 text-white overflow-hidden" style="min-height: 180px;">
        {{-- Background gradient --}}
        <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-800 to-red-900/40"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            {{-- Page title badge --}}
            <div>
                <p class="text-red-400 text-xs font-semibold uppercase tracking-widest mb-2">
                    {{ $page->parent?->title ?? 'Section' }}
                </p>
                <h1 class="text-3xl lg:text-4xl font-bold tracking-tight uppercase">
                    {{ $page->title }}
                </h1>
            </div>

            {{-- GO BACK --}}
            @if($page->parent)
            <a href="{{ '/' . $page->parent->slug }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/10 hover:bg-white/20 border border-white/20 rounded-full text-sm font-semibold transition-all shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to {{ $page->parent->title }}
            </a>
            @endif

        </div>
    </div>
    @endif

    {{-- ── Sections ──────────────────────────────────────────────────────── --}}
    @if($page->sections->count())
        @foreach($page->sections as $section)
            @includeIf('public.sections.' . $section->section_type, ['section' => $section])
        @endforeach
    @else
        <div class="min-h-96 flex items-center justify-center py-24 px-4">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-700 mb-3">{{ $page->title }}</h2>
                <p class="text-gray-400">Content coming soon.</p>
            </div>
        </div>
    @endif

@endsection
