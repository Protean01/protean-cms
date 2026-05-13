@extends('installer.layout')
@section('title', 'Database Configuration')
@section('step', 2)

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden"
     x-data="dbForm()">

    <div class="px-8 py-7 border-b border-gray-100">
        <h1 class="text-xl font-bold text-gray-900">Database & Application Setup</h1>
        <p class="text-gray-500 text-sm mt-1">
            Enter your database credentials. The installer will create all required tables automatically.
        </p>
    </div>

    <form method="POST" action="{{ url('/install/database') }}" id="db-form">
        @csrf

        {{-- Validation error --}}
        @if($errors->has('db_error'))
            <div class="mx-8 mt-6 flex items-start gap-3 bg-red-50 border border-red-200 text-red-800 text-sm rounded-lg px-4 py-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ $errors->first('db_error') }}</span>
            </div>
        @endif

        <div class="px-8 py-6 space-y-6">

            {{-- Application --}}
            <div>
                <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-4">Application</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Site Name</label>
                        <input type="text" name="app_name" x-model="appName"
                               value="{{ old('app_name', $defaults['app_name']) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent @error('app_name') border-red-400 @enderror"
                               placeholder="My Website" required>
                        @error('app_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Application URL</label>
                        <input type="url" name="app_url" x-model="appUrl"
                               value="{{ old('app_url', $defaults['app_url']) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent @error('app_url') border-red-400 @enderror"
                               placeholder="https://example.com" required>
                        @error('app_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            {{-- Database --}}
            <div>
                <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-4">Database</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Host</label>
                        <input type="text" name="db_host" x-model="host"
                               value="{{ old('db_host', $defaults['db_host']) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                               placeholder="127.0.0.1" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Port</label>
                        <input type="number" name="db_port" x-model="port"
                               value="{{ old('db_port', $defaults['db_port']) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                               placeholder="3306" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Database Name</label>
                        <input type="text" name="db_database" x-model="database"
                               value="{{ old('db_database', $defaults['db_database']) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent @error('db_database') border-red-400 @enderror"
                               placeholder="protean_cms" required>
                        @error('db_database')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Username</label>
                        <input type="text" name="db_username" x-model="username"
                               value="{{ old('db_username', $defaults['db_username']) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                               placeholder="root" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                        <input type="password" name="db_password" x-model="password"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                               placeholder="Leave blank if none">
                    </div>
                </div>

                {{-- Test connection --}}
                <div class="mt-4 flex items-center gap-3">
                    <button type="button" x-on:click="testConnection()"
                            :disabled="testing"
                            class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 disabled:opacity-50 disabled:cursor-not-allowed text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        <svg x-show="! testing" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <svg x-show="testing" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        <span x-text="testing ? 'Testing...' : 'Test Connection'"></span>
                    </button>

                    <div x-show="testStatus !== null" x-cloak>
                        <span x-show="testStatus?.success"
                              class="inline-flex items-center gap-1.5 text-xs font-medium text-green-700 bg-green-50 px-3 py-1.5 rounded-full">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span x-text="testStatus?.message"></span>
                        </span>
                        <span x-show="! testStatus?.success"
                              class="text-xs text-red-600 font-medium" x-text="testStatus?.message"></span>
                    </div>
                </div>
            </div>

        </div>

        <div class="px-8 py-6 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
            <a href="{{ url('/install') }}" class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                ← Back
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors">
                Run Installation
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

    </form>
</div>

@push('scripts')
<script>
function dbForm() {
    return {
        appName:  '{{ addslashes(old('app_name', $defaults['app_name'])) }}',
        appUrl:   '{{ addslashes(old('app_url', $defaults['app_url'])) }}',
        host:     '{{ addslashes(old('db_host', $defaults['db_host'])) }}',
        port:     '{{ old('db_port', $defaults['db_port']) }}',
        database: '{{ addslashes(old('db_database', $defaults['db_database'])) }}',
        username: '{{ addslashes(old('db_username', $defaults['db_username'])) }}',
        password: '',
        testing:    false,
        testStatus: null,

        async testConnection() {
            this.testing    = true;
            this.testStatus = null;

            try {
                const resp = await fetch('/install/test-connection', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        db_host:     this.host,
                        db_port:     this.port,
                        db_database: this.database,
                        db_username: this.username,
                        db_password: this.password,
                    }),
                });

                const data       = await resp.json();
                this.testStatus  = { success: data.success, message: data.message };
            } catch (e) {
                this.testStatus = { success: false, message: 'Request failed — check console.' };
            }

            this.testing = false;
        },
    };
}
</script>
@endpush
@endsection
