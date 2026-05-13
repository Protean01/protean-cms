@extends('admin.layouts.app')
@section('title', 'Settings')
@section('heading', 'Website Settings')

@section('content')
<div class="mt-2 max-w-2xl">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PUT')

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
            <h3 class="font-medium text-gray-800 text-sm border-b border-gray-100 pb-3">General</h3>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Site Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $website->name) }}" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Logo</label>
                    @if ($website->logo)
                        <img src="{{ Storage::url($website->logo) }}" class="h-10 mb-2">
                    @endif
                    <input type="file" name="logo" accept="image/*" class="w-full text-xs text-gray-600">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Favicon</label>
                    @if ($website->favicon)
                        <img src="{{ Storage::url($website->favicon) }}" class="h-8 mb-2">
                    @endif
                    <input type="file" name="favicon" accept="image/*" class="w-full text-xs text-gray-600">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="active"   {{ ($website->status ?? 'active') === 'active'   ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ ($website->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive (Maintenance)</option>
                </select>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
            <h3 class="font-medium text-gray-800 text-sm border-b border-gray-100 pb-3">Contact Info</h3>
            @php $contact = $website->contact_info ?? []; @endphp
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Phone</label>
                    <input type="text" name="contact_info[phone]" value="{{ old('contact_info.phone', $contact['phone'] ?? '') }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
                    <input type="email" name="contact_info[email]" value="{{ old('contact_info.email', $contact['email'] ?? '') }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Address</label>
                <input type="text" name="contact_info[address]" value="{{ old('contact_info.address', $contact['address'] ?? '') }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div class="grid grid-cols-2 gap-4">
                @foreach (['facebook', 'linkedin', 'twitter', 'instagram'] as $social)
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1 capitalize">{{ $social }}</label>
                        <input type="text" name="contact_info[{{ $social }}]" value="{{ old("contact_info.{$social}", $contact[$social] ?? '') }}"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
            <h3 class="font-medium text-gray-800 text-sm border-b border-gray-100 pb-3">SEO Defaults</h3>
            @php $seo = $website->seo_defaults ?? []; @endphp
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Default Meta Title</label>
                <input type="text" name="seo_defaults[meta_title]" value="{{ old('seo_defaults.meta_title', $seo['meta_title'] ?? '') }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Default Meta Description</label>
                <textarea name="seo_defaults[meta_description]" rows="2"
                          class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">{{ old('seo_defaults.meta_description', $seo['meta_description'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Google Analytics ID</label>
                <input type="text" name="seo_defaults[ga_id]" value="{{ old('seo_defaults.ga_id', $seo['ga_id'] ?? '') }}"
                       placeholder="G-XXXXXXXXXX"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
        </div>

        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-6 py-2.5 rounded-md transition-colors">
            Save Settings
        </button>
    </form>
</div>
@endsection
