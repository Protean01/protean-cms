@extends('admin.layouts.app')
@section('title', 'Edit Item')
@section('heading', 'Edit Item')

@section('content')
<div class="mt-2 max-w-2xl">
    <form action="{{ route('admin.items.update', $item) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PUT')

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Title</label>
                    <input type="text" name="title" value="{{ old('title', $item->title) }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Subtitle</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $item->subtitle) }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Body Text</label>
                <textarea name="body" rows="4" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">{{ old('body', $item->body) }}</textarea>
            </div>

            {{-- ── Image field with media picker ──────────────────────────── --}}
            <div
                x-data="{
                    preview:    {{ $item->image ? json_encode(Storage::url($item->image)) : 'null' }},
                    imagePath:  {{ $item->image ? json_encode($item->image) : 'null' }},
                    cleared:    false,
                    pickerOpen: false,
                    uploadName: null,

                    selectMedia(path, url) {
                        this.preview   = url;
                        this.imagePath = path;
                        this.cleared   = false;
                        this.uploadName = null;
                        this.pickerOpen = false;
                    },

                    clearImage() {
                        this.preview   = null;
                        this.imagePath = null;
                        this.cleared   = true;
                        this.uploadName = null;
                        // clear the file input
                        document.getElementById('item-image-file').value = '';
                    },

                    onFileSelect(e) {
                        const f = e.target.files[0];
                        if (!f) return;
                        this.uploadName = f.name;
                        this.preview    = URL.createObjectURL(f);
                        this.imagePath  = null;
                        this.cleared    = false;
                    }
                }">

                <label class="block text-xs font-medium text-gray-600 mb-2">Image</label>

                {{-- Hidden control fields --}}
                <input type="hidden" name="image_path"  :value="cleared ? '' : (imagePath ?? '')">
                <input type="hidden" name="clear_image" :value="cleared ? '1' : '0'">

                {{-- Preview area --}}
                <div class="flex items-start gap-4 mb-3">
                    <div class="relative flex-shrink-0">
                        <template x-if="preview">
                            <div class="relative">
                                <img :src="preview" class="w-28 h-28 object-cover rounded-lg border border-gray-200 shadow-sm">
                                <button type="button"
                                    @click="clearImage()"
                                    class="absolute -top-2 -right-2 w-6 h-6 bg-red-600 hover:bg-red-700 text-white rounded-full text-xs font-bold flex items-center justify-center shadow transition-colors"
                                    title="Remove image">
                                    ✕
                                </button>
                            </div>
                        </template>
                        <template x-if="!preview">
                            <div class="w-28 h-28 bg-gray-100 rounded-lg border-2 border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400">
                                <svg class="w-8 h-8 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs">No image</span>
                            </div>
                        </template>
                    </div>

                    <div class="flex flex-col gap-2 pt-1">
                        <button type="button"
                            @click="pickerOpen = true"
                            class="inline-flex items-center gap-1.5 text-xs bg-gray-800 hover:bg-gray-700 text-white px-3 py-1.5 rounded transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Browse Media Library
                        </button>
                        <label class="inline-flex items-center gap-1.5 text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded cursor-pointer transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Upload New File
                            <input type="file" id="item-image-file" name="image" accept="image/*" class="hidden" @change="onFileSelect($event)">
                        </label>
                        <p x-show="uploadName" class="text-xs text-green-600 font-medium" x-text="'Selected: ' + uploadName"></p>
                    </div>
                </div>

                {{-- ── Media picker modal ────────────────────────────────── --}}
                <div x-show="pickerOpen" x-cloak
                     class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4"
                     @keydown.escape.window="pickerOpen = false">
                    <div class="bg-white rounded-xl w-full max-w-3xl flex flex-col shadow-2xl" style="max-height: 80vh;">

                        {{-- Picker header --}}
                        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 flex-shrink-0">
                            <div>
                                <h3 class="font-semibold text-gray-900">Media Library</h3>
                                <p class="text-xs text-gray-400 mt-0.5">Click an image to select it</p>
                            </div>
                            <button type="button" @click="pickerOpen = false"
                                    class="text-gray-400 hover:text-gray-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Image grid --}}
                        <div class="overflow-y-auto p-4 flex-1">
                            @if($media->isNotEmpty())
                            <div class="grid grid-cols-4 sm:grid-cols-6 gap-3">
                                @foreach($media as $file)
                                <button type="button"
                                    @click="selectMedia({{ json_encode($file->file_path) }}, {{ json_encode(Storage::url($file->file_path)) }})"
                                    class="group relative aspect-square rounded-lg overflow-hidden border-2 border-transparent hover:border-red-500 focus:border-red-500 transition-all focus:outline-none"
                                    title="{{ $file->alt_text ?: $file->file_name }}">
                                    <img src="{{ Storage::url($file->file_path) }}"
                                         alt="{{ $file->alt_text }}"
                                         class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors flex items-center justify-center">
                                        <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                    </div>
                                </button>
                                @endforeach
                            </div>
                            @else
                            <div class="flex flex-col items-center justify-center py-16 text-gray-400">
                                <svg class="w-12 h-12 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-sm font-medium">No images yet</p>
                                <p class="text-xs mt-1">Upload images via the <a href="{{ route('admin.media.index') }}" target="_blank" class="text-red-600 underline">Media Library</a></p>
                            </div>
                            @endif
                        </div>

                        <div class="px-5 py-3 border-t border-gray-100 bg-gray-50 flex justify-between items-center flex-shrink-0 rounded-b-xl">
                            <p class="text-xs text-gray-400">{{ $media->count() }} image(s) shown</p>
                            <button type="button" @click="pickerOpen = false"
                                    class="text-xs bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-1.5 rounded transition-colors">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>

            </div>
            {{-- ── End image field ─────────────────────────────────────────── --}}

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Popup Type</label>
                    <select name="popup_type" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="">None</option>
                        <option value="text"  {{ $item->popup_type === 'text'  ? 'selected' : '' }}>Text</option>
                        <option value="image" {{ $item->popup_type === 'image' ? 'selected' : '' }}>Image Gallery</option>
                        <option value="video" {{ $item->popup_type === 'video' ? 'selected' : '' }}>Video</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Video URL</label>
                    <input type="text" name="video_url" value="{{ old('video_url', $item->video_url) }}"
                           placeholder="https://youtube.com/..."
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Button Label</label>
                    <input type="text" name="button_label" value="{{ old('button_label', $item->button_label) }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">External URL</label>
                    <input type="text" name="external_url" value="{{ old('external_url', $item->external_url) }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Download URL</label>
                    <input type="text" name="download_url" value="{{ old('download_url', $item->download_url) }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="active"   {{ $item->status === 'active'   ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $item->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Popup Content <span class="text-gray-400">(HTML allowed)</span></label>
                <textarea name="popup_content" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-red-500">{{ old('popup_content', $item->popup_content) }}</textarea>
            </div>

        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-5 py-2 rounded-md transition-colors">
                Save Item
            </button>
            <a href="{{ route('admin.pages.sections.index', $item->section->page_id) }}"
               class="text-sm text-gray-500 hover:text-gray-700 transition-colors">Cancel</a>
        </div>

    </form>
</div>
@endsection
