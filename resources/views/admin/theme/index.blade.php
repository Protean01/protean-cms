@extends('admin.layouts.app')
@section('title', 'Theme')
@section('heading', 'Theme Settings')

@section('content')
<div class="mt-2 max-w-2xl">
    <form action="{{ route('admin.theme.update') }}" method="POST" class="space-y-5">
        @csrf @method('PUT')

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
            <h3 class="font-medium text-gray-800 text-sm border-b border-gray-100 pb-3">Colours</h3>

            <p class="text-xs text-gray-500">Brand</p>
            <div class="grid grid-cols-3 gap-4">
                @foreach (['primary_color' => ['label' => 'Primary', 'default' => '#dc2626'], 'secondary_color' => ['label' => 'Secondary', 'default' => '#111827'], 'accent_color' => ['label' => 'Accent', 'default' => '#f59e0b']] as $key => $meta)
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">{{ $meta['label'] }}</label>
                        <div class="flex gap-2">
                            <input type="color" name="{{ $key }}" id="color_{{ $key }}"
                                   value="{{ old($key, $theme[$key] ?? $meta['default']) }}"
                                   class="w-10 h-9 border border-gray-300 rounded cursor-pointer"
                                   oninput="document.getElementById('text_{{ $key }}').value=this.value">
                            <input type="text" id="text_{{ $key }}"
                                   value="{{ old($key, $theme[$key] ?? $meta['default']) }}"
                                   oninput="document.getElementById('color_{{ $key }}').value=this.value;this.previousElementSibling.value=this.value"
                                   class="flex-1 border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="text-xs text-gray-500 pt-2">Header &amp; Navigation</p>
            <div class="grid grid-cols-3 gap-4">
                @foreach (['header_bg_color' => ['label' => 'Header Background', 'default' => '#ffffff'], 'header_link_color' => ['label' => 'Nav Link Colour', 'default' => '#374151']] as $key => $meta)
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">{{ $meta['label'] }}</label>
                        <div class="flex gap-2">
                            <input type="color" name="{{ $key }}" id="color_{{ $key }}"
                                   value="{{ old($key, $theme[$key] ?? $meta['default']) }}"
                                   class="w-10 h-9 border border-gray-300 rounded cursor-pointer"
                                   oninput="document.getElementById('text_{{ $key }}').value=this.value">
                            <input type="text" id="text_{{ $key }}"
                                   value="{{ old($key, $theme[$key] ?? $meta['default']) }}"
                                   oninput="document.getElementById('color_{{ $key }}').value=this.value;this.previousElementSibling.value=this.value"
                                   class="flex-1 border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        </div>
                    </div>
                @endforeach
                <div class="flex items-end pb-1">
                    <p class="text-xs text-gray-400 leading-relaxed">Link hover &amp; CTA button colour is controlled by <strong>Primary</strong>.</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
            <h3 class="font-medium text-gray-800 text-sm border-b border-gray-100 pb-3">Typography</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Heading Font</label>
                    <input type="text" name="font_heading" value="{{ old('font_heading', $theme['font_heading'] ?? '') }}"
                           placeholder="e.g. Montserrat"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Body Font</label>
                    <input type="text" name="font_body" value="{{ old('font_body', $theme['font_body'] ?? '') }}"
                           placeholder="e.g. Inter"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
            <h3 class="font-medium text-gray-800 text-sm border-b border-gray-100 pb-3">Style Options</h3>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Header Style</label>
                    <select name="header_style" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="default" {{ ($theme['header_style'] ?? 'default') === 'default' ? 'selected' : '' }}>Default</option>
                        <option value="transparent" {{ ($theme['header_style'] ?? '') === 'transparent' ? 'selected' : '' }}>Transparent</option>
                        <option value="sticky" {{ ($theme['header_style'] ?? '') === 'sticky' ? 'selected' : '' }}>Sticky</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Button Style</label>
                    <select name="button_style" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="rounded" {{ ($theme['button_style'] ?? 'rounded') === 'rounded' ? 'selected' : '' }}>Rounded</option>
                        <option value="sharp"   {{ ($theme['button_style'] ?? '') === 'sharp'   ? 'selected' : '' }}>Sharp</option>
                        <option value="pill"    {{ ($theme['button_style'] ?? '') === 'pill'    ? 'selected' : '' }}>Pill</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Section Spacing</label>
                    <select name="section_spacing" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="normal"  {{ ($theme['section_spacing'] ?? 'normal') === 'normal'  ? 'selected' : '' }}>Normal</option>
                        <option value="compact" {{ ($theme['section_spacing'] ?? '') === 'compact' ? 'selected' : '' }}>Compact</option>
                        <option value="spacious"{{ ($theme['section_spacing'] ?? '') === 'spacious'? 'selected' : '' }}>Spacious</option>
                    </select>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="animations" value="1" id="animations"
                       {{ ($theme['animations'] ?? true) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                <label for="animations" class="text-sm text-gray-700">Enable Animations</label>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="show_topbar" value="1" id="show_topbar"
                       {{ ($theme['show_topbar'] ?? true) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                <label for="show_topbar" class="text-sm text-gray-700">Show Top Bar (contact info &amp; social icons)</label>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 space-y-4">
            <h3 class="font-medium text-gray-800 text-sm border-b border-gray-100 pb-3">Custom CSS</h3>
            <textarea name="custom_css" rows="8"
                      class="w-full font-mono text-xs border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"
                      placeholder="/* Add custom CSS here */">{{ old('custom_css', $theme['custom_css'] ?? '') }}</textarea>
        </div>

        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-6 py-2.5 rounded-md transition-colors">
            Save Theme
        </button>
    </form>
</div>
@endsection
