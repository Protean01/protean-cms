@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="mt-2">

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        @php
            $statCards = [
                ['label' => 'Total Pages',       'value' => $stats['pages'],       'color' => 'bg-blue-500'],
                ['label' => 'Published',          'value' => $stats['published'],   'color' => 'bg-green-500'],
                ['label' => 'Media Files',        'value' => $stats['media'],       'color' => 'bg-purple-500'],
                ['label' => 'Users',              'value' => $stats['users'],       'color' => 'bg-yellow-500'],
                ['label' => 'New Submissions',    'value' => $stats['submissions'], 'color' => 'bg-red-500'],
            ];
        @endphp
        @foreach ($statCards as $card)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <div class="flex items-center gap-3">
                    <div class="w-2 h-10 {{ $card['color'] }} rounded-full"></div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $card['value'] }}</p>
                        <p class="text-xs text-gray-500">{{ $card['label'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Recent Pages --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800 text-sm">Recent Pages</h2>
                <a href="{{ route('admin.pages.index') }}" class="text-xs text-red-600 hover:underline">View all</a>
            </div>
            <ul class="divide-y divide-gray-100">
                @forelse ($recentPages as $page)
                    <li class="flex items-center justify-between px-5 py-3">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $page->title }}</p>
                            <p class="text-xs text-gray-400">/{{ $page->slug }}</p>
                        </div>
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            {{ $page->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $page->status }}
                        </span>
                    </li>
                @empty
                    <li class="px-5 py-4 text-sm text-gray-400">No pages yet.</li>
                @endforelse
            </ul>
        </div>

        {{-- Recent Submissions --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800 text-sm">Recent Submissions</h2>
                <a href="{{ route('admin.submissions.index') }}" class="text-xs text-red-600 hover:underline">View all</a>
            </div>
            <ul class="divide-y divide-gray-100">
                @forelse ($recentSubmissions as $sub)
                    <li class="flex items-center justify-between px-5 py-3">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $sub->name ?? 'Anonymous' }}</p>
                            <p class="text-xs text-gray-400">{{ $sub->form_type }} · {{ $sub->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            {{ $sub->status === 'new' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $sub->status }}
                        </span>
                    </li>
                @empty
                    <li class="px-5 py-4 text-sm text-gray-400">No submissions yet.</li>
                @endforelse
            </ul>
        </div>

    </div>
</div>
@endsection
