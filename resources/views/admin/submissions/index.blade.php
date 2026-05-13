@extends('admin.layouts.app')
@section('title', 'Submissions')
@section('heading', 'Form Submissions')

@section('content')
<div class="mt-2 space-y-4">

    {{-- Counts --}}
    <div class="flex gap-4 text-sm">
        <a href="{{ route('admin.submissions.index') }}"
           class="px-3 py-1.5 rounded-md font-medium {{ ! request('status') ? 'bg-gray-800 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            All
        </a>
        <a href="{{ route('admin.submissions.index', ['status' => 'new']) }}"
           class="px-3 py-1.5 rounded-md font-medium {{ request('status') === 'new' ? 'bg-red-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            New <span class="ml-1 text-xs">({{ $counts['new'] }})</span>
        </a>
        <a href="{{ route('admin.submissions.index', ['status' => 'read']) }}"
           class="px-3 py-1.5 rounded-md font-medium {{ request('status') === 'read' ? 'bg-gray-800 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            Read
        </a>
        <a href="{{ route('admin.submissions.index', ['status' => 'archived']) }}"
           class="px-3 py-1.5 rounded-md font-medium {{ request('status') === 'archived' ? 'bg-gray-800 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            Archived
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Name</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Type</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Email</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Date</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($submissions as $sub)
                    <tr class="hover:bg-gray-50 {{ $sub->isNew() ? 'font-medium' : '' }}">
                        <td class="px-5 py-3 text-gray-900">{{ $sub->name ?? '—' }}</td>
                        <td class="px-5 py-3">
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">{{ $sub->form_type }}</span>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $sub->email ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-400 text-xs">{{ $sub->created_at->format('d M Y H:i') }}</td>
                        <td class="px-5 py-3">
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                {{ $sub->status === 'new' ? 'bg-red-100 text-red-700' : ($sub->status === 'archived' ? 'bg-gray-100 text-gray-400' : 'bg-gray-100 text-gray-600') }}">
                                {{ $sub->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.submissions.show', $sub) }}" class="text-blue-600 hover:underline text-xs">View</a>
                                <form action="{{ route('admin.submissions.destroy', $sub) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Delete this submission?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline text-xs">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-gray-400 text-sm">No submissions.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $submissions->links() }}
</div>
@endsection
