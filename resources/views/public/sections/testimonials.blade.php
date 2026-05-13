@php
    $items = $section->items ?? collect();
@endphp

<section id="section-{{ $section->id }}" class="bg-gray-50 py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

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

        @if($items->count() <= 3)
        <div class="grid grid-cols-1 md:grid-cols-{{ $items->count() }} gap-8">
            @foreach($items as $item)
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 animate-on-scroll">
                <svg class="w-8 h-8 text-red-200 mb-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                @if($item->body)
                    <p class="text-gray-600 leading-relaxed mb-6 italic">"{{ $item->body }}"</p>
                @endif
                <div class="flex items-center gap-3">
                    @if($item->image)
                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}" class="w-12 h-12 rounded-full object-cover">
                    @else
                        <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                            <span class="text-red-600 font-bold text-lg">{{ substr($item->title, 0, 1) }}</span>
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">{{ $item->title }}</p>
                        @if($item->subtitle)
                            <p class="text-xs text-gray-500">{{ $item->subtitle }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        {{-- Carousel for many testimonials --}}
        <div x-data="{ current: 0, total: {{ $items->count() }} }" class="max-w-3xl mx-auto">
            @foreach($items as $i => $item)
            <div x-show="current === {{ $i }}"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 class="bg-white rounded-2xl p-8 lg:p-10 shadow-sm border border-gray-100 text-center">
                <svg class="w-10 h-10 text-red-200 mx-auto mb-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                @if($item->body)
                    <p class="text-gray-600 text-lg leading-relaxed mb-8 italic">"{{ $item->body }}"</p>
                @endif
                <div class="flex items-center justify-center gap-4">
                    @if($item->image)
                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}" class="w-14 h-14 rounded-full object-cover">
                    @else
                        <div class="w-14 h-14 rounded-full bg-red-100 flex items-center justify-center">
                            <span class="text-red-600 font-bold text-xl">{{ substr($item->title, 0, 1) }}</span>
                        </div>
                    @endif
                    <div class="text-left">
                        <p class="font-bold text-gray-900">{{ $item->title }}</p>
                        @if($item->subtitle)
                            <p class="text-sm text-gray-500">{{ $item->subtitle }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach

            <div class="flex items-center justify-center gap-4 mt-6">
                <button @click="current = (current - 1 + total) % total" class="w-9 h-9 rounded-full border border-gray-200 hover:border-red-400 hover:text-red-600 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <div class="flex gap-1.5">
                    @foreach($items as $i => $item)
                    <button @click="current = {{ $i }}" class="w-2 h-2 rounded-full transition-colors" :class="{{ $i }} === current ? 'bg-red-600' : 'bg-gray-300'"></button>
                    @endforeach
                </div>
                <button @click="current = (current + 1) % total" class="w-9 h-9 rounded-full border border-gray-200 hover:border-red-400 hover:text-red-600 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
        @endif

    </div>
</section>
