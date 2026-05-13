@extends('admin.layouts.app')
@section('title', 'Menus')
@section('heading', 'Menus')

@section('header-actions')
    <a href="{{ route('admin.menus.create') }}" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
        + New Menu
    </a>
@endsection

@section('content')
<div class="mt-2 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-5 py-3 font-medium text-gray-600">Title</th>
                <th class="text-left px-5 py-3 font-medium text-gray-600">Location</th>
                <th class="text-left px-5 py-3 font-medium text-gray-600">Items</th>
                <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                <th class="text-left px-5 py-3 font-medium text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($menus as $menu)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $menu->title }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $menu->location }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $menu->all_items_count }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $menu->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $menu->status }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.menus.edit', $menu) }}" class="text-blue-600 hover:underline text-xs">Edit Items</a>
                            <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this menu?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline text-xs">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-gray-400 text-sm">No menus yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
