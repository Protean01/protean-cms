@php
    $items    = $section->items ?? collect();
    $scroll   = $section->settings['scroll'] ?? false;
@endphp

<section id="section-{{ $section->id }}" class="bg-gray-50 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($section->title || $section->subtitle)
        <div class="text-center mb-10 animate-on-scroll">
            @if($section->subtitle)
                <p class="text-red-600 text-sm font-semibold uppercase tracking-widest mb-2">{{ $section->subtitle }}</p>
            @endif
            @if($section->title)
                <h2 class="text-2xl lg:text-3xl font-bold text-gray-700">{{ $section->title }}</h2>
            @endif
        </div>
        @endif

        @if($items->count())
        <div class="flex flex-wrap items-center justify-center gap-8 lg:gap-12">
            @foreach($items as $item)
            <div
                class="animate-on-scroll {{ $item->hasPopup() ? 'cursor-pointer' : '' }} group"
                @if($item->external_url) onclick="window.open('{{ $item->external_url }}', '_blank')" @endif>
                @if($item->image)
                    <img src="{{ Storage::url($item->image) }}"
                         alt="{{ $item->title }}"
                         title="{{ $item->title }}"
                         class="h-12 lg:h-14 w-auto object-contain grayscale group-hover:grayscale-0 opacity-60 group-hover:opacity-100 transition-all duration-300">
                @else
                    <span class="text-lg font-semibold text-gray-400 group-hover:text-gray-700 transition-colors">{{ $item->title }}</span>
                @endif
            </div>
            @endforeach
        </div>
        @endif

    </div>
</section>
