@php
    $items  = $section->items ?? collect();
    $item   = $items->first();
    $bgImg  = $section->settings['bg_image'] ?? null;
@endphp

<section id="section-{{ $section->id }}" class="relative overflow-hidden py-20 lg:py-28">
    {{-- Background --}}
    @if($bgImg)
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ Storage::url($bgImg) }}')">
        <div class="absolute inset-0 bg-gray-900/75"></div>
    </div>
    @else
    <div class="absolute inset-0 bg-gradient-to-r from-red-700 to-red-600"></div>
    @endif

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center animate-on-scroll">

        @if($section->subtitle)
            <p class="text-red-300 text-sm font-semibold uppercase tracking-widest mb-4">{{ $section->subtitle }}</p>
        @endif

        <h2 class="text-3xl lg:text-5xl font-bold text-white leading-tight mb-6">{{ $section->title }}</h2>

        @if($item?->body)
            <p class="text-lg text-red-100 mb-8 max-w-2xl mx-auto">{{ $item->body }}</p>
        @endif

        <div class="flex flex-wrap gap-4 justify-center">
            @if($item?->button_label)
            <a href="{{ $item->external_url ?? '#contact' }}"
               class="inline-flex items-center px-8 py-3.5 bg-white text-red-700 hover:bg-gray-100 font-bold rounded-full transition-all hover:-translate-y-0.5 hover:shadow-xl">
                {{ $item->button_label }}
                <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            @endif
            @if($items->count() > 1 && $items->skip(1)->first()?->button_label)
            <a href="{{ $items->skip(1)->first()->external_url ?? '#' }}"
               class="inline-flex items-center px-8 py-3.5 border-2 border-white text-white hover:bg-white/10 font-semibold rounded-full transition-all">
                {{ $items->skip(1)->first()->button_label }}
            </a>
            @endif
        </div>

    </div>
</section>
