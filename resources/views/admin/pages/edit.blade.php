@extends('admin.layouts.app')
@section('title', 'Edit Page')
@section('heading', 'Edit: ' . $page->title)

@section('header-actions')
    <a href="{{ route('admin.pages.sections.index', $page) }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
        Manage Sections
    </a>
@endsection

@section('content')
<div class="mt-2 max-w-2xl">
    <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-5">
        @csrf @method('PUT')
        @include('admin.pages._form', compact('page'))
        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-5 py-2 rounded-md transition-colors">
                Save Changes
            </button>
            <a href="{{ route('admin.pages.index') }}" class="text-sm text-gray-500 hover:underline">Back to Pages</a>
        </div>
    </form>
</div>
@endsection
