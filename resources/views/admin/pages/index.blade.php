@extends('admin.layouts.app')
@section('title', 'Pages')
@section('heading', 'Pages')

@section('header-actions')
    <a href="{{ route('admin.pages.create') }}"
       class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
        + New Page
    </a>
@endsection

@section('content')
<div class="mt-2 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-5 py-3 font-medium text-gray-600">Title</th>
                <th class="text-left px-5 py-3 font-medium text-gray-600">Slug</th>
                <th class="text-left px-5 py-3 font-medium text-gray-600">Level</th>
                <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                <th class="text-left px-5 py-3 font-medium text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($pages as $page)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $page->title }}</td>
                    <td class="px-5 py-3 text-gray-500">/{{ $page->slug }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-medium">L{{ $page->page_level }}</span>
                    </td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            {{ $page->status === 'published' ? 'bg-green-100 text-green-700' : ($page->status === 'archived' ? 'bg-gray-100 text-gray-500' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ $page->status }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.pages.sections.index', $page) }}" class="text-blue-600 hover:underline text-xs">Sections</a>
                            <a href="{{ route('admin.pages.edit', $page) }}" class="text-gray-600 hover:underline text-xs">Edit</a>
                            <form action="{{ route('admin.pages.duplicate', $page) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-gray-600 hover:underline text-xs">Duplicate</button>
                            </form>
                            <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this page and all its sections?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline text-xs">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                {{-- L2 children --}}
                @foreach ($page->children as $child)
                    <tr class="hover:bg-gray-50 bg-gray-50/50">
                        <td class="px-5 py-2.5 text-gray-700 pl-10">↳ {{ $child->title }}</td>
                        <td class="px-5 py-2.5 text-gray-400">/{{ $child->slug }}</td>
                        <td class="px-5 py-2.5">
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-medium">L{{ $child->page_level }}</span>
                        </td>
                        <td class="px-5 py-2.5">
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                {{ $child->status === 'published' ? 'bg-green-100 text-green-700' : ($child->status === 'archived' ? 'bg-gray-100 text-gray-500' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ $child->status }}
                            </span>
                        </td>
                        <td class="px-5 py-2.5">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.pages.sections.index', $child) }}" class="text-blue-600 hover:underline text-xs">Sections</a>
                                <a href="{{ route('admin.pages.edit', $child) }}" class="text-gray-600 hover:underline text-xs">Edit</a>
                                <form action="{{ route('admin.pages.destroy', $child) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Delete this page?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline text-xs">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    {{-- L3 children --}}
                    @foreach ($child->children as $grandchild)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-2.5 text-gray-600 pl-16">↳ {{ $grandchild->title }}</td>
                            <td class="px-5 py-2.5 text-gray-400">/{{ $grandchild->slug }}</td>
                            <td class="px-5 py-2.5">
                                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-medium">L{{ $grandchild->page_level }}</span>
                            </td>
                            <td class="px-5 py-2.5">
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                    {{ $grandchild->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $grandchild->status }}
                                </span>
                            </td>
                            <td class="px-5 py-2.5">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.pages.sections.index', $grandchild) }}" class="text-blue-600 hover:underline text-xs">Sections</a>
                                    <a href="{{ route('admin.pages.edit', $grandchild) }}" class="text-gray-600 hover:underline text-xs">Edit</a>
                                    <form action="{{ route('admin.pages.destroy', $grandchild) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this page?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:underline text-xs">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-gray-400 text-sm">
                        No pages yet. <a href="{{ route('admin.pages.create') }}" class="text-red-600 hover:underline">Create the first page</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
