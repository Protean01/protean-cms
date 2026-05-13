@extends('admin.layouts.app')
@section('title', 'Edit User')
@section('heading', 'Edit: ' . $user->name)

@section('content')
<div class="mt-2 max-w-md">
    <form action="{{ route('admin.users.update', $user) }}" method="POST"
          class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
        @csrf @method('PUT')
        @include('admin.users._form', compact('user'))
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-5 py-2 rounded-md transition-colors">
                Save Changes
            </button>
            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection
