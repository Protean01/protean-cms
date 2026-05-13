@php
    $items    = $section->items ?? collect();
    $cols     = (int)($section->settings['columns'] ?? 5);
    $colClass = match($cols) {
        2 => 'grid-cols-2',
        3 => 'grid-cols-2 md:grid-cols-3',
        4 => 'grid-cols-2 md:grid-cols-3 lg:grid-cols-4',
        6 => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-6',
        default => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-5',
    };
    $galleryImages = $items->map(fn($i) => [
        'url'     => $i->image ? Storage::url($i->image) : null,
        'alt'     => $i->title,
        'caption' => $i->subtitle,
    ])->filter(fn($i) => $i['url'])->values()->toArray();
@endphp

<section id="section-{{ $section->id }}" class="bg-white py-10 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($section->title || $section->subtitle)
        <div class="text-center mb-8 animate-on-scroll">
            @if($section->subtitle)
                <p class="text-red-600 text-sm font-semibold uppercase tracking-widest mb-2">{{ $section->subtitle }}</p>
            @endif
            @if($section->title)
                <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $section->title }}</h2>
            @endif
        </div>
        @endif

        <div
            class="grid {{ $colClass }} gap-4 lg:gap-5"
            x-data="{ images: @js($galleryImages) }">

            @foreach($items as $index => $item)
            @php
                $hasImage   = (bool)$item->image;
                $popupType  = $item->popup_type;
                $isClickable = true;
            @endphp
            <div
                class="group cursor-pointer animate-on-scroll"
                @if($popupType === 'image' || !$popupType)
                @click="$dispatch('open-image-popup', { images: images, index: {{ $index }} })"
                @elseif($popupType === 'video')
                @click="$dispatch('open-video-popup', { url: @js($item->video_url) })"
                @elseif($popupType === 'text')
                @click="$dispatch('open-text-popup', { content: @js($item->popup_content ?? $item->body) })"
                @endif>

                {{-- Card --}}
                <div class="bg-white rounded-xl overflow-hidden border border-gray-100 shadow-sm group-hover:shadow-md group-hover:border-red-100 transition-all duration-200">

                    {{-- Image area --}}
                    <div class="relative overflow-hidden bg-gray-100" style="aspect-ratio: 1 / 1;">
                        @if($hasImage)
                            <img
                                src="{{ Storage::url($item->image) }}"
                                alt="{{ $item->title }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @else
                            {{-- Placeholder when no image --}}
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif

                        {{-- Popup type badge (top-right corner) --}}
                        @if($popupType === 'video')
                        <div class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/30 transition-colors">
                            <div class="w-12 h-12 rounded-full bg-white/80 group-hover:bg-white flex items-center justify-center shadow transition-all">
                                <svg class="w-5 h-5 text-red-600 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </div>
                        @else
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors flex items-center justify-center">
                            <div class="w-10 h-10 rounded-full bg-white/0 group-hover:bg-white/80 flex items-center justify-center transition-all opacity-0 group-hover:opacity-100">
                                <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- Card footer --}}
                    <div class="px-3 py-2.5">
                        @if($item->title)
                        <p class="text-xs font-semibold text-gray-800 leading-tight truncate group-hover:text-red-600 transition-colors">
                            {{ $item->title }}
                        </p>
                        @endif
                        @if($item->subtitle)
                        <p class="text-xs text-gray-400 mt-0.5 truncate">{{ $item->subtitle }}</p>
                        @endif
                        <p class="mt-1 text-xs text-red-500 font-medium flex items-center gap-1">
                            @if($popupType === 'video')
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Watch
                            @elseif($popupType === 'text')
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Read
                            @else
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg> View
                            @endif
                        </p>
                    </div>

                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>
