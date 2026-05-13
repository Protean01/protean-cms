@php
    $items = $section->items ?? collect();
    $item  = $items->first();
    $url   = $item?->video_url ?? $section->settings['url'] ?? null;
    $isEmbed = $url && (str_contains($url, 'youtube') || str_contains($url, 'youtu.be') || str_contains($url, 'vimeo'));
@endphp

<section id="section-{{ $section->id }}" class="bg-gray-900 py-16 lg:py-24">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($section->title || $section->subtitle)
        <div class="text-center mb-10 animate-on-scroll">
            @if($section->subtitle)
                <p class="text-red-400 text-sm font-semibold uppercase tracking-widest mb-3">{{ $section->subtitle }}</p>
            @endif
            @if($section->title)
                <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">{{ $section->title }}</h2>
            @endif
        </div>
        @endif

        @if($url)
        <div class="rounded-2xl overflow-hidden shadow-2xl animate-on-scroll">
            @if($isEmbed)
            <div class="aspect-video">
                <iframe
                    src="{{ str_contains($url, 'youtu.be')
                        ? str_replace('youtu.be/', 'www.youtube.com/embed/', $url)
                        : (str_contains($url, 'watch?v=')
                            ? str_replace('watch?v=', 'embed/', $url)
                            : $url) }}"
                    class="w-full h-full"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
            </div>
            @else
            <div class="aspect-video">
                <video src="{{ $url }}" controls class="w-full h-full bg-black"
                       @if($item?->image) poster="{{ Storage::url($item->image) }}" @endif>
                </video>
            </div>
            @endif
        </div>

        @if($item?->body)
        <p class="text-gray-400 text-center mt-6 text-sm">{{ $item->body }}</p>
        @endif
        @endif

    </div>
</section>
