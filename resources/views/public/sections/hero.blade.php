@php
    $items      = $section->items ?? collect();
    $hasItems   = $items->count() > 0;
    $isCarousel = $items->count() > 1;
    $spacing    = match($section->settings['spacing'] ?? 'normal') {
        'compact'  => 'py-16 lg:py-20',
        'spacious' => 'py-32 lg:py-48',
        default    => 'py-24 lg:py-36',
    };
@endphp

<section
    id="hero"
    @if($isCarousel)
    x-data="{ current: 0, total: {{ $items->count() }}, autoTimer: null,
        init() { this.startAuto(); },
        next() { this.current = (this.current + 1) % this.total; },
        prev() { this.current = (this.current - 1 + this.total) % this.total; },
        startAuto() { this.autoTimer = setInterval(() => this.next(), 5000); },
        stopAuto() { clearInterval(this.autoTimer); }
    }"
    @mouseenter="stopAuto()" @mouseleave="startAuto()"
    @endif
    class="relative overflow-hidden bg-gray-900 text-white {{ $spacing }}">

    {{-- Background images (carousel or single) --}}
    @if($hasItems)
        @foreach($items as $i => $item)
            @if($item->image)
            <div
                @if($isCarousel) x-show="current === {{ $i }}" x-transition:enter="transition-opacity duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" @endif
                class="absolute inset-0 bg-cover bg-center {{ $isCarousel ? '' : '' }}"
                style="background-image: url('{{ Storage::url($item->image) }}')">
                <div class="absolute inset-0 bg-black/50"></div>
            </div>
            @endif
        @endforeach
    @elseif($section->settings['bg_image'] ?? null)
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ Storage::url($section->settings['bg_image']) }}')">
            <div class="absolute inset-0 bg-black/55"></div>
        </div>
    @else
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-red-900/20 to-gray-900"></div>
    @endif

    {{-- Content --}}
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($isCarousel)
            @foreach($items as $i => $item)
            <div x-show="current === {{ $i }}"
                 x-transition:enter="transition duration-500"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="text-center max-w-4xl mx-auto">
                @if($item->subtitle)
                    <p class="text-red-400 text-sm font-semibold uppercase tracking-widest mb-4">{{ $item->subtitle }}</p>
                @endif
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">{{ $item->title }}</h1>
                @if($item->body)
                    <p class="text-lg sm:text-xl text-gray-300 mb-8 max-w-2xl mx-auto">{{ $item->body }}</p>
                @endif
                @if($item->button_label)
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="{{ $item->external_url ?? '#contact' }}"
                       class="inline-flex items-center px-8 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-full transition-all hover:shadow-lg hover:-translate-y-0.5">
                        {{ $item->button_label }}
                        <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
                @endif
            </div>
            @endforeach

            {{-- Carousel controls --}}
            <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white/40 flex items-center justify-center transition-colors z-20">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white/40 flex items-center justify-center transition-colors z-20">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
            <div class="absolute bottom-8 left-0 right-0 flex justify-center gap-2 z-20">
                @foreach($items as $i => $item)
                <button @click="current = {{ $i }}" class="w-2 h-2 rounded-full transition-all" :class="{{ $i }} === current ? 'bg-white w-6' : 'bg-white/40'"></button>
                @endforeach
            </div>
        @else
            {{-- Single hero --}}
            <div class="text-center max-w-4xl mx-auto animate-on-scroll">
                @if($section->subtitle)
                    <p class="text-red-400 text-sm font-semibold uppercase tracking-widest mb-4">{{ $section->subtitle }}</p>
                @endif
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">{{ $section->title }}</h1>
                @if($hasItems && $items->first()->body)
                    <p class="text-lg sm:text-xl text-gray-300 mb-8 max-w-2xl mx-auto">{{ $items->first()->body }}</p>
                @endif
                @if($hasItems && $items->first()->button_label)
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="{{ $items->first()->external_url ?? '#contact' }}"
                       class="inline-flex items-center px-8 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-full transition-all hover:shadow-lg hover:-translate-y-0.5">
                        {{ $items->first()->button_label }}
                        <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    @if($items->count() > 1 && $items->skip(1)->first()->button_label)
                    <a href="{{ $items->skip(1)->first()->external_url ?? '#about' }}"
                       class="inline-flex items-center px-8 py-3 border-2 border-white text-white hover:bg-white hover:text-gray-900 font-semibold rounded-full transition-all">
                        {{ $items->skip(1)->first()->button_label }}
                    </a>
                    @endif
                </div>
                @endif
            </div>
        @endif
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-6 left-0 right-0 flex justify-center animate-bounce z-20">
        <svg class="w-6 h-6 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </div>
</section>
