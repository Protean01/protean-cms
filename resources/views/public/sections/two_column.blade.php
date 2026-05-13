@php
    $items  = $section->items ?? collect();
    $left   = $items->get(0);
    $right  = $items->get(1);
    $reverse = $section->settings['reverse'] ?? false;
    $bgColor = $section->settings['bg_color'] ?? 'white';
    $bgClass = match($bgColor) {
        'gray' => 'bg-gray-50',
        'dark' => 'bg-gray-900 text-white',
        default => 'bg-white',
    };
@endphp

<section id="section-{{ $section->id }}" class="{{ $bgClass }} py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center {{ $reverse ? 'lg:flex-row-reverse' : '' }}">

            {{-- Left / image column --}}
            <div class="{{ $reverse ? 'lg:order-2' : 'lg:order-1' }} animate-on-scroll">
                @if($left?->image)
                    <div class="relative rounded-2xl overflow-hidden shadow-xl">
                        <img src="{{ Storage::url($left->image) }}" alt="{{ $left->title }}" class="w-full object-cover">
                        @if($section->settings['image_overlay_text'] ?? null)
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 p-6">
                            <p class="text-white font-semibold">{{ $section->settings['image_overlay_text'] }}</p>
                        </div>
                        @endif
                    </div>
                @elseif($left)
                    <div class="{{ $bgColor === 'dark' ? '' : 'bg-red-50' }} rounded-2xl p-8 lg:p-12">
                        @if($left->title)
                            <h3 class="text-2xl font-bold mb-4 {{ $bgColor === 'dark' ? 'text-white' : 'text-gray-900' }}">{{ $left->title }}</h3>
                        @endif
                        @if($left->body)
                            <p class="leading-relaxed {{ $bgColor === 'dark' ? 'text-gray-300' : 'text-gray-600' }}">{{ $left->body }}</p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Right / text column --}}
            <div class="{{ $reverse ? 'lg:order-1' : 'lg:order-2' }} animate-on-scroll">
                @if($section->subtitle)
                    <p class="text-red-{{ $bgColor === 'dark' ? '400' : '600' }} text-sm font-semibold uppercase tracking-widest mb-3">{{ $section->subtitle }}</p>
                @endif
                @if($section->title)
                    <h2 class="text-3xl lg:text-4xl font-bold {{ $bgColor === 'dark' ? 'text-white' : 'text-gray-900' }} mb-4">{{ $section->title }}</h2>
                @endif
                <div class="w-16 h-1 bg-red-600 rounded mb-6"></div>

                @if($right?->body)
                    <div class="{{ $bgColor === 'dark' ? 'text-gray-300' : 'text-gray-600' }} leading-relaxed space-y-4">
                        {!! nl2br(e($right->body)) !!}
                    </div>
                @elseif($right?->title)
                    <h3 class="text-xl font-semibold {{ $bgColor === 'dark' ? 'text-white' : 'text-gray-900' }} mb-2">{{ $right->title }}</h3>
                @endif

                @if($right?->button_label)
                <a href="{{ $right->external_url ?? '#contact' }}"
                   class="inline-flex items-center mt-6 px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-full transition-all hover:-translate-y-0.5 hover:shadow-lg">
                    {{ $right->button_label }}
                    <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                @endif
            </div>

        </div>
    </div>
</section>
