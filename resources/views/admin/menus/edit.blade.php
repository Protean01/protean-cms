@extends('admin.layouts.app')
@section('title', 'Edit Menu')
@section('heading', 'Menu: ' . $menu->title)

@section('content')
<div class="mt-2 grid grid-cols-3 gap-6">

    {{-- Menu settings --}}
    <div class="col-span-1">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
            <h3 class="font-medium text-gray-800 text-sm mb-4">Menu Settings</h3>
            <form action="{{ route('admin.menus.update', $menu) }}" method="POST" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Title</label>
                    <input type="text" name="title" value="{{ $menu->title }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Location</label>
                    <select name="location" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="primary" {{ $menu->location === 'primary' ? 'selected' : '' }}>Primary</option>
                        <option value="footer"  {{ $menu->location === 'footer'  ? 'selected' : '' }}>Footer</option>
                        <option value="social"  {{ $menu->location === 'social'  ? 'selected' : '' }}>Social</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="active"   {{ $menu->status === 'active'   ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $menu->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-gray-700 hover:bg-gray-800 text-white text-sm font-medium py-2 rounded-md transition-colors">
                    Save Settings
                </button>
            </form>
        </div>

        {{-- Add item --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mt-4">
            <h3 class="font-medium text-gray-800 text-sm mb-4">Add Item</h3>
            <form action="{{ route('admin.menus.items.store', $menu) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Label <span class="text-red-500">*</span></label>
                    <input type="text" name="label" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Link to Page</label>
                    <select name="page_id" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="">— Custom URL —</option>
                        @foreach ($pages as $page)
                            <option value="{{ $page->id }}">[L{{ $page->page_level }}] {{ $page->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Custom URL</label>
                    <input type="text" name="url"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Target</label>
                    <select name="target" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="_self">Same Tab</option>
                        <option value="_blank">New Tab</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-medium py-2 rounded-md transition-colors">
                    Add Item
                </button>
            </form>
        </div>
    </div>

    {{-- Items list --}}
    <div class="col-span-2">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-medium text-gray-800 text-sm">Menu Items</h3>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($menu->allItems as $item)
                    <div class="flex items-center justify-between px-5 py-3">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $item->label }}</p>
                            <p class="text-xs text-gray-400">{{ $item->resolvedUrl() }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs {{ $item->status === 'active' ? 'text-green-600' : 'text-gray-400' }}">{{ $item->status }}</span>
                            <form action="{{ route('admin.menu-items.destroy', $item) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Remove this item?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline text-xs">Remove</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-gray-400 text-sm">No items. Add some from the left panel.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
