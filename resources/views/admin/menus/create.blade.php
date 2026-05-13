@extends('admin.layouts.app')
@section('title', 'New Menu')
@section('heading', 'New Menu')

@section('content')
<div class="mt-2 max-w-md">
    <form action="{{ route('admin.menus.store') }}" method="POST"
          class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Title <span class="text-red-500">*</span></label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Location <span class="text-red-500">*</span></label>
            <select name="location" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="primary">Primary Navigation</option>
                <option value="footer">Footer</option>
                <option value="social">Social Links</option>
            </select>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-5 py-2 rounded-md transition-colors">
                Create Menu
            </button>
            <a href="{{ route('admin.menus.index') }}" class="text-sm text-gray-500 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection
