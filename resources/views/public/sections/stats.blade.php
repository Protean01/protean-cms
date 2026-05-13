@php
    $items   = $section->items ?? collect();
    $bgDark  = $section->settings['dark'] ?? false;
@endphp

<section id="section-{{ $section->id }}" class="{{ $bgDark ? 'bg-gray-900' : 'bg-red-600' }} py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($section->title)
        <div class="text-center mb-12 animate-on-scroll">
            <h2 class="text-3xl font-bold text-white">{{ $section->title }}</h2>
            @if($section->subtitle)
                <p class="mt-2 {{ $bgDark ? 'text-gray-400' : 'text-red-100' }}">{{ $section->subtitle }}</p>
            @endif
        </div>
        @endif

        <div class="grid grid-cols-2 md:grid-cols-{{ min($items->count(), 4) }} gap-8 lg:gap-12">
            @foreach($items as $item)
            @php
                preg_match('/^(\D*)(\d[\d,.]*)(.*)$/', $item->title, $m);
                $prefix  = $m[1] ?? '';
                $numStr  = preg_replace('/[^0-9]/', '', $m[2] ?? '0');
                $suffix  = $m[3] ?? '';
                $numVal  = (int)$numStr;
            @endphp
            <div
                class="text-center animate-on-scroll counter-block"
                data-target="{{ $numVal }}"
                x-data="{ displayed: 0 }"
                x-init="
                    const target = {{ $numVal }};
                    const el = $el;
                    const obs = new IntersectionObserver(entries => {
                        entries.forEach(e => {
                            if (!e.isIntersecting) return;
                            let v = 0;
                            const step = Math.max(1, Math.ceil(target / 60));
                            const t = setInterval(() => {
                                v = Math.min(v + step, target);
                                displayed = v;
                                if (v >= target) clearInterval(t);
                            }, 25);
                            obs.unobserve(el);
                        });
                    }, { threshold: 0.5 });
                    obs.observe(el);
                ">
                <div class="text-4xl lg:text-5xl font-bold text-white mb-2">
                    {{ $prefix }}<span x-text="displayed.toLocaleString()">0</span>{{ $suffix }}
                </div>
                @if($item->subtitle)
                    <p class="text-sm font-medium {{ $bgDark ? 'text-gray-400' : 'text-red-100' }} uppercase tracking-wide">{{ $item->subtitle }}</p>
                @endif
                @if($item->body)
                    <p class="text-xs {{ $bgDark ? 'text-gray-500' : 'text-red-200' }} mt-1">{{ $item->body }}</p>
                @endif
            </div>
            @endforeach
        </div>

    </div>
</section>
