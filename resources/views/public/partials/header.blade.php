<header
    x-data="{ open: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 40"
    :class="scrolled ? 'shadow-md' : ''"
    style="background-color: var(--header-bg)"
    class="sticky top-0 z-40 transition-shadow duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                @if($website?->logo)
                    <img src="{{ Storage::url($website->logo) }}" alt="{{ $website->name }}" class="h-10 lg:h-12 w-auto object-contain">
                @else
                    <span class="text-xl font-bold" style="color: var(--color-primary)">{{ $website?->name ?? config('app.name') }}</span>
                @endif
            </a>

            {{-- Desktop nav --}}
            @if($navMenu && $navMenu->items->count())
            <nav class="hidden lg:flex items-center gap-1">
                @foreach($navMenu->items as $item)
                    @if($item->children->count())
                        <div class="relative" x-data="{ sub: false }" @mouseleave="sub = false">
                            <button
                                @mouseenter="sub = true"
                                @click="sub = !sub"
                                class="nav-link flex items-center gap-1 px-4 py-2 text-sm font-medium rounded transition-colors">
                                {{ $item->label }}
                                <svg class="w-4 h-4 transition-transform" :class="sub && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div
                                x-show="sub"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-cloak
                                class="absolute left-0 top-full mt-1 w-52 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                                @foreach($item->children as $child)
                                    <a href="{{ $child->resolvedUrl() }}"
                                       target="{{ $child->target ?? '_self' }}"
                                       class="nav-dropdown-item block px-4 py-2 text-sm transition-colors">
                                        {{ $child->label }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ $item->resolvedUrl() }}"
                           target="{{ $item->target ?? '_self' }}"
                           class="nav-link px-4 py-2 text-sm font-medium rounded transition-colors {{ request()->is(ltrim($item->resolvedUrl(), '/')) ? 'active' : '' }}">
                            {{ $item->label }}
                        </a>
                    @endif
                @endforeach
            </nav>
            @endif

            {{-- CTA button + mobile toggle --}}
            <div class="flex items-center gap-3">
                <a href="/contact"
                   class="nav-cta hidden lg:inline-flex items-center px-5 py-2 text-sm font-semibold rounded-full transition-colors">
                    Contact Us
                </a>

                {{-- Mobile hamburger --}}
                <button @click="open = !open"
                        class="nav-link lg:hidden p-2 rounded hover:bg-black/5 transition-colors"
                        aria-label="Toggle menu">
                    <svg x-show="!open" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="open" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak x-transition class="lg:hidden border-t border-black/5" style="background-color: var(--header-bg)">
        @if($navMenu && $navMenu->items->count())
            <nav class="max-w-7xl mx-auto px-4 py-3 space-y-1">
                @foreach($navMenu->items as $item)
                    <a href="{{ $item->resolvedUrl() }}"
                       target="{{ $item->target ?? '_self' }}"
                       class="nav-link block px-3 py-2 text-sm font-medium rounded transition-colors">
                        {{ $item->label }}
                    </a>
                    @foreach($item->children as $child)
                        <a href="{{ $child->resolvedUrl() }}"
                           target="{{ $child->target ?? '_self' }}"
                           class="nav-dropdown-item block px-6 py-2 text-sm rounded transition-colors">
                            {{ $child->label }}
                        </a>
                    @endforeach
                @endforeach
                <div class="pt-2 border-t border-black/5">
                    <a href="/contact" @click="open = false"
                       class="nav-cta block px-3 py-2 text-sm font-semibold rounded text-center">
                        Contact Us
                    </a>
                </div>
            </nav>
        @endif
    </div>
</header>
