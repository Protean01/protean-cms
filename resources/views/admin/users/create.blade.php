@extends('admin.layouts.app')
@section('title', 'New User')
@section('heading', 'New User')

@section('content')
<div class="mt-2 max-w-md">
    <form action="{{ route('admin.users.store') }}" method="POST"
          class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
        @csrf
        @include('admin.users._form', ['user' => null])
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-5 py-2 rounded-md transition-colors">
                Create User
            </button>
            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection
