@extends('admin.layouts.app')
@section('title', 'Submission')
@section('heading', 'Submission Details')

@section('content')
<div class="mt-2 max-w-2xl space-y-4">

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-3">
        <div class="flex items-center justify-between">
            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded font-mono">{{ $submission->form_type }}</span>
            <span class="text-xs text-gray-400">{{ $submission->created_at->format('d M Y H:i') }}</span>
        </div>
        <div class="grid grid-cols-2 gap-4 pt-2">
            @foreach (['name' => 'Name', 'email' => 'Email', 'phone' => 'Phone', 'subject' => 'Subject'] as $field => $label)
                @if ($submission->$field)
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">{{ $label }}</p>
                        <p class="text-sm text-gray-800">{{ $submission->$field }}</p>
                    </div>
                @endif
            @endforeach
        </div>
        @if ($submission->message)
            <div class="pt-2 border-t border-gray-100">
                <p class="text-xs text-gray-400 mb-1">Message</p>
                <p class="text-sm text-gray-800 whitespace-pre-wrap">{{ $submission->message }}</p>
            </div>
        @endif
        @if ($submission->payload)
            <div class="pt-2 border-t border-gray-100">
                <p class="text-xs text-gray-400 mb-1">Additional Data</p>
                <pre class="text-xs bg-gray-50 p-3 rounded-md overflow-auto">{{ json_encode($submission->payload, JSON_PRETTY_PRINT) }}</pre>
            </div>
        @endif
    </div>

    <div class="flex items-center gap-3">
        <form action="{{ route('admin.submissions.status', $submission) }}" method="POST">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="archived">
            <button type="submit" class="text-sm bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-md transition-colors">
                Archive
            </button>
        </form>
        <form action="{{ route('admin.submissions.destroy', $submission) }}" method="POST" class="inline"
              onsubmit="return confirm('Delete this submission?')">
            @csrf @method('DELETE')
            <button type="submit" class="text-sm bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition-colors">
                Delete
            </button>
        </form>
        <a href="{{ route('admin.submissions.index') }}" class="text-sm text-gray-500 hover:underline">← Back</a>
    </div>
</div>
@endsection
