@php
    $items   = $section->items ?? collect();
    $cols    = $section->settings['columns'] ?? 3;
    $colClass = match((int)$cols) {
        2 => 'sm:grid-cols-2',
        4 => 'sm:grid-cols-2 lg:grid-cols-4',
        default => 'sm:grid-cols-2 lg:grid-cols-3',
    };
    $cardHeight = $section->settings['card_height'] ?? 'h-72';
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

        <div class="grid grid-cols-1 {{ $colClass }} gap-6">
            @foreach($items as $item)
            @php
                $hasPopup = $item->popup_type && $item->popup_type !== 'text';
                $hasFlipBack = $item->popup_content;
            @endphp
            <div
                class="flip-card {{ $cardHeight }} animate-on-scroll group cursor-pointer"
                @if($hasPopup && $item->popup_type === 'image')
                @click="$dispatch('open-image-popup', {
                    images: [{ url: '{{ $item->image ? Storage::url($item->image) : '' }}', alt: @js($item->title), caption: @js($item->subtitle) }],
                    index: 0
                })"
                @elseif($hasPopup && $item->popup_type === 'video')
                @click="$dispatch('open-video-popup', { url: @js($item->video_url) })"
                @endif>

                <div class="flip-card-inner rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-shadow">

                    {{-- Front --}}
                    <div class="flip-card-front bg-white flex flex-col">
                        @if($item->image)
                            <div class="flex-1 bg-cover bg-center" style="background-image: url('{{ Storage::url($item->image) }}')"></div>
                            <div class="p-4">
                                <h3 class="font-bold text-gray-900">{{ $item->title }}</h3>
                                @if($item->subtitle)
                                    <p class="text-sm text-gray-500 mt-1">{{ $item->subtitle }}</p>
                                @endif
                            </div>
                        @else
                            <div class="flex-1 flex flex-col items-center justify-center p-6 bg-gradient-to-br from-gray-800 to-gray-900 text-white text-center">
                                <div class="w-14 h-14 rounded-full bg-red-600/20 flex items-center justify-center mb-4">
                                    <svg class="w-7 h-7 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <h3 class="font-bold text-lg">{{ $item->title }}</h3>
                                @if($item->subtitle)
                                    <p class="text-sm text-gray-400 mt-2">{{ $item->subtitle }}</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Back --}}
                    <div class="flip-card-back bg-red-600 text-white flex flex-col items-center justify-center p-6 text-center rounded-xl">
                        @if($item->popup_content)
                            <div class="text-sm leading-relaxed overflow-auto max-h-full">
                                {!! nl2br(e($item->popup_content)) !!}
                            </div>
                        @else
                            <p class="text-sm">{{ $item->body }}</p>
                        @endif
                        @if($item->button_label)
                        <a href="{{ $item->external_url ?? '#' }}"
                           class="mt-4 inline-flex items-center px-4 py-2 border-2 border-white text-white hover:bg-white hover:text-red-600 text-sm font-semibold rounded-full transition-colors"
                           @click.stop>
                            {{ $item->button_label }}
                        </a>
                        @endif
                    </div>

                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>
