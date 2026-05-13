@php
    $items   = $section->items ?? collect();
    $layout  = $section->settings['layout'] ?? 'centered';
    $bgColor = $section->settings['bg_color'] ?? 'white';
    $bgClass = match($bgColor) {
        'gray'  => 'bg-gray-50',
        'dark'  => 'bg-gray-900 text-white',
        'red'   => 'bg-red-600 text-white',
        default => 'bg-white',
    };
@endphp

<section id="section-{{ $section->id }}" class="{{ $bgClass }} py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section header --}}
        @if($section->title || $section->subtitle)
        <div class="text-center mb-12 animate-on-scroll {{ $layout === 'centered' ? '' : 'lg:text-left' }}">
            @if($section->subtitle)
                <p class="text-red-{{ $bgColor === 'dark' ? '400' : '600' }} text-sm font-semibold uppercase tracking-widest mb-3">{{ $section->subtitle }}</p>
            @endif
            @if($section->title)
                <h2 class="text-3xl lg:text-4xl font-bold {{ $bgColor === 'dark' ? 'text-white' : 'text-gray-900' }} mb-4">{{ $section->title }}</h2>
            @endif
            <div class="mx-auto {{ $layout === 'centered' ? '' : 'mr-auto ml-0' }} w-16 h-1 bg-red-600 rounded"></div>
        </div>
        @endif

        @if($items->count() === 0)
            {{-- No items, just section-level content (nothing) --}}
        @elseif($items->count() === 1)
            {{-- Single item: full-width rich text --}}
            <div class="max-w-3xl {{ $layout === 'centered' ? 'mx-auto text-center' : '' }} animate-on-scroll">
                @if($items->first()->title && $items->first()->title !== $section->title)
                    <h3 class="text-xl font-semibold mb-3 {{ $bgColor === 'dark' ? 'text-white' : 'text-gray-900' }}">{{ $items->first()->title }}</h3>
                @endif
                @if($items->first()->body)
                    <div class="prose {{ $bgColor === 'dark' ? 'prose-invert' : '' }} max-w-none text-lg leading-relaxed">
                        {!! nl2br(e($items->first()->body)) !!}
                    </div>
                @endif
                @if($items->first()->button_label)
                    <div class="mt-6">
                        <a href="{{ $items->first()->external_url ?? '#contact' }}"
                           class="inline-flex items-center px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-full transition-all hover:-translate-y-0.5 hover:shadow-lg">
                            {{ $items->first()->button_label }}
                            <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                @endif
            </div>
        @elseif($items->count() === 2)
            {{-- Two items: image + text or text + text --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                @foreach($items as $item)
                <div class="animate-on-scroll">
                    @if($item->image)
                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}" class="rounded-xl shadow-lg w-full object-cover max-h-80">
                    @else
                        @if($item->title)
                            <h3 class="text-2xl font-bold mb-4 {{ $bgColor === 'dark' ? 'text-white' : 'text-gray-900' }}">{{ $item->title }}</h3>
                        @endif
                        @if($item->body)
                            <div class="text-{{ $bgColor === 'dark' ? 'gray-300' : 'gray-600' }} leading-relaxed">
                                {!! nl2br(e($item->body)) !!}
                            </div>
                        @endif
                        @if($item->button_label)
                        <a href="{{ $item->external_url ?? '#contact' }}"
                           class="inline-flex items-center mt-5 px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-full transition-all">
                            {{ $item->button_label }}
                        </a>
                        @endif
                    @endif
                </div>
                @endforeach
            </div>
        @else
            {{-- Multiple items: grid of text cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($items as $item)
                <div class="animate-on-scroll">
                    @if($item->image)
                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}" class="rounded-lg w-full object-cover h-40 mb-4">
                    @endif
                    @if($item->title)
                        <h3 class="font-semibold text-lg mb-2 {{ $bgColor === 'dark' ? 'text-white' : 'text-gray-900' }}">{{ $item->title }}</h3>
                    @endif
                    @if($item->body)
                        <p class="text-{{ $bgColor === 'dark' ? 'gray-400' : 'gray-600' }} text-sm leading-relaxed">{{ $item->body }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        @endif

    </div>
</section>
