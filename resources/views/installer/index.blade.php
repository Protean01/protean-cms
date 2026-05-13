@extends('installer.layout')
@section('title', 'Requirements Check')
@section('step', 1)

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="px-8 py-7 border-b border-gray-100">
        <h1 class="text-xl font-bold text-gray-900">Welcome to Protean CMS</h1>
        <p class="text-gray-500 text-sm mt-1">
            Let's make sure your server meets the requirements before we begin.
        </p>
    </div>

    <div class="px-8 py-6 space-y-3">
        @foreach($checks as $label => $passed)
            <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
                <span class="text-sm text-gray-700">{{ $label }}</span>
                @if($passed)
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-green-700 bg-green-50 px-2.5 py-1 rounded-full">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        Passed
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-red-700 bg-red-50 px-2.5 py-1 rounded-full">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Failed
                    </span>
                @endif
            </div>
        @endforeach
    </div>

    <div class="px-8 py-6 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
        @if(! $allPassed)
            <p class="text-sm text-red-600 font-medium">
                Please resolve the failed requirements before continuing.
            </p>
            <a href="{{ url('/install') }}"
               class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                Re-check
            </a>
        @else
            <p class="text-sm text-green-700 font-medium">All requirements passed!</p>
            <a href="{{ url('/install/database') }}"
               class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition-colors">
                Continue
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @endif
    </div>

</div>
@endsection
