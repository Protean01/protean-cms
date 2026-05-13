<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Under Maintenance — {{ $website->name ?? config('app.name') }}</title>
    <meta name="robots" content="noindex, nofollow">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-primary: {{ $website->theme_settings['primary_color'] ?? '#dc2626' }};
        }
    </style>
</head>
<body class="bg-gray-950 min-h-screen flex flex-col items-center justify-center px-4 font-sans antialiased text-white">

    <div class="text-center max-w-lg w-full">

        {{-- Logo --}}
        @if($website->logo)
            <img src="{{ Storage::url($website->logo) }}" alt="{{ $website->name }}"
                 class="h-12 w-auto mx-auto mb-8 opacity-90">
        @else
            <p class="text-2xl font-bold mb-8 tracking-wide" style="color: var(--color-primary)">
                {{ $website->name ?? config('app.name') }}
            </p>
        @endif

        {{-- Icon --}}
        <div class="w-20 h-20 rounded-full mx-auto mb-8 flex items-center justify-center"
             style="background: color-mix(in srgb, var(--color-primary) 15%, transparent)">
            <svg class="w-10 h-10" style="color: var(--color-primary)" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z"/>
            </svg>
        </div>

        {{-- Message --}}
        <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4 tracking-tight">
            We'll be right back
        </h1>
        <p class="text-gray-400 text-lg leading-relaxed mb-10">
            {{ $website->name ?? 'This site' }} is currently undergoing scheduled maintenance.
            We'll be back online shortly — thank you for your patience.
        </p>

        {{-- Contact info if available --}}
        @php $contact = $website->contact_info ?? []; @endphp
        @if(!empty($contact['email']) || !empty($contact['phone']))
        <div class="border border-gray-800 rounded-2xl p-6 mb-8 text-left space-y-3">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-4">Need to reach us?</p>
            @if(!empty($contact['email']))
            <a href="mailto:{{ $contact['email'] }}"
               class="flex items-center gap-3 text-sm text-gray-300 hover:text-white transition-colors group">
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0"
                     style="background: color-mix(in srgb, var(--color-primary) 15%, transparent)">
                    <svg class="w-4 h-4" style="color: var(--color-primary)" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="group-hover:underline">{{ $contact['email'] }}</span>
            </a>
            @endif
            @if(!empty($contact['phone']))
            <a href="tel:{{ $contact['phone'] }}"
               class="flex items-center gap-3 text-sm text-gray-300 hover:text-white transition-colors group">
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0"
                     style="background: color-mix(in srgb, var(--color-primary) 15%, transparent)">
                    <svg class="w-4 h-4" style="color: var(--color-primary)" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <span class="group-hover:underline">{{ $contact['phone'] }}</span>
            </a>
            @endif
        </div>
        @endif

        {{-- Admin bypass notice (only shown if user is logged in but somehow landed here) --}}
        <p class="text-xs text-gray-600">
            Administrators can <a href="{{ route('login') }}" class="text-gray-500 hover:text-gray-400 underline">sign in</a> to preview the site during maintenance.
        </p>

    </div>

</body>
</html>
