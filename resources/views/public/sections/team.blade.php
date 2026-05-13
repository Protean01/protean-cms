@php
    $items  = $section->items ?? collect();
    $cols   = (int)($section->settings['columns'] ?? 4);
    $colClass = match($cols) {
        2 => 'sm:grid-cols-2',
        3 => 'sm:grid-cols-2 lg:grid-cols-3',
        5 => 'sm:grid-cols-3 lg:grid-cols-5',
        default => 'sm:grid-cols-2 lg:grid-cols-4',
    };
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
                class="text-center animate-on-scroll group {{ $item->hasPopup() ? 'cursor-pointer' : '' }}"
                @if($item->popup_type === 'text')
                @click="$dispatch('open-text-popup', { content: @js($item->popup_content) })"
                @elseif($item->popup_type === 'image')
                @click="$dispatch('open-image-popup', { images: [{ url: '{{ $item->image ? Storage::url($item->image) : '' }}', alt: @js($item->title) }], index: 0 })"
                @elseif($item->popup_type === 'video')
                @click="$dispatch('open-video-popup', { url: @js($item->video_url) })"
                @endif>

                {{-- Photo --}}
                <div class="relative mx-auto mb-4 w-32 h-32 rounded-full overflow-hidden ring-4 ring-gray-100 group-hover:ring-red-100 transition-all">
                    @if($item->image)
                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                    @else
                        <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                            <svg class="w-14 h-14 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                    @endif
                </div>

                {{-- Name & role --}}
                <h3 class="font-bold text-gray-900 group-hover:text-red-600 transition-colors">{{ $item->title }}</h3>
                @if($item->subtitle)
                    <p class="text-sm text-red-600 font-medium mt-0.5">{{ $item->subtitle }}</p>
                @endif
                @if($item->body)
                    <p class="text-sm text-gray-500 mt-2 leading-relaxed px-2">{{ Str::limit($item->body, 120) }}</p>
                @endif

                @if($item->hasPopup())
                    <p class="text-xs text-red-600 mt-2 opacity-0 group-hover:opacity-100 transition-opacity">View profile →</p>
                @endif

            </div>
            @endforeach
        </div>

    </div>
</section>
