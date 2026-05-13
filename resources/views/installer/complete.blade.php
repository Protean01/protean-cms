@extends('installer.layout')
@section('title', 'Installation Complete')
@section('step', 4)

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden text-center">

    <div class="px-8 py-14">
        <div class="w-20 h-20 bg-green-100 rounded-full mx-auto mb-6 flex items-center justify-center">
            <svg class="w-10 h-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-3">Installation Complete!</h1>
        <p class="text-gray-500 text-sm leading-relaxed max-w-sm mx-auto mb-8">
            Protean CMS has been installed successfully. Sign in with the administrator account you just created to get started.
        </p>

        <a href="{{ url('/login') }}"
           class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-semibold px-8 py-3 rounded-lg transition-colors text-sm">
            Sign In to Admin Panel
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    <div class="px-8 py-5 bg-gray-50 border-t border-gray-100">
        <p class="text-xs text-gray-400">
            A lock file has been written to <code class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">storage/app/installed.lock</code>.
            Delete it only if you need to re-run the installer.
        </p>
    </div>

</div>

<script>
    // Auto-redirect after 5 seconds
    setTimeout(() => window.location = '{{ url("/login") }}', 5000);
</script>
@endsection
