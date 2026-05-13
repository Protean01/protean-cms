@php
    $items = $section->items ?? collect();
@endphp

<section id="section-{{ $section->id }}" class="bg-white py-16 lg:py-24">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($section->title || $section->subtitle)
        <div class="text-center mb-12 animate-on-scroll">
            @if($section->subtitle)
                <p class="text-red-600 text-sm font-semibold uppercase tracking-widest mb-3">{{ $section->subtitle }}</p>
            @endif
            @if($section->title)
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">{{ $section->title }}</h2>
            @endif
            <div class="mx-auto w-16 h-1 bg-red-600 rounded"></div>
        </div>
        @endif

        <div class="space-y-3 animate-on-scroll" x-data="{ open: null }">
            @foreach($items as $i => $item)
            <div class="border border-gray-200 rounded-xl overflow-hidden">
                <button
                    @click="open = open === {{ $i }} ? null : {{ $i }}"
                    class="w-full flex items-center justify-between px-6 py-4 text-left bg-white hover:bg-gray-50 transition-colors">
                    <span class="font-semibold text-gray-900 pr-4">{{ $item->title }}</span>
                    <svg class="w-5 h-5 text-red-600 shrink-0 transition-transform duration-300" :class="open === {{ $i }} ? 'rotate-180' : ''"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div
                    x-show="open === {{ $i }}"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-cloak
                    class="px-6 pb-5 border-t border-gray-100">
                    <div class="pt-4 text-gray-600 text-sm leading-relaxed">
                        {!! nl2br(e($item->body ?? $item->popup_content ?? '')) !!}
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>
