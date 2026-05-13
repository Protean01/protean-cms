@extends('admin.layouts.app')
@section('title', 'Edit Section')
@section('heading', 'Edit Section')

@section('content')
<div class="mt-2 max-w-xl">
    <form action="{{ route('admin.sections.update', $section) }}" method="POST" class="space-y-5">
        @csrf @method('PUT')

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Section Type</label>
                <input type="text" value="{{ $section->section_type }}" disabled
                       class="w-full border border-gray-200 rounded-md px-3 py-2 text-sm bg-gray-50 text-gray-500">
                <input type="hidden" name="section_type" value="{{ $section->section_type }}">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title', $section->title) }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $section->subtitle) }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="active"   {{ $section->status === 'active'   ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $section->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-5 py-2 rounded-md transition-colors">
                Save
            </button>
            <a href="{{ route('admin.pages.sections.index', $section->page_id) }}" class="text-sm text-gray-500 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection
