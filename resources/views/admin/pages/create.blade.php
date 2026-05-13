@extends('admin.layouts.app')
@section('title', 'New Page')
@section('heading', 'New Page')

@section('content')
<div class="mt-2 max-w-2xl">
    <form action="{{ route('admin.pages.store') }}" method="POST" class="space-y-5">
        @csrf
        @include('admin.pages._form', ['page' => null])
        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-5 py-2 rounded-md transition-colors">
                Create Page
            </button>
            <a href="{{ route('admin.pages.index') }}" class="text-sm text-gray-500 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection
