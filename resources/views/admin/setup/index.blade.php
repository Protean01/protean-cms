<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Setup — Protean CMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        .step-input { @apply w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen font-sans antialiased" x-data="setupWizard()" x-cloak>

<div class="min-h-screen flex flex-col items-center justify-center py-12 px-4">

    {{-- Card --}}
    <div class="w-full max-w-2xl">

        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 mb-4">
                <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <span class="text-2xl font-bold text-gray-900">Protean <span class="text-red-600">CMS</span></span>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Website Setup</h1>
            <p class="text-gray-500">Configure your website in a few steps. You can change any of this later from the admin panel.</p>
        </div>

        {{-- Progress bar --}}
        <div class="mb-6">
            <div class="flex items-center justify-between mb-2">
                <template x-for="(label, i) in steps" :key="i">
                    <div class="flex flex-col items-center" :class="i < steps.length - 1 ? 'flex-1' : ''">
                        <div class="flex items-center w-full">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 transition-colors"
                                 :class="i < step ? 'bg-red-600 text-white' : (i === step ? 'bg-red-600 text-white ring-4 ring-red-100' : 'bg-gray-200 text-gray-500')">
                                <template x-if="i < step">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </template>
                                <template x-if="i >= step">
                                    <span x-text="i + 1"></span>
                                </template>
                            </div>
                            <template x-if="i < steps.length - 1">
                                <div class="flex-1 h-0.5 mx-2 transition-colors" :class="i < step ? 'bg-red-600' : 'bg-gray-200'"></div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
            <div class="flex justify-between px-0 mt-1">
                <template x-for="(label, i) in steps" :key="i">
                    <span class="text-xs font-medium"
                          :class="i === step ? 'text-red-600' : (i < step ? 'text-gray-500' : 'text-gray-400')"
                          x-text="label"></span>
                </template>
            </div>
        </div>

        {{-- Form card --}}
        <form method="POST" action="{{ route('admin.setup.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

                {{-- ── Step 0: Site Identity ──────────────────────────────── --}}
                <div x-show="step === 0" class="p-8 space-y-5">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-1">Site Identity</h2>
                        <p class="text-sm text-gray-500">The basics — what is this website called?</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Site Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="data.name" required
                               placeholder="e.g. Protean Zambia"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                        <p class="text-xs text-gray-400 mt-1">Displayed in the browser tab title and footer.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tagline</label>
                        <input type="text" name="footer_tagline" x-model="data.footer_tagline"
                               placeholder="e.g. Turning ideas into high-performing solutions"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                        <p class="text-xs text-gray-400 mt-1">Short mission statement shown in the footer.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Default Meta Description</label>
                        <textarea name="default_description" x-model="data.default_description" rows="2"
                                  placeholder="Describe your organisation in 1-2 sentences for search engines..."
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition resize-none"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Logo</label>
                            <input type="file" name="logo" accept="image/*"
                                   class="w-full text-sm text-gray-600 border border-gray-300 rounded-lg px-3 py-2 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                            <p class="text-xs text-gray-400 mt-1">PNG or SVG with transparent background recommended.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Favicon</label>
                            <input type="file" name="favicon" accept="image/*"
                                   class="w-full text-sm text-gray-600 border border-gray-300 rounded-lg px-3 py-2 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                            <p class="text-xs text-gray-400 mt-1">32×32 or 64×64 px ICO or PNG.</p>
                        </div>
                    </div>
                </div>

                {{-- ── Step 1: Contact Information ──────────────────────── --}}
                <div x-show="step === 1" class="p-8 space-y-5">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-1">Contact Information</h2>
                        <p class="text-sm text-gray-500">This appears in your top bar, footer, and contact sections automatically.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Office Address</label>
                        <input type="text" name="address" x-model="data.address"
                               placeholder="e.g. Lusaka, Zambia"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number</label>
                            <input type="text" name="phone" x-model="data.phone"
                                   placeholder="+260 211 000 000"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                            <input type="email" name="email" x-model="data.email"
                                   placeholder="info@yourcompany.com"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-5">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Social Media</h3>
                        <p class="text-xs text-gray-400 mb-4">Enter the full profile URL for each platform. Leave blank to hide the icon.</p>
                        <div class="space-y-3">
                            @foreach([
                                ['facebook',  'Facebook',  'https://facebook.com/yourpage'],
                                ['linkedin',  'LinkedIn',  'https://linkedin.com/company/yourcompany'],
                                ['twitter',   'X / Twitter','https://twitter.com/yourhandle'],
                                ['instagram', 'Instagram', 'https://instagram.com/yourprofile'],
                                ['youtube',   'YouTube',   'https://youtube.com/@yourchannel'],
                            ] as [$key, $label, $placeholder])
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-medium text-gray-600 w-24 flex-shrink-0">{{ $label }}</span>
                                <input type="url" name="{{ $key }}" x-model="data.{{ $key }}"
                                       placeholder="{{ $placeholder }}"
                                       class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- ── Step 2: Brand & Theme ─────────────────────────────── --}}
                <div x-show="step === 2" class="p-8 space-y-5">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-1">Brand &amp; Theme</h2>
                        <p class="text-sm text-gray-500">Set your brand colours and typography. All of these can be changed later from the Theme settings.</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Brand Colours</h3>
                        <div class="grid grid-cols-3 gap-4">
                            @foreach([
                                ['primary_color',   'Primary',   '#dc2626', 'Buttons, links, accents'],
                                ['secondary_color', 'Secondary', '#111827', 'Dark backgrounds, nav'],
                                ['accent_color',    'Accent',    '#f59e0b', 'Highlights, badges'],
                            ] as [$key, $label, $default, $desc])
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ $label }}</label>
                                <div class="flex gap-2 items-center">
                                    <input type="color" name="{{ $key }}"
                                           value="{{ $website?->theme_settings[$key] ?? $default }}"
                                           x-model="data.{{ $key }}"
                                           class="w-10 h-10 rounded-lg border border-gray-300 cursor-pointer p-0.5">
                                    <input type="text" x-model="data.{{ $key }}"
                                           class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                                </div>
                                <p class="text-xs text-gray-400 mt-1">{{ $desc }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-5">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Typography</h3>
                        <p class="text-xs text-gray-400 mb-3">Enter a Google Font name. The font is loaded automatically. Leave blank to use the system default.</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Heading Font</label>
                                <input type="text" name="font_heading" x-model="data.font_heading"
                                       placeholder="e.g. Montserrat, Poppins, Inter"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Body Font</label>
                                <input type="text" name="font_body" x-model="data.font_body"
                                       placeholder="e.g. Inter, Lato, Open Sans"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                            </div>
                        </div>
                    </div>

                    {{-- Live preview swatch --}}
                    <div class="border-t border-gray-100 pt-5">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Preview</h3>
                        <div class="rounded-xl overflow-hidden border border-gray-200">
                            <div class="h-10 flex items-center px-4 gap-3" :style="'background: ' + data.secondary_color">
                                <div class="w-16 h-4 rounded opacity-60 bg-white"></div>
                                <div class="flex-1"></div>
                                <div class="h-6 px-3 rounded-full text-xs flex items-center font-semibold text-white" :style="'background: ' + data.primary_color">Button</div>
                            </div>
                            <div class="p-5 bg-white">
                                <div class="h-6 w-48 rounded mb-2" :style="'background: ' + data.primary_color + '20'"></div>
                                <div class="space-y-1.5">
                                    <div class="h-3 rounded bg-gray-100 w-full"></div>
                                    <div class="h-3 rounded bg-gray-100 w-5/6"></div>
                                    <div class="h-3 rounded bg-gray-100 w-4/6"></div>
                                </div>
                                <div class="mt-4 inline-flex h-8 px-4 rounded items-center text-xs font-semibold text-white" :style="'background: ' + data.primary_color">Get Started</div>
                            </div>
                            <div class="h-10 flex items-center px-4" :style="'background: ' + data.secondary_color">
                                <div class="text-xs opacity-40 text-white" x-text="data.name || 'Your Site'"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ── Step 3: Review & Launch ──────────────────────────── --}}
                <div x-show="step === 3" class="p-8 space-y-5">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-1">Review &amp; Launch</h2>
                        <p class="text-sm text-gray-500">Everything looks good? Click <strong>Launch Website</strong> to save your configuration and go to the admin panel.</p>
                    </div>

                    <div class="space-y-3">
                        <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Site Identity</p>
                            <div class="grid grid-cols-2 gap-y-2 text-sm">
                                <span class="text-gray-500">Site Name</span>
                                <span class="font-medium text-gray-900" x-text="data.name || '—'"></span>
                                <span class="text-gray-500">Tagline</span>
                                <span class="text-gray-700" x-text="data.footer_tagline || '—'"></span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Contact</p>
                            <div class="grid grid-cols-2 gap-y-2 text-sm">
                                <span class="text-gray-500">Address</span>
                                <span class="text-gray-700" x-text="data.address || '—'"></span>
                                <span class="text-gray-500">Phone</span>
                                <span class="text-gray-700" x-text="data.phone || '—'"></span>
                                <span class="text-gray-500">Email</span>
                                <span class="text-gray-700" x-text="data.email || '—'"></span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Brand Colours</p>
                            <div class="flex gap-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full border border-gray-200 shadow-sm" :style="'background: ' + data.primary_color"></div>
                                    <span class="text-xs text-gray-600">Primary</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full border border-gray-200 shadow-sm" :style="'background: ' + data.secondary_color"></div>
                                    <span class="text-xs text-gray-600">Secondary</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full border border-gray-200 shadow-sm" :style="'background: ' + data.accent_color"></div>
                                    <span class="text-xs text-gray-600">Accent</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm text-blue-800">
                        <strong>What happens next?</strong> Your website will go live with these settings. You can then:
                        <ul class="mt-2 space-y-1 list-disc list-inside text-blue-700">
                            <li>Build your pages and content in the <strong>Pages</strong> section</li>
                            <li>Upload your logo and images to the <strong>Media Library</strong></li>
                            <li>Fine-tune colours and fonts in <strong>Theme</strong></li>
                            <li>Configure your navigation in <strong>Menus</strong></li>
                        </ul>
                    </div>
                </div>

                {{-- ── Navigation buttons ──────────────────────────────────── --}}
                <div class="px-8 py-5 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                    <button type="button" @click="prev()"
                            x-show="step > 0"
                            class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Back
                    </button>
                    <div x-show="step === 0"></div>

                    <div class="flex items-center gap-3">
                        <span class="text-xs text-gray-400" x-text="'Step ' + (step + 1) + ' of ' + steps.length"></span>

                        {{-- Next button (steps 0-2) --}}
                        <button type="button" @click="next()"
                                x-show="step < steps.length - 1"
                                :disabled="step === 0 && !data.name.trim()"
                                class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 disabled:opacity-40 disabled:cursor-not-allowed text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition-colors">
                            Continue
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>

                        {{-- Submit button (final step) --}}
                        <button type="submit"
                                x-show="step === steps.length - 1"
                                class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-bold px-8 py-2.5 rounded-lg transition-colors shadow-lg hover:shadow-red-200">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Launch Website
                        </button>
                    </div>
                </div>

            </div>
        </form>

        <p class="text-center text-xs text-gray-400 mt-6">
            Already configured?
            <a href="{{ route('admin.dashboard') }}" class="text-red-600 hover:underline">Go to Dashboard</a>
        </p>

    </div>
</div>

<script>
function setupWizard() {
    return {
        step: 0,
        steps: ['Site Identity', 'Contact & Social', 'Brand & Theme', 'Review & Launch'],
        data: {
            name:            '{{ $website?->name ?? '' }}',
            footer_tagline:  '{{ $website?->seo_defaults['footer_tagline'] ?? '' }}',
            default_description: '{{ $website?->seo_defaults['default_description'] ?? '' }}',
            address:         '{{ $website?->contact_info['address']  ?? '' }}',
            phone:           '{{ $website?->contact_info['phone']    ?? '' }}',
            email:           '{{ $website?->contact_info['email']    ?? '' }}',
            facebook:        '{{ $website?->contact_info['facebook'] ?? '' }}',
            linkedin:        '{{ $website?->contact_info['linkedin'] ?? '' }}',
            twitter:         '{{ $website?->contact_info['twitter']  ?? '' }}',
            instagram:       '{{ $website?->contact_info['instagram']?? '' }}',
            youtube:         '{{ $website?->contact_info['youtube']  ?? '' }}',
            primary_color:   '{{ $website?->theme_settings['primary_color']   ?? '#dc2626' }}',
            secondary_color: '{{ $website?->theme_settings['secondary_color'] ?? '#111827' }}',
            accent_color:    '{{ $website?->theme_settings['accent_color']    ?? '#f59e0b' }}',
            font_heading:    '{{ $website?->theme_settings['font_heading']    ?? '' }}',
            font_body:       '{{ $website?->theme_settings['font_body']       ?? '' }}',
        },
        next() { if (this.step < this.steps.length - 1) this.step++; },
        prev() { if (this.step > 0) this.step--; },
    };
}
</script>

</body>
</html>
