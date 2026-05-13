@php
    $sectionTypes = [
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
    ];
    $templateTypes = [
        'landing'  => 'Landing Page (L1)',
        'division' => 'Division Page (L2)',
        'gallery'  => 'Gallery Page (L3)',
        'custom'   => 'Custom',
    ];
@endphp

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
    <h3 class="font-medium text-gray-800 text-sm border-b border-gray-100 pb-3">Page Details</h3>

    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Title <span class="text-red-500">*</span></label>
        <input type="text" name="title" value="{{ old('title', $page?->title) }}"
               class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
               required>
        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Slug <span class="text-red-500">*</span></label>
        <input type="text" name="slug" value="{{ old('slug', $page?->slug) }}"
               class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
               required>
        @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Parent Page</label>
            <select name="parent_page_id" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="">— None (Top Level) —</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}" {{ old('parent_page_id', $page?->parent_page_id) == $parent->id ? 'selected' : '' }}>
                        [L{{ $parent->page_level }}] {{ $parent->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Template Type</label>
            <select name="template_type" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="">— Select —</option>
                @foreach ($templateTypes as $value => $label)
                    <option value="{{ $value }}" {{ old('template_type', $page?->template_type) === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Status <span class="text-red-500">*</span></label>
            <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                <option value="draft"     {{ old('status', $page?->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status', $page?->status) === 'published' ? 'selected' : '' }}>Published</option>
                <option value="archived"  {{ old('status', $page?->status) === 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Publish Date</label>
            <input type="datetime-local" name="published_at"
                   value="{{ old('published_at', $page?->published_at?->format('Y-m-d\TH:i')) }}"
                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
    <h3 class="font-medium text-gray-800 text-sm border-b border-gray-100 pb-3">SEO</h3>

    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">SEO Title</label>
        <input type="text" name="seo_title" value="{{ old('seo_title', $page?->seo_title) }}"
               class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">SEO Description</label>
        <textarea name="seo_description" rows="3"
                  class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">{{ old('seo_description', $page?->seo_description) }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">OG Image URL</label>
        <input type="text" name="seo_image" value="{{ old('seo_image', $page?->seo_image) }}"
               class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
    </div>
</div>
