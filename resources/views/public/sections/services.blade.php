@php
    $items    = $section->items ?? collect();
    $cols     = (int)($section->settings['columns'] ?? 3);
    $colClass = match($cols) {
        2 => 'sm:grid-cols-2',
        4 => 'sm:grid-cols-2 lg:grid-cols-4',
        default => 'sm:grid-cols-2 lg:grid-cols-3',
    };
    $style = $section->settings['style'] ?? 'cards';
@endphp

<section id="section-{{ $section->id }}" class="bg-white py-16 lg:py-24">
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

        <div class="grid grid-cols-1 {{ $colClass }} gap-8">
            @foreach($items as $item)
            <div
                class="group p-6 rounded-xl border border-gray-100 hover:border-red-200 hover:shadow-lg transition-all duration-300 animate-on-scroll {{ $item->hasPopup() ? 'cursor-pointer' : '' }}"
                @if($item->popup_type === 'text')
                @click="$dispatch('open-text-popup', { content: @js($item->popup_content) })"
                @elseif($item->popup_type === 'video')
                @click="$dispatch('open-video-popup', { url: @js($item->video_url) })"
                @endif>

                {{-- Icon or image --}}
                @if($item->image)
                    <div class="w-14 h-14 rounded-lg overflow-hidden mb-5">
                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="w-12 h-12 rounded-lg bg-red-50 group-hover:bg-red-600 flex items-center justify-center mb-5 transition-colors duration-300">
                        <svg class="w-6 h-6 text-red-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                @endif

                <h3 class="font-bold text-gray-900 text-lg mb-2 group-hover:text-red-600 transition-colors">{{ $item->title }}</h3>

                @if($item->subtitle)
                    <p class="text-sm text-red-500 font-medium mb-2">{{ $item->subtitle }}</p>
                @endif

                @if($item->body)
                    <p class="text-sm text-gray-500 leading-relaxed">{{ Str::limit($item->body, 150) }}</p>
                @endif

                @if($item->button_label && $item->external_url)
                    <a href="{{ $item->external_url }}" class="inline-flex items-center mt-4 text-sm font-medium text-red-600 hover:text-red-700" @click.stop>
                        {{ $item->button_label }}
                        <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                @elseif($item->hasPopup())
                    <p class="mt-4 text-sm text-red-600 font-medium opacity-0 group-hover:opacity-100 transition-opacity">Learn more →</p>
                @endif

            </div>
            @endforeach
        </div>

    </div>
</section>
