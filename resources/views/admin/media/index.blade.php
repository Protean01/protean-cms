@extends('admin.layouts.app')
@section('title', 'Media Library')
@section('heading', 'Media Library')

@section('header-actions')
    <button type="button" onclick="document.getElementById('upload-form').classList.toggle('hidden')"
            class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
        + Upload Files
    </button>
@endsection

@section('content')
<div class="mt-2 space-y-4">

    {{-- Upload panel --}}
    <div id="upload-form" class="hidden bg-white rounded-lg shadow-sm border border-gray-200 p-5">
        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Files <span class="text-red-500">*</span></label>
                <input type="file" name="files[]" multiple required
                       class="w-full text-sm text-gray-600 border border-gray-300 rounded-md px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Alt Text</label>
                    <input type="text" name="alt_text" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Category</label>
                    <input type="text" name="category" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
            </div>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
                Upload
            </button>
        </form>
    </div>

    {{-- Filter --}}
    <form method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search files..."
               class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 w-64">
        <select name="type" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            <option value="">All Types</option>
            <option value="image"    {{ request('type') === 'image'    ? 'selected' : '' }}>Images</option>
            <option value="video"    {{ request('type') === 'video'    ? 'selected' : '' }}>Videos</option>
            <option value="document" {{ request('type') === 'document' ? 'selected' : '' }}>Documents</option>
        </select>
        <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white text-sm px-4 py-2 rounded-md transition-colors">Filter</button>
    </form>

    {{-- Grid --}}
    <div class="grid grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3">
        @forelse ($media as $file)
            <div class="group relative bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm" x-data="{ open: false }">
                @if ($file->isImage())
                    <img src="{{ Storage::url($file->file_path) }}" alt="{{ $file->alt_text }}"
                         class="w-full aspect-square object-cover">
                @else
                    <div class="w-full aspect-square flex items-center justify-center bg-gray-100 text-gray-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif
                <div class="p-2">
                    <p class="text-xs text-gray-600 truncate">{{ $file->file_name }}</p>
                    <p class="text-xs text-gray-400">{{ $file->humanSize() }}</p>
                </div>
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                    <button @click="open = true" class="text-white text-xs bg-blue-600 px-2 py-1 rounded">Edit</button>
                    <form action="{{ route('admin.media.destroy', $file) }}" method="POST" class="inline"
                          onsubmit="return confirm('Delete this file?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-white text-xs bg-red-600 px-2 py-1 rounded">Delete</button>
                    </form>
                </div>
                {{-- Edit modal --}}
                <div x-show="open" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-lg w-80 p-5 space-y-3">
                        <h3 class="font-medium text-gray-800 text-sm">Edit Media</h3>
                        <form action="{{ route('admin.media.update', $file) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Alt Text</label>
                                    <input type="text" name="alt_text" value="{{ $file->alt_text }}"
                                           class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Caption</label>
                                    <input type="text" name="caption" value="{{ $file->caption }}"
                                           class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Category</label>
                                    <input type="text" name="category" value="{{ $file->category }}"
                                           class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                                </div>
                            </div>
                            <div class="flex gap-2 mt-4">
                                <button type="submit" class="bg-red-600 text-white text-xs px-4 py-1.5 rounded-md">Save</button>
                                <button type="button" @click="open = false" class="text-gray-500 text-xs px-4 py-1.5 rounded-md border border-gray-300">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-gray-400 text-sm py-10">No media files yet.</div>
        @endforelse
    </div>

    {{ $media->links() }}
</div>
@endsection
