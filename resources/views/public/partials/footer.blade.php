@php
    $contact = $website?->contact_info ?? [];
    $seo     = $website?->seo_defaults ?? [];
@endphp

<footer class="bg-gray-900 text-gray-300 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

            {{-- Brand column --}}
            <div class="lg:col-span-2">
                <a href="{{ route('home') }}" class="inline-block mb-4">
                    @if($website?->logo)
                        <img src="{{ Storage::url($website->logo) }}" alt="{{ $website->name }}" class="h-10 w-auto brightness-0 invert">
                    @else
                        <span class="text-xl font-bold text-white">{{ $website?->name ?? config('app.name') }}</span>
                    @endif
                </a>
                @if($seo['footer_tagline'] ?? $seo['default_description'] ?? null)
                    <p class="text-sm text-gray-400 leading-relaxed max-w-sm">{{ $seo['footer_tagline'] ?? $seo['default_description'] }}</p>
                @endif

                {{-- Social links --}}
                @if($contact)
                <div class="flex gap-3 mt-5">
                    @foreach(['facebook','twitter','linkedin','instagram','youtube'] as $platform)
                        @if(!empty($contact[$platform]))
                        <a href="{{ $contact[$platform] }}" target="_blank" rel="noopener"
                           class="w-8 h-8 rounded-full bg-gray-700 hover:bg-red-600 flex items-center justify-center transition-colors" aria-label="{{ ucfirst($platform) }}">
                            <svg class="w-4 h-4 fill-current text-white" viewBox="0 0 24 24">
                                @if($platform === 'facebook')
                                    <path d="M24 12.073C24 5.40501 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.927-1.956 1.874v2.25h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/>
                                @elseif($platform === 'twitter')
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                @elseif($platform === 'linkedin')
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                @elseif($platform === 'instagram')
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                                @elseif($platform === 'youtube')
                                    <path d="M23.495 6.205a3.007 3.007 0 00-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 00.527 6.205a31.247 31.247 0 00-.522 5.805 31.247 31.247 0 00.522 5.783 3.007 3.007 0 002.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 002.088-2.088 31.247 31.247 0 00.5-5.783 31.247 31.247 0 00-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/>
                                @endif
                            </svg>
                        </a>
                        @endif
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Footer nav links --}}
            @if($footerMenu && $footerMenu->items->count())
            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    @foreach($footerMenu->items as $item)
                    <li>
                        <a href="{{ $item->resolvedUrl() }}" target="{{ $item->target ?? '_self' }}"
                           class="text-sm text-gray-400 hover:text-white transition-colors">{{ $item->label }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Contact info --}}
            @if($contact)
            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Contact</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    @if(!empty($contact['address']))
                    <li class="flex gap-2">
                        <svg class="w-4 h-4 text-red-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ $contact['address'] }}</span>
                    </li>
                    @endif
                    @if(!empty($contact['phone']))
                    <li class="flex gap-2">
                        <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="tel:{{ $contact['phone'] }}" class="hover:text-white transition-colors">{{ $contact['phone'] }}</a>
                    </li>
                    @endif
                    @if(!empty($contact['email']))
                    <li class="flex gap-2">
                        <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ $contact['email'] }}" class="hover:text-white transition-colors">{{ $contact['email'] }}</a>
                    </li>
                    @endif
                </ul>
            </div>
            @endif

        </div>

        <div class="border-t border-gray-800 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-500">
            <span>&copy; {{ date('Y') }} {{ $website?->name ?? config('app.name') }}. All rights reserved.</span>
            <span>Powered by <a href="#" class="text-gray-400 hover:text-white transition-colors">Protean CMS</a></span>
        </div>
    </div>
</footer>
