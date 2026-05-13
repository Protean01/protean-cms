<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', ($page->seo_title ?? $page->title ?? '') . ($website?->name ? ' — ' . $website->name : ''))</title>
    <meta name="description" content="@yield('description', $page->seo_description ?? $website?->seo_defaults['default_description'] ?? '')">

    @if($website?->favicon)
        <link rel="icon" type="image/x-icon" href="{{ Storage::url($website->favicon) }}">
    @endif

    @if($website?->theme_settings['font_heading'] ?? null)
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{ urlencode($website->theme_settings['font_heading']) }}:wght@400;500;600;700&family={{ urlencode($website->theme_settings['font_body'] ?? 'Figtree') }}:wght@400;500;600&display=swap">
    @endif

    <style>
        :root {
            --color-primary:   {{ $website?->theme_settings['primary_color']    ?? '#dc2626' }};
            --color-secondary: {{ $website?->theme_settings['secondary_color']  ?? '#111827' }};
            --color-accent:    {{ $website?->theme_settings['accent_color']     ?? '#f59e0b' }};
            --header-bg:       {{ $website?->theme_settings['header_bg_color']  ?? '#ffffff' }};
            --header-link:     {{ $website?->theme_settings['header_link_color'] ?? '#374151' }};
            @if($website?->theme_settings['font_heading'] ?? null)
            --font-heading: '{{ $website->theme_settings['font_heading'] }}', sans-serif;
            @endif
            @if($website?->theme_settings['font_body'] ?? null)
            --font-body: '{{ $website->theme_settings['font_body'] }}', sans-serif;
            @endif
        }

        /* Header nav theming */
        .nav-link { color: var(--header-link); }
        .nav-link:hover,
        .nav-link.active { color: var(--color-primary); }
        .nav-dropdown-item { color: var(--header-link); }
        .nav-dropdown-item:hover {
            color: var(--color-primary);
            background-color: color-mix(in srgb, var(--color-primary) 8%, transparent);
        }
        .nav-cta { background-color: var(--color-primary); color: #fff; }
        .nav-cta:hover { filter: brightness(0.88); }

        /* Flip card */
        .flip-card { perspective: 1000px; }
        .flip-card-inner {
            position: relative; transition: transform 0.6s;
            transform-style: preserve-3d; height: 100%;
        }
        .flip-card:hover .flip-card-inner,
        .flip-card.flipped .flip-card-inner { transform: rotateY(180deg); }
        .flip-card-front, .flip-card-back {
            position: absolute; inset: 0; backface-visibility: hidden;
        }
        .flip-card-back { transform: rotateY(180deg); }

        /* Scroll fade-in (when animations enabled) */
        @if($website?->theme_settings['animations'] ?? true)
        .animate-on-scroll { opacity: 0; transform: translateY(24px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .animate-on-scroll.visible { opacity: 1; transform: translateY(0); }
        @endif

        /* Custom CSS */
        {!! $website?->theme_settings['custom_css'] ?? '' !!}
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body
    class="font-sans antialiased text-gray-800 bg-white"
    x-data="{
        popupOpen: false,
        popupType: null,
        popupContent: '',
        popupVideoUrl: '',
        popupImages: [],
        popupImageIndex: 0,
        openTextPopup(content) {
            this.popupType = 'text';
            this.popupContent = content;
            this.popupOpen = true;
        },
        openImagePopup(images, index) {
            this.popupType = 'image';
            this.popupImages = images;
            this.popupImageIndex = index;
            this.popupOpen = true;
        },
        openVideoPopup(url) {
            this.popupType = 'video';
            this.popupVideoUrl = url;
            this.popupOpen = true;
        },
        closePopup() {
            this.popupOpen = false;
            this.popupVideoUrl = '';
        }
    }"
    @open-text-popup.window="openTextPopup($event.detail.content)"
    @open-image-popup.window="openImagePopup($event.detail.images, $event.detail.index)"
    @open-video-popup.window="openVideoPopup($event.detail.url)"
    @keydown.escape.window="closePopup()">

    @if($website?->theme_settings['show_topbar'] ?? true)
        @include('public.partials.topbar')
    @endif
    @include('public.partials.header')

    <main id="main-content">
        @yield('content')
    </main>

    @include('public.partials.footer')

    {{-- Global popup modal --}}
    @include('public.sections._popup')

    @if($website?->theme_settings['animations'] ?? true)
    <script>
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
        }, { threshold: 0.1 });
        document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));
    </script>
    @endif

    @stack('scripts')
</body>
</html>
