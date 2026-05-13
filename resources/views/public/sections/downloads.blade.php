@php
    $items = $section->items ?? collect();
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

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($items as $item)
            @php
                $downloadUrl = $item->download_url ?? ($item->image ? Storage::url($item->image) : null);
                $ext = $downloadUrl ? strtoupper(pathinfo($downloadUrl, PATHINFO_EXTENSION)) : 'FILE';
                $colorClass = match($ext) {
                    'PDF'  => 'bg-red-50 text-red-600 border-red-100',
                    'DOC', 'DOCX' => 'bg-blue-50 text-blue-600 border-blue-100',
                    'XLS', 'XLSX' => 'bg-green-50 text-green-600 border-green-100',
                    'PPT', 'PPTX' => 'bg-orange-50 text-orange-600 border-orange-100',
                    'ZIP' => 'bg-gray-50 text-gray-600 border-gray-200',
                    default => 'bg-gray-50 text-gray-600 border-gray-200',
                };
            @endphp
            <div class="border border-gray-100 rounded-xl p-5 hover:shadow-md transition-all animate-on-scroll group">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-lg {{ $colorClass }} border flex items-center justify-center shrink-0 font-bold text-xs">
                        {{ $ext }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-900 text-sm mb-1 group-hover:text-red-600 transition-colors">{{ $item->title }}</h3>
                        @if($item->subtitle)
                            <p class="text-xs text-gray-500 mb-3">{{ $item->subtitle }}</p>
                        @elseif($item->body)
                            <p class="text-xs text-gray-500 mb-3">{{ Str::limit($item->body, 80) }}</p>
                        @endif
                        @if($downloadUrl)
                        <a href="{{ $downloadUrl }}"
                           download
                           class="inline-flex items-center text-xs font-semibold text-red-600 hover:text-red-700 gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            {{ $item->button_label ?? 'Download' }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>
