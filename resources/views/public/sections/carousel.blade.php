@php
    $items  = $section->items ?? collect();
    $auto   = $section->settings['autoplay'] ?? true;
    $delay  = (int)($section->settings['delay'] ?? 5000);
@endphp

<section id="section-{{ $section->id }}" class="bg-gray-100 py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($section->title || $section->subtitle)
        <div class="text-center mb-10 animate-on-scroll">
            @if($section->subtitle)
                <p class="text-red-600 text-sm font-semibold uppercase tracking-widest mb-3">{{ $section->subtitle }}</p>
            @endif
            @if($section->title)
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">{{ $section->title }}</h2>
            @endif
            <div class="mx-auto w-16 h-1 bg-red-600 rounded"></div>
        </div>
        @endif

        @if($items->count())
        <div
            x-data="{
                current: 0,
                total: {{ $items->count() }},
                timer: null,
                init() { @if($auto) this.startAuto(); @endif },
                next() { this.current = (this.current + 1) % this.total; },
                prev() { this.current = (this.current - 1 + this.total) % this.total; },
                startAuto() { this.timer = setInterval(() => this.next(), {{ $delay }}); },
                stopAuto() { clearInterval(this.timer); }
            }"
            @mouseenter="stopAuto()" @mouseleave="@if($auto) startAuto() @endif"
            class="relative overflow-hidden rounded-2xl shadow-lg">

            @foreach($items as $i => $item)
            <div x-show="current === {{ $i }}"
                 x-transition:enter="transition-opacity duration-500"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 class="relative {{ $item->image ? 'aspect-video lg:aspect-[21/8]' : 'aspect-video' }} bg-gray-900">

                @if($item->image)
                    <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/30"></div>
                @else
                    <div class="absolute inset-0 bg-gradient-to-r from-gray-900 to-gray-700"></div>
                @endif

                @if($item->title || $item->subtitle || $item->body)
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center text-white max-w-2xl px-8">
                        @if($item->subtitle)
                            <p class="text-red-400 text-sm font-semibold uppercase tracking-widest mb-3">{{ $item->subtitle }}</p>
                        @endif
                        @if($item->title)
                            <h3 class="text-2xl lg:text-4xl font-bold mb-4">{{ $item->title }}</h3>
                        @endif
                        @if($item->body)
                            <p class="text-gray-200 lg:text-lg">{{ $item->body }}</p>
                        @endif
                        @if($item->button_label)
                        <a href="{{ $item->external_url ?? '#' }}"
                           class="inline-flex items-center mt-6 px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-full transition-all">
                            {{ $item->button_label }}
                        </a>
                        @endif
                    </div>
                </div>
                @endif

            </div>
            @endforeach

            {{-- Controls --}}
            <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white/40 flex items-center justify-center text-white transition-colors z-10">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white/40 flex items-center justify-center text-white transition-colors z-10">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
            <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-2 z-10">
                @foreach($items as $i => $item)
                <button @click="current = {{ $i }}" class="w-2 h-2 rounded-full transition-all duration-200" :class="{{ $i }} === current ? 'bg-white w-5' : 'bg-white/40'"></button>
                @endforeach
            </div>

        </div>
        @endif

    </div>
</section>
