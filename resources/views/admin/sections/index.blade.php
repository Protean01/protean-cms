@extends('admin.layouts.app')
@section('title', 'Section Builder')
@section('heading', 'Sections: ' . $page->title)

@section('header-actions')
    <a href="{{ route('admin.pages.index') }}" class="text-sm text-gray-500 hover:underline">← Pages</a>
    <a href="{{ route('admin.pages.edit', $page) }}" class="text-sm text-gray-600 hover:underline">Edit Page</a>
@endsection

@section('content')
<div class="mt-2 space-y-4" x-data>

    {{-- Add Section --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5" x-data="{ open: false }">
        <button @click="open = !open" type="button"
                class="flex items-center gap-2 text-sm font-medium text-red-600 hover:text-red-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Section
        </button>
        <div x-show="open" x-cloak class="mt-4 border-t border-gray-100 pt-4">
            <form action="{{ route('admin.pages.sections.store', $page) }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Section Type <span class="text-red-500">*</span></label>
                        <select name="section_type" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                            @foreach ([
                                'hero-carousel'       => 'Hero Carousel',
                                'flip-cards'          => 'Flip Cards',
                                'service-grid'        => 'Service Grid',
                                'text-image'          => 'Text + Image Block',
                                'team-grid'           => 'Team Grid',
                                'logo-grid'           => 'Logo Grid',
                                'gallery-grid'        => 'Gallery Grid',
                                'resource-downloads'  => 'Resource Downloads',
                                'video-popup-gallery' => 'Video Popup Gallery',
                                'cta-section'         => 'CTA Section',
                                'contact-form'        => 'Contact Form',
                                'testimonials'        => 'Testimonials',
                                'franchise-grid'      => 'Franchise Grid',
                                'investment-grid'     => 'Investment Grid',
                            ] as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Title</label>
                        <input type="text" name="title" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Subtitle</label>
                    <input type="text" name="subtitle" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <input type="hidden" name="status" value="active">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors">
                    Add Section
                </button>
            </form>
        </div>
    </div>

    {{-- Sections list --}}
    @forelse ($sections as $section)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200" x-data="{ open: false }">
            <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <span class="cursor-grab text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
                        </svg>
                    </span>
                    <div>
                        <span class="text-xs font-mono bg-gray-100 text-gray-600 px-2 py-0.5 rounded">{{ $section->section_type }}</span>
                        @if ($section->title)
                            <span class="ml-2 text-sm font-medium text-gray-800">{{ $section->title }}</span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs text-gray-400">{{ $section->items->count() }} items</span>
                    <button @click="open = !open" type="button" class="text-xs text-blue-600 hover:underline">
                        <span x-text="open ? 'Hide Items' : 'Manage Items'"></span>
                    </button>
                    <a href="{{ route('admin.sections.edit', $section) }}" class="text-xs text-gray-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.sections.destroy', $section) }}" method="POST" class="inline"
                          onsubmit="return confirm('Delete this section and all items?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-500 hover:underline">Delete</button>
                    </form>
                </div>
            </div>

            {{-- Items --}}
            <div x-show="open" x-cloak class="p-5">
                @if ($section->items->count())
                    <div class="space-y-2 mb-4">
                        @foreach ($section->items as $item)
                            <div class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-md px-4 py-2.5">
                                <div class="flex items-center gap-3">
                                    @if ($item->image)
                                        <img src="{{ Storage::url($item->image) }}" class="w-8 h-8 object-cover rounded">
                                    @endif
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ $item->title ?? '(no title)' }}</p>
                                        @if ($item->popup_type)
                                            <span class="text-xs text-purple-600 bg-purple-50 px-1.5 py-0.5 rounded">popup: {{ $item->popup_type }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.items.edit', $item) }}" class="text-xs text-gray-600 hover:underline">Edit</a>
                                    <form action="{{ route('admin.items.destroy', $item) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this item?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-red-500 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400 mb-4">No items yet.</p>
                @endif

                {{-- Add item --}}
                <details class="border border-dashed border-gray-300 rounded-md">
                    <summary class="px-4 py-2 text-xs text-gray-500 cursor-pointer hover:text-gray-700">+ Add Item</summary>
                    <form action="{{ route('admin.sections.items.store', $section) }}" method="POST"
                          enctype="multipart/form-data" class="p-4 space-y-3 border-t border-gray-200">
                        @csrf
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Title</label>
                                <input type="text" name="title" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Subtitle</label>
                                <input type="text" name="subtitle" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Body Text</label>
                            <textarea name="body" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Image</label>
                                <input type="file" name="image" accept="image/*" class="w-full text-xs text-gray-600">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Popup Type</label>
                                <select name="popup_type" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option value="">None</option>
                                    <option value="text">Text</option>
                                    <option value="image">Image Gallery</option>
                                    <option value="video">Video</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Video URL</label>
                                <input type="text" name="video_url" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">External URL</label>
                                <input type="text" name="external_url" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Popup Content</label>
                            <textarea name="popup_content" rows="2" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
                        </div>
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-4 py-1.5 rounded-md transition-colors">
                            Add Item
                        </button>
                    </form>
                </details>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 px-5 py-10 text-center text-gray-400 text-sm">
            No sections yet. Add a section above to build this page.
        </div>
    @endforelse

</div>
@endsection
