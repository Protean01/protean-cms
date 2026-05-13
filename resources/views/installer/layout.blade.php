<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Install') — Protean CMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { brand: '#dc2626' }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    {{-- Top bar --}}
    <header class="bg-white border-b border-gray-200 flex-shrink-0">
        <div class="max-w-2xl mx-auto px-6 h-14 flex items-center gap-3">
            <div class="w-7 h-7 bg-red-600 rounded-md flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <span class="font-bold text-gray-900">Protean <span class="text-red-600">CMS</span></span>
            <span class="text-gray-300 mx-1">/</span>
            <span class="text-gray-500 text-sm">Installation Wizard</span>
        </div>
    </header>

    {{-- Step indicators --}}
    @hasSection('step')
    <div class="bg-white border-b border-gray-100 flex-shrink-0">
        <div class="max-w-2xl mx-auto px-6 py-5">
            @php
                $currentStep = (int) $__env->yieldContent('step');
                $steps = [
                    1 => 'Requirements',
                    2 => 'Database',
                    3 => 'Administrator',
                    4 => 'Complete',
                ];
            @endphp
            <div class="flex items-center">
                @foreach($steps as $num => $label)
                    @if(! $loop->first)
                        <div class="flex-1 h-px mx-3 {{ $num <= $currentStep ? 'bg-red-500' : 'bg-gray-200' }}"></div>
                    @endif
                    <div class="flex flex-col items-center gap-1">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0
                            @if($num < $currentStep) bg-green-500 text-white
                            @elseif($num === $currentStep) bg-red-600 text-white
                            @else bg-gray-100 text-gray-400 @endif">
                            @if($num < $currentStep)
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            @else
                                {{ $num }}
                            @endif
                        </div>
                        <span class="text-xs font-medium hidden sm:block
                            @if($num === $currentStep) text-red-600
                            @elseif($num < $currentStep) text-green-600
                            @else text-gray-400 @endif">
                            {{ $label }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Page content --}}
    <main class="flex-1 py-10">
        <div class="max-w-2xl mx-auto px-6">
            @yield('content')
        </div>
    </main>

    <footer class="py-6 text-center text-xs text-gray-400 flex-shrink-0">
        Protean CMS &mdash; Installation Wizard
    </footer>

    @stack('scripts')
</body>
</html>
