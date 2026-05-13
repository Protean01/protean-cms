@extends('admin.layouts.app')
@section('title', 'User Manual')
@section('heading', 'User Manual')

@section('content')
@php
    $sections = [
        'overview'       => 'Overview',
        'quickstart'     => 'Quick Start',
        'settings'       => 'Website Settings',
        'theme'          => 'Theme & Appearance',
        'pages'          => 'Managing Pages',
        'section-builder'=> 'Section Builder',
        'section-types'  => 'Section Types Reference',
        'section-items'  => 'Section Items',
        'menus'          => 'Navigation Menus',
        'media'          => 'Media Library',
        'submissions'    => 'Form Submissions',
        'users'          => 'User Management',
    ];
@endphp

<div class="flex gap-8 pt-4 pb-12" x-data="{ active: 'overview' }">

    {{-- ── Sticky TOC ──────────────────────────────────────────────────────── --}}
    <aside class="w-52 flex-shrink-0 hidden xl:block">
        <div class="sticky top-4 bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 border-b border-gray-200 px-4 py-3">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Contents</p>
            </div>
            <nav class="p-2 space-y-0.5">
                @foreach($sections as $id => $label)
                <a href="#{{ $id }}"
                   class="flex items-center gap-2 px-3 py-1.5 rounded text-sm text-gray-600 hover:bg-red-50 hover:text-red-600 transition-colors">
                    {{ $label }}
                </a>
                @endforeach
            </nav>
        </div>
    </aside>

    {{-- ── Manual Content ──────────────────────────────────────────────────── --}}
    <div class="flex-1 min-w-0 space-y-16">

        {{-- OVERVIEW --}}
        <section id="overview" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">1</div>
                <h2 class="text-2xl font-bold text-gray-900">Overview</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-6">
                Protean CMS is a multi-client content management platform built on Laravel. It lets you configure and publish a complete corporate website — managing pages, content sections, navigation, media, and contact submissions — all from this admin panel.
            </p>

            <h3 class="text-lg font-semibold text-gray-800 mb-3">How it works</h3>
            <p class="text-gray-600 leading-relaxed mb-4">
                The platform is organised in a hierarchy. Everything on the public site flows down from these four levels:
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                @foreach([
                    ['Website', 'Global settings: name, logo, colours, contact info.', 'bg-gray-900'],
                    ['Pages', 'Individual pages in a 3-level tree (Home → Division → Sub-page).', 'bg-red-600'],
                    ['Sections', 'Content blocks on a page — carousel, cards, team, gallery, etc.', 'bg-red-500'],
                    ['Items', 'The individual pieces of content inside each section.', 'bg-red-400'],
                ] as $level)
                <div class="bg-white border border-gray-200 rounded-lg p-4">
                    <div class="w-6 h-1 {{ $level[2] }} rounded mb-3"></div>
                    <p class="font-semibold text-gray-800 text-sm mb-1">{{ $level[0] }}</p>
                    <p class="text-xs text-gray-500 leading-relaxed">{{ $level[1] }}</p>
                </div>
                @endforeach
            </div>

            <h3 class="text-lg font-semibold text-gray-800 mb-3">Page hierarchy</h3>
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-4">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Level</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Purpose</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Example</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">URL Pattern</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="px-4 py-3 font-medium text-gray-800">L1 — Landing</td><td class="px-4 py-3 text-gray-600">The homepage</td><td class="px-4 py-3 text-gray-500">Protean</td><td class="px-4 py-3"><code class="bg-gray-100 px-1.5 py-0.5 rounded text-xs">/</code></td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">L2 — Division</td><td class="px-4 py-3 text-gray-600">Top-level section pages</td><td class="px-4 py-3 text-gray-500">Corporate, Academy</td><td class="px-4 py-3"><code class="bg-gray-100 px-1.5 py-0.5 rounded text-xs">/corporate</code></td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">L3 — Sub-page</td><td class="px-4 py-3 text-gray-600">Children of L2 pages</td><td class="px-4 py-3 text-gray-500">Team, Clients</td><td class="px-4 py-3"><code class="bg-gray-100 px-1.5 py-0.5 rounded text-xs">/corporate/team</code></td></tr>
                    </tbody>
                </table>
            </div>

            <div class="bg-blue-50 border-l-4 border-blue-500 rounded-r-lg p-4">
                <p class="text-sm text-blue-800"><strong>Note:</strong> Only one L1 page exists (the homepage). Multiple L2 and L3 pages can be created. L3 pages automatically display a banner header with a "Back" button linking to their parent L2 page.</p>
            </div>
        </section>

        {{-- QUICK START --}}
        <section id="quickstart" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">2</div>
                <h2 class="text-2xl font-bold text-gray-900">Quick Start Guide</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-6">Follow these steps to set up a new website from scratch.</p>

            <div class="space-y-4">
                @foreach([
                    ['Configure Website Settings', 'Go to <strong>Settings</strong> in the sidebar. Enter the site name, upload your logo and favicon, fill in contact details (address, phone, email) and social media links, then save.'],
                    ['Set Your Brand Colours', 'Go to <strong>Theme</strong>. Set the Primary colour (main brand colour), Secondary colour (dark backgrounds), and Accent colour. Enter Google Font names for headings and body text if desired.'],
                    ['Create Your Pages', 'Go to <strong>Pages</strong> and create L2 pages for each major section of your site (e.g. About, Services, Contact). Create L3 pages under appropriate parents for sub-sections.'],
                    ['Build Page Content', 'Open a page and click <strong>Manage Sections</strong>. Add sections to the page (hero, text, gallery, team, etc.) and fill in each section\'s items with your content.'],
                    ['Configure Navigation', 'Go to <strong>Menus</strong>. Edit the Main Navigation menu to include your pages. Add dropdown children to any item that should have a sub-menu.'],
                    ['Publish', 'Make sure all your pages have status set to <strong>Published</strong>. Visit the public site to review the result.'],
                ] as $i => $step)
                <div class="flex gap-4 bg-white border border-gray-200 rounded-lg p-4">
                    <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0">{{ $i + 1 }}</div>
                    <div>
                        <p class="font-semibold text-gray-800 mb-1">{{ $step[0] }}</p>
                        <p class="text-sm text-gray-600 leading-relaxed">{!! $step[1] !!}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        {{-- WEBSITE SETTINGS --}}
        <section id="settings" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">3</div>
                <h2 class="text-2xl font-bold text-gray-900">Website Settings</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-2">Located at <strong>Admin → Settings</strong>. These are global settings that apply to the entire site.</p>
            <p class="text-gray-500 text-sm mb-6">Path: <code class="bg-gray-100 px-1.5 py-0.5 rounded">/admin/settings</code></p>

            <h3 class="text-base font-semibold text-gray-800 mb-3">General Information</h3>
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 w-1/3">Field</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Site Name</td><td class="px-4 py-3 text-gray-600">The name of your organisation. Appears in the browser tab title and footer.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Logo</td><td class="px-4 py-3 text-gray-600">Upload your logo image (PNG or SVG recommended). Displayed in the navigation header. Use an image with a transparent background.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Favicon</td><td class="px-4 py-3 text-gray-600">Small icon shown in browser tabs (typically 32×32 or 64×64 px ICO or PNG).</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Status</td><td class="px-4 py-3 text-gray-600">Set to <strong>Active</strong> to make the site accessible. <strong>Maintenance</strong> would show a holding page.</td></tr>
                    </tbody>
                </table>
            </div>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Contact Information</h3>
            <p class="text-sm text-gray-600 mb-3">This data is used in the top bar, footer, and contact sections automatically — you only need to enter it once.</p>
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 w-1/3">Field</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Address</td><td class="px-4 py-3 text-gray-600">Physical address. Shown in the top bar and footer.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Phone</td><td class="px-4 py-3 text-gray-600">Primary phone number. Becomes a clickable <code class="bg-gray-100 px-1 rounded">tel:</code> link.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Email</td><td class="px-4 py-3 text-gray-600">Primary email address. Becomes a clickable <code class="bg-gray-100 px-1 rounded">mailto:</code> link.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Facebook / LinkedIn / Twitter / Instagram / YouTube</td><td class="px-4 py-3 text-gray-600">Full profile URLs for each platform. Leave blank to hide that icon. Icons appear in the top bar and footer.</td></tr>
                    </tbody>
                </table>
            </div>

            <h3 class="text-base font-semibold text-gray-800 mb-3">SEO Defaults</h3>
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 w-1/3">Field</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Default Title</td><td class="px-4 py-3 text-gray-600">Fallback browser tab title used when a page has no SEO title set.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Default Description</td><td class="px-4 py-3 text-gray-600">Fallback meta description for search engines.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Footer Tagline</td><td class="px-4 py-3 text-gray-600">Short slogan or mission statement displayed in the footer.</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- THEME --}}
        <section id="theme" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">4</div>
                <h2 class="text-2xl font-bold text-gray-900">Theme &amp; Appearance</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-2">Located at <strong>Admin → Theme</strong>. Controls the visual style of the entire public site.</p>
            <p class="text-gray-500 text-sm mb-6">Path: <code class="bg-gray-100 px-1.5 py-0.5 rounded">/admin/theme</code></p>

            <div class="space-y-6">
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <div class="bg-gray-50 border-b border-gray-200 px-4 py-3">
                        <p class="font-semibold text-gray-700 text-sm">Colours</p>
                    </div>
                    <table class="w-full text-sm">
                        <tbody class="divide-y divide-gray-100">
                            <tr><td class="px-4 py-3 font-medium text-gray-800 w-1/3">Primary Colour</td><td class="px-4 py-3 text-gray-600">Your main brand colour. Used for buttons, links, active states, and accents throughout the site. Default: red <code class="bg-gray-100 px-1 rounded">#dc2626</code>.</td></tr>
                            <tr><td class="px-4 py-3 font-medium text-gray-800">Secondary Colour</td><td class="px-4 py-3 text-gray-600">Used for dark backgrounds such as the navigation bar and section headers. Default: near-black <code class="bg-gray-100 px-1 rounded">#111827</code>.</td></tr>
                            <tr><td class="px-4 py-3 font-medium text-gray-800">Accent Colour</td><td class="px-4 py-3 text-gray-600">Used for highlight elements and secondary calls-to-action. Default: amber <code class="bg-gray-100 px-1 rounded">#f59e0b</code>.</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <div class="bg-gray-50 border-b border-gray-200 px-4 py-3">
                        <p class="font-semibold text-gray-700 text-sm">Typography</p>
                    </div>
                    <table class="w-full text-sm">
                        <tbody class="divide-y divide-gray-100">
                            <tr><td class="px-4 py-3 font-medium text-gray-800 w-1/3">Heading Font</td><td class="px-4 py-3 text-gray-600">Google Font name for headings and titles. Example: <code class="bg-gray-100 px-1 rounded">Montserrat</code>, <code class="bg-gray-100 px-1 rounded">Poppins</code>, <code class="bg-gray-100 px-1 rounded">Inter</code>. The font is loaded automatically from Google Fonts.</td></tr>
                            <tr><td class="px-4 py-3 font-medium text-gray-800">Body Font</td><td class="px-4 py-3 text-gray-600">Google Font name for paragraph text. Example: <code class="bg-gray-100 px-1 rounded">Inter</code>, <code class="bg-gray-100 px-1 rounded">Lato</code>, <code class="bg-gray-100 px-1 rounded">Open Sans</code>. Leave blank to use the system default.</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <div class="bg-gray-50 border-b border-gray-200 px-4 py-3">
                        <p class="font-semibold text-gray-700 text-sm">Style Options</p>
                    </div>
                    <table class="w-full text-sm">
                        <tbody class="divide-y divide-gray-100">
                            <tr><td class="px-4 py-3 font-medium text-gray-800 w-1/3">Header Style</td><td class="px-4 py-3 text-gray-600"><strong>Default</strong> — white background. <strong>Transparent</strong> — overlaps the hero section. <strong>Sticky</strong> — stays fixed at the top while scrolling.</td></tr>
                            <tr><td class="px-4 py-3 font-medium text-gray-800">Button Style</td><td class="px-4 py-3 text-gray-600"><strong>Rounded</strong> — slightly rounded corners (default). <strong>Sharp</strong> — square corners. <strong>Pill</strong> — fully rounded / capsule shape.</td></tr>
                            <tr><td class="px-4 py-3 font-medium text-gray-800">Section Spacing</td><td class="px-4 py-3 text-gray-600">Controls vertical padding between sections. <strong>Normal</strong> (default), <strong>Compact</strong>, or <strong>Spacious</strong>.</td></tr>
                            <tr><td class="px-4 py-3 font-medium text-gray-800">Enable Animations</td><td class="px-4 py-3 text-gray-600">When checked, content blocks fade and slide up as the visitor scrolls down. Uncheck for a static appearance.</td></tr>
                            <tr><td class="px-4 py-3 font-medium text-gray-800">Show Top Bar</td><td class="px-4 py-3 text-gray-600">Toggles the thin dark bar above the navigation that displays the address, email, phone, and social media icons sourced from Website Settings.</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <div class="bg-gray-50 border-b border-gray-200 px-4 py-3">
                        <p class="font-semibold text-gray-700 text-sm">Custom CSS</p>
                    </div>
                    <div class="p-4">
                        <p class="text-sm text-gray-600">Advanced option. Any valid CSS entered here is injected into every public page. Useful for fine-tuning styles that the theme controls don't cover. Example:</p>
                        <pre class="mt-3 bg-gray-900 text-green-400 text-xs rounded-lg p-4 overflow-x-auto">/* Increase base font size */
body { font-size: 16px; }

/* Custom hero overlay */
.hero-overlay { background: rgba(0,0,0,0.5); }</pre>
                    </div>
                </div>
            </div>
        </section>

        {{-- PAGES --}}
        <section id="pages" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">5</div>
                <h2 class="text-2xl font-bold text-gray-900">Managing Pages</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-2">Located at <strong>Admin → Pages</strong>.</p>
            <p class="text-gray-500 text-sm mb-6">Path: <code class="bg-gray-100 px-1.5 py-0.5 rounded">/admin/pages</code></p>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Creating a Page</h3>
            <ol class="space-y-2 mb-6 text-sm text-gray-600">
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">1.</span>Click <strong>New Page</strong> in the top right.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">2.</span>Enter a <strong>Title</strong> — the slug is auto-generated but can be edited.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">3.</span>Set the <strong>Page Level</strong> (1, 2, or 3) and select a <strong>Parent Page</strong> if applicable.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">4.</span>Choose a <strong>Template</strong> (page, landing, or gallery).</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">5.</span>Set <strong>Status</strong> to <em>Published</em> when ready to go live.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">6.</span>Save — then click <strong>Manage Sections</strong> to add content blocks.</li>
            </ol>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Page Fields Reference</h3>
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 w-1/3">Field</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Title</td><td class="px-4 py-3 text-gray-600">The page's display name. Used in the L3 banner header and browser title.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Slug</td><td class="px-4 py-3 text-gray-600">The URL segment (e.g. <code class="bg-gray-100 px-1 rounded">team</code> → <code class="bg-gray-100 px-1 rounded">/corporate/team</code>). Auto-generated from the title. Must be lowercase letters, numbers, and hyphens only.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Page Level</td><td class="px-4 py-3 text-gray-600">1 = Homepage, 2 = Division page, 3 = Sub-page.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Parent Page</td><td class="px-4 py-3 text-gray-600">Required for L3 pages. Determines the URL prefix and the "Back to…" link on L3 pages.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Template Type</td><td class="px-4 py-3 text-gray-600"><strong>page</strong> — standard layout. <strong>landing</strong> — homepage layout. <strong>gallery</strong> — page that features a gallery section prominently.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Status</td><td class="px-4 py-3 text-gray-600"><strong>Draft</strong> — not visible on the public site. <strong>Published</strong> — live and accessible.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Sort Order</td><td class="px-4 py-3 text-gray-600">Controls the order pages appear when listed (lower number = first).</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">SEO Title</td><td class="px-4 py-3 text-gray-600">Custom browser tab title for this page. If empty, falls back to the page Title.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">SEO Description</td><td class="px-4 py-3 text-gray-600">Meta description for search engines (ideally 150–160 characters).</td></tr>
                    </tbody>
                </table>
            </div>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Duplicating a Page</h3>
            <p class="text-sm text-gray-600 mb-6">On the Pages list, click the <strong>Duplicate</strong> action next to any page. This creates a copy of the page and all its sections and items, with <em>Draft</em> status and a <code class="bg-gray-100 px-1 rounded">-copy</code> slug suffix. Useful for creating similar pages quickly.</p>

            <div class="bg-amber-50 border-l-4 border-amber-500 rounded-r-lg p-4">
                <p class="text-sm text-amber-800"><strong>Tip:</strong> Only <em>Published</em> pages are visible on the public site. Keep pages as <em>Draft</em> while you build their content, then publish when ready.</p>
            </div>
        </section>

        {{-- SECTION BUILDER --}}
        <section id="section-builder" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">6</div>
                <h2 class="text-2xl font-bold text-gray-900">Section Builder</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-6">
                Each page is built from one or more content <strong>sections</strong>. A section is a full-width block — a hero banner, a team grid, a contact form, etc. Sections stack vertically on the page in the order you define.
            </p>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Accessing the Section Builder</h3>
            <ol class="space-y-2 mb-6 text-sm text-gray-600">
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">1.</span>Go to <strong>Pages</strong> and click the page you want to edit.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">2.</span>Click the <strong>Manage Sections</strong> button.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">3.</span>You will see the list of existing sections and an <strong>Add Section</strong> button.</li>
            </ol>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Adding a Section</h3>
            <ol class="space-y-2 mb-6 text-sm text-gray-600">
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">1.</span>Click <strong>Add Section</strong>.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">2.</span>Select the <strong>Section Type</strong> from the dropdown (see Section Types Reference below).</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">3.</span>Enter an optional <strong>Title</strong> and <strong>Subtitle</strong> for the section heading.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">4.</span>Configure any <strong>Settings</strong> fields (columns, layout, etc.).</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">5.</span>Save — then add <strong>Items</strong> to populate the section with content.</li>
            </ol>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Section Fields</h3>
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 w-1/4">Field</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Section Type</td><td class="px-4 py-3 text-gray-600">Determines the layout template used to render the section. See Section Types Reference.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Title</td><td class="px-4 py-3 text-gray-600">Heading displayed at the top of the section. Optional for most types.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Subtitle</td><td class="px-4 py-3 text-gray-600">Small label displayed above the title, usually in the brand colour. Optional.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Settings</td><td class="px-4 py-3 text-gray-600">JSON configuration specific to each section type (e.g. number of columns, background colour, autoplay). Refer to the type reference below.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Status</td><td class="px-4 py-3 text-gray-600"><strong>Active</strong> — visible on the page. <strong>Inactive</strong> — hidden without deleting.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Sort Order</td><td class="px-4 py-3 text-gray-600">Position of the section on the page. Drag the handle on the sections list to reorder.</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="bg-blue-50 border-l-4 border-blue-500 rounded-r-lg p-4">
                <p class="text-sm text-blue-800"><strong>Settings JSON format:</strong> Section settings are stored as JSON. Example for a gallery with 3 columns: <code class="bg-blue-100 px-1 rounded">{"columns": 3}</code>. For a stats section with dark background: <code class="bg-blue-100 px-1 rounded">{"dark": true}</code>.</p>
            </div>
        </section>

        {{-- SECTION TYPES REFERENCE --}}
        <section id="section-types" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">7</div>
                <h2 class="text-2xl font-bold text-gray-900">Section Types Reference</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-6">Each section type renders differently on the public site. Below is a reference for all available types.</p>

            <div class="space-y-5">

                @foreach([
                    [
                        'type'    => 'carousel',
                        'label'   => 'Carousel / Slideshow',
                        'desc'    => 'A full-width hero slideshow. Each item is one slide.',
                        'settings'=> [['autoplay', 'true / false — whether slides advance automatically'], ['delay', 'Milliseconds between slides (e.g. 5000 = 5 seconds)']],
                        'items'   => [['title','Main headline for the slide'],['subtitle','Small label above the headline'],['body','Supporting paragraph text'],['image','Background image for the slide'],['button_label','Text for the CTA button'],['external_url','URL the button links to']],
                    ],
                    [
                        'type'    => 'hero',
                        'label'   => 'Hero Banner',
                        'desc'    => 'A single full-width banner. Similar to a one-slide carousel.',
                        'settings'=> [],
                        'items'   => [['title','Main headline'],['subtitle','Label above headline'],['body','Supporting text'],['image','Background image'],['button_label','CTA button text'],['external_url','CTA button link']],
                    ],
                    [
                        'type'    => 'flip_cards',
                        'label'   => 'Flip Cards',
                        'desc'    => 'A grid of 3-D flip cards. Front shows title/subtitle; hover reveals the back with the body text and a link button.',
                        'settings'=> [['columns','Number of cards per row (2, 3, or 4)'],['card_height','Tailwind height class, e.g. h-64, h-72, h-80']],
                        'items'   => [['title','Card front headline'],['subtitle','Card front sub-label'],['body','Text shown on the card back'],['image','Optional front image'],['button_label','Back button text'],['external_url','Back button link'],['popup_type','Set to text to open body in a popup instead of navigating']],
                    ],
                    [
                        'type'    => 'text_content',
                        'label'   => 'Text Content',
                        'desc'    => 'A simple block of rich text with an optional button. Good for introductory paragraphs, about-us blurbs, etc.',
                        'settings'=> [['layout','centered — text centred on page. left — left-aligned.'],['bg_color','white, gray, or dark']],
                        'items'   => [['body','The paragraph text. Use \\n\\n for paragraph breaks.'],['button_label','Optional CTA button text'],['external_url','Optional CTA button link']],
                    ],
                    [
                        'type'    => 'two_column',
                        'label'   => 'Two Column',
                        'desc'    => 'Side-by-side layout. First item = left column, second item = right column.',
                        'settings'=> [['bg_color','white, gray, or dark']],
                        'items'   => [['title','Column heading (optional)'],['body','Column text content'],['image','Optional image for the column'],['button_label','CTA button text'],['external_url','CTA button link']],
                    ],
                    [
                        'type'    => 'stats',
                        'label'   => 'Stats / Counters',
                        'desc'    => 'Animated number counters that count up when the visitor scrolls to them. Great for showcasing key metrics.',
                        'settings'=> [['dark','true — dark background. false — brand-colour background.']],
                        'items'   => [['title','The number to display. Include prefix/suffix in the string, e.g. 20+ or $1,000'],['subtitle','Label below the number, e.g. Clients Served'],['body','Optional small description below the label']],
                    ],
                    [
                        'type'    => 'team',
                        'label'   => 'Team',
                        'desc'    => 'A grid of staff profile cards with photos, names, roles, and bios.',
                        'settings'=> [['columns','Number of cards per row (default: 4)']],
                        'items'   => [['title','Full name'],['subtitle','Job title / role'],['body','Short biography'],['image','Profile photo']],
                    ],
                    [
                        'type'    => 'clients',
                        'label'   => 'Clients',
                        'desc'    => 'A grid of client logos.',
                        'settings'=> [['columns','Number of logos per row (default: 5)']],
                        'items'   => [['title','Client name (used as alt text)'],['image','Client logo image']],
                    ],
                    [
                        'type'    => 'partners',
                        'label'   => 'Partners',
                        'desc'    => 'Identical to Clients — a grid of partner/supplier logos.',
                        'settings'=> [['columns','Number of logos per row']],
                        'items'   => [['title','Partner name'],['image','Partner logo']],
                    ],
                    [
                        'type'    => 'gallery',
                        'label'   => 'Gallery',
                        'desc'    => 'An image/media grid where clicking a card opens a popup. Supports image lightbox, embedded video, or rich text popups.',
                        'settings'=> [['columns','Number of columns (2, 3, 4, 5, or 6)']],
                        'items'   => [['title','Card title'],['subtitle','Card subtitle/caption'],['image','Thumbnail image'],['popup_type','image — opens full-size image lightbox. video — plays a video. text — shows rich text.'],['video_url','YouTube, Vimeo, or direct video URL (for popup_type: video)'],['popup_content','HTML content shown in the text popup (for popup_type: text)']],
                    ],
                    [
                        'type'    => 'services',
                        'label'   => 'Services',
                        'desc'    => 'A grid or list of service offerings with icons, titles, and descriptions.',
                        'settings'=> [['columns','Cards per row']],
                        'items'   => [['title','Service name'],['subtitle','Short tagline'],['body','Service description'],['image','Optional icon or image']],
                    ],
                    [
                        'type'    => 'accordion',
                        'label'   => 'Accordion / FAQ',
                        'desc'    => 'Collapsible question-and-answer panels. Clicking a question expands the answer.',
                        'settings'=> [],
                        'items'   => [['title','The question / panel heading'],['body','The answer / expanded content']],
                    ],
                    [
                        'type'    => 'testimonials',
                        'label'   => 'Testimonials',
                        'desc'    => 'Quote cards from clients or partners.',
                        'settings'=> [],
                        'items'   => [['body','The quote text'],['title','Person\'s full name'],['subtitle','Their role and/or organisation'],['image','Optional avatar/photo']],
                    ],
                    [
                        'type'    => 'downloads',
                        'label'   => 'Downloads',
                        'desc'    => 'A list of downloadable files (PDFs, reports, etc.).',
                        'settings'=> [],
                        'items'   => [['title','File name / document title'],['subtitle','Short description'],['external_url','Direct URL to the file (use the path from Media Library)'],['image','Optional thumbnail']],
                    ],
                    [
                        'type'    => 'video',
                        'label'   => 'Video',
                        'desc'    => 'An embedded video section. Supports YouTube, Vimeo, or direct file URLs.',
                        'settings'=> [],
                        'items'   => [['title','Optional video title'],['subtitle','Optional caption'],['video_url','Full URL of the video to embed']],
                    ],
                    [
                        'type'    => 'cta',
                        'label'   => 'Call to Action',
                        'desc'    => 'A bold full-width banner prompting visitors to take action. Supports up to two buttons.',
                        'settings'=> [['bg_image','Optional background image path from Media Library']],
                        'items'   => [['body','Supporting text below the section title'],['button_label','Primary button text (first item)'],['external_url','Primary button link'],['button_label','Secondary button text (second item — add a second section item)'],['external_url','Secondary button link']],
                    ],
                    [
                        'type'    => 'contact',
                        'label'   => 'Contact Form',
                        'desc'    => 'A two-column section with contact details on the left and the enquiry form on the right. Contact details are pulled automatically from Website Settings.',
                        'settings'=> [],
                        'items'   => [['body','Introductory paragraph shown above the contact details']],
                    ],
                ] as $type)
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <div class="flex items-center gap-3 bg-gray-50 border-b border-gray-200 px-4 py-3">
                        <code class="bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs font-mono font-bold">{{ $type['type'] }}</code>
                        <span class="font-semibold text-gray-800 text-sm">{{ $type['label'] }}</span>
                    </div>
                    <div class="p-4">
                        <p class="text-sm text-gray-600 mb-3">{{ $type['desc'] }}</p>
                        @if(count($type['settings']))
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Settings</p>
                        <ul class="text-sm space-y-1 mb-3">
                            @foreach($type['settings'] as $s)
                            <li class="flex gap-2 text-gray-600"><code class="bg-gray-100 px-1.5 py-0.5 rounded text-xs font-mono flex-shrink-0">{{ $s[0] }}</code><span>{{ $s[1] }}</span></li>
                            @endforeach
                        </ul>
                        @endif
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Item Fields</p>
                        <ul class="text-sm space-y-1">
                            @foreach($type['items'] as $f)
                            <li class="flex gap-2 text-gray-600"><code class="bg-gray-100 px-1.5 py-0.5 rounded text-xs font-mono flex-shrink-0">{{ $f[0] }}</code><span>{{ $f[1] }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endforeach

            </div>
        </section>

        {{-- SECTION ITEMS --}}
        <section id="section-items" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">8</div>
                <h2 class="text-2xl font-bold text-gray-900">Section Items</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-6">
                Items are the individual pieces of content within a section. A carousel section has one item per slide. A team section has one item per team member. A gallery section has one item per image card.
            </p>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Adding Items</h3>
            <ol class="space-y-2 mb-6 text-sm text-gray-600">
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">1.</span>Open the Section Builder for a page.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">2.</span>Click <strong>Add Item</strong> on the section you want to populate.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">3.</span>Fill in the fields relevant to that section type (see Section Types Reference).</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">4.</span>To upload an image, click the image field — this opens the Media Library picker.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">5.</span>Save the item. Repeat for additional items.</li>
            </ol>

            <h3 class="text-base font-semibold text-gray-800 mb-3">All Available Item Fields</h3>
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 w-1/4">Field</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Title</td><td class="px-4 py-3 text-gray-600">Primary text. For team: the person's name. For stats: the number. For gallery: the card heading.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Subtitle</td><td class="px-4 py-3 text-gray-600">Secondary text shown below or near the title. For team: the job title. For stats: the metric label.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Body</td><td class="px-4 py-3 text-gray-600">Longer text content. For team: biography. For text_content: the main paragraph. Use <code class="bg-gray-100 px-1 rounded">\n\n</code> to create paragraph breaks.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Image</td><td class="px-4 py-3 text-gray-600">Image file. For carousel: slide background. For team: profile photo. For gallery: thumbnail. Click to open the Media Library picker.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Button Label</td><td class="px-4 py-3 text-gray-600">Text displayed on the action button, e.g. <em>Learn More</em>, <em>Request a Demo</em>.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">External URL</td><td class="px-4 py-3 text-gray-600">The destination URL for the button. Can be a path (<code class="bg-gray-100 px-1 rounded">/contact</code>) or a full URL.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Popup Type</td><td class="px-4 py-3 text-gray-600">For gallery items. <code class="bg-gray-100 px-1 rounded">image</code> — lightbox. <code class="bg-gray-100 px-1 rounded">video</code> — video player. <code class="bg-gray-100 px-1 rounded">text</code> — rich text panel.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Video URL</td><td class="px-4 py-3 text-gray-600">Full URL of a YouTube, Vimeo, or direct video file. Used when Popup Type is <code class="bg-gray-100 px-1 rounded">video</code>.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Popup Content</td><td class="px-4 py-3 text-gray-600">HTML content shown in a text popup. Used when Popup Type is <code class="bg-gray-100 px-1 rounded">text</code>. Basic HTML tags are supported.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Sort Order</td><td class="px-4 py-3 text-gray-600">Controls the display order. Drag-and-drop reordering is available on the items list.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Status</td><td class="px-4 py-3 text-gray-600"><strong>Active</strong> — visible. <strong>Inactive</strong> — hidden without deleting.</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="bg-amber-50 border-l-4 border-amber-500 rounded-r-lg p-4">
                <p class="text-sm text-amber-800"><strong>Reordering:</strong> Use the drag handle (⋮⋮) on the left side of each item row to drag it to a new position. Click <strong>Save Order</strong> after rearranging.</p>
            </div>
        </section>

        {{-- MENUS --}}
        <section id="menus" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">9</div>
                <h2 class="text-2xl font-bold text-gray-900">Navigation Menus</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-2">Located at <strong>Admin → Menus</strong>.</p>
            <p class="text-gray-500 text-sm mb-6">Path: <code class="bg-gray-100 px-1.5 py-0.5 rounded">/admin/menus</code></p>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Menu Locations</h3>
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 w-1/4">Location</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Where it appears</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="px-4 py-3 font-medium text-gray-800">main</td><td class="px-4 py-3 text-gray-600">The primary navigation bar at the top of every page. Supports dropdown sub-menus.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">footer</td><td class="px-4 py-3 text-gray-600">The links column in the site footer.</td></tr>
                    </tbody>
                </table>
            </div>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Creating a Menu Item</h3>
            <ol class="space-y-2 mb-6 text-sm text-gray-600">
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">1.</span>Open a menu and click <strong>Add Item</strong>.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">2.</span>Enter the <strong>Label</strong> (text shown in the nav).</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">3.</span>Either select a <strong>Page</strong> (the URL is resolved automatically) or enter a custom <strong>URL</strong> (e.g. <code class="bg-gray-100 px-1 rounded">/contact</code> or an external link).</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">4.</span>Set <strong>Target</strong>: <code class="bg-gray-100 px-1 rounded">_self</code> opens in the same tab, <code class="bg-gray-100 px-1 rounded">_blank</code> opens in a new tab.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">5.</span>Save.</li>
            </ol>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Creating Dropdown Sub-menus</h3>
            <p class="text-sm text-gray-600 mb-3">A menu item with children will show a dropdown on hover in the navigation bar.</p>
            <ol class="space-y-2 mb-6 text-sm text-gray-600">
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">1.</span>Create the parent menu item first (e.g. <em>Corporate</em>).</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">2.</span>Click <strong>Add Sub-item</strong> (or <strong>Add Child</strong>) under the parent item.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">3.</span>Fill in the label and URL for each child item.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">4.</span>For L3 pages, enter the full path as the URL: e.g. <code class="bg-gray-100 px-1 rounded">/corporate/team</code>.</li>
            </ol>

            <div class="bg-blue-50 border-l-4 border-blue-500 rounded-r-lg p-4">
                <p class="text-sm text-blue-800"><strong>L3 page URLs:</strong> When linking to an L3 page (e.g. Team under Corporate), always enter the full two-segment URL manually: <code class="bg-blue-100 px-1 rounded">/corporate/team</code>. The page picker only generates the page slug, not the full hierarchical path.</p>
            </div>
        </section>

        {{-- MEDIA --}}
        <section id="media" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">10</div>
                <h2 class="text-2xl font-bold text-gray-900">Media Library</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-2">Located at <strong>Admin → Media Library</strong>.</p>
            <p class="text-gray-500 text-sm mb-6">Path: <code class="bg-gray-100 px-1.5 py-0.5 rounded">/admin/media</code></p>

            <p class="text-gray-600 leading-relaxed mb-6">
                All images and files used on the site are managed here. Upload assets once and reuse them across multiple sections and pages.
            </p>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Uploading Files</h3>
            <ol class="space-y-2 mb-6 text-sm text-gray-600">
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">1.</span>Click <strong>Upload</strong> or drag files into the upload area.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">2.</span>Supported formats: JPG, PNG, GIF, SVG, WebP, PDF, and common document types.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">3.</span>After upload, the file appears in the library grid.</li>
            </ol>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Using Media in Sections</h3>
            <p class="text-sm text-gray-600 mb-3">When editing a section item's image field, a <strong>Media Picker</strong> button opens the library. Click any file to select it. The path is inserted automatically.</p>
            <p class="text-sm text-gray-600 mb-6">For download links or video references, copy the file path shown in the media library and paste it into the <strong>External URL</strong> or <strong>Video URL</strong> field of the section item.</p>

            <div class="bg-amber-50 border-l-4 border-amber-500 rounded-r-lg p-4">
                <p class="text-sm text-amber-800"><strong>Image optimisation:</strong> Compress images before uploading. Recommended maximum width for hero/carousel images is 1920px. Profile photos and logos can be much smaller (400–600px wide). This keeps page load times fast.</p>
            </div>
        </section>

        {{-- FORM SUBMISSIONS --}}
        <section id="submissions" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">11</div>
                <h2 class="text-2xl font-bold text-gray-900">Form Submissions</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-2">Located at <strong>Admin → Submissions</strong>.</p>
            <p class="text-gray-500 text-sm mb-6">Path: <code class="bg-gray-100 px-1.5 py-0.5 rounded">/admin/submissions</code></p>

            <p class="text-gray-600 leading-relaxed mb-6">
                Every time a visitor completes the contact form on the public site, a submission is saved here. Submissions are never lost — even if you don't have email notifications configured.
            </p>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Submission Fields</h3>
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 w-1/4">Field</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Name</td><td class="px-4 py-3 text-gray-600">Submitter's full name (required).</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Email</td><td class="px-4 py-3 text-gray-600">Submitter's email address (required). Click to send a reply.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Phone</td><td class="px-4 py-3 text-gray-600">Optional phone number provided by the submitter.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Subject</td><td class="px-4 py-3 text-gray-600">Optional subject line entered by the submitter.</td></tr>
                        <tr><td class="px-4 py-3 font-medium text-gray-800">Message</td><td class="px-4 py-3 text-gray-600">The full enquiry message (required).</td></tr>
                    </tbody>
                </table>
            </div>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Submission Status</h3>
            <p class="text-sm text-gray-600 mb-3">Each submission has a status to help you track follow-up:</p>
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="px-4 py-3 w-1/4"><span class="inline-flex px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs font-medium">New</span></td><td class="px-4 py-3 text-gray-600">Just received — not yet reviewed.</td></tr>
                        <tr><td class="px-4 py-3"><span class="inline-flex px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">Read</span></td><td class="px-4 py-3 text-gray-600">Opened and reviewed.</td></tr>
                        <tr><td class="px-4 py-3"><span class="inline-flex px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">Archived</span></td><td class="px-4 py-3 text-gray-600">Processed / no further action needed.</td></tr>
                    </tbody>
                </table>
            </div>

            <p class="text-sm text-gray-600">To change status, open a submission and use the status dropdown. To delete a submission permanently, use the <strong>Delete</strong> button.</p>
        </section>

        {{-- USERS --}}
        <section id="users" class="scroll-mt-4">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">12</div>
                <h2 class="text-2xl font-bold text-gray-900">User Management</h2>
            </div>

            <p class="text-gray-600 leading-relaxed mb-2">Located at <strong>Admin → Users</strong>.</p>
            <p class="text-gray-500 text-sm mb-6">Path: <code class="bg-gray-100 px-1.5 py-0.5 rounded">/admin/users</code></p>

            <h3 class="text-base font-semibold text-gray-800 mb-3">User Roles</h3>
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 w-1/4">Role</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700">Permissions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-4 py-3"><span class="inline-flex px-2 py-0.5 bg-red-100 text-red-700 rounded text-xs font-semibold">super_admin</span></td>
                            <td class="px-4 py-3 text-gray-600">Full access to all areas including Website Settings, Theme, Users, and all content. Can create, edit, and delete users.</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3"><span class="inline-flex px-2 py-0.5 bg-amber-100 text-amber-700 rounded text-xs font-semibold">admin</span></td>
                            <td class="px-4 py-3 text-gray-600">Full access to content (pages, sections, media, menus, submissions). Cannot manage users or change global settings.</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3"><span class="inline-flex px-2 py-0.5 bg-blue-100 text-blue-700 rounded text-xs font-semibold">editor</span></td>
                            <td class="px-4 py-3 text-gray-600">Can manage pages, sections, and section items. Cannot access settings, theme, menus, users, or submissions.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Creating a User</h3>
            <ol class="space-y-2 mb-6 text-sm text-gray-600">
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">1.</span>Click <strong>New User</strong>.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">2.</span>Enter the user's <strong>Name</strong>, <strong>Email</strong>, and a secure <strong>Password</strong>.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">3.</span>Select the appropriate <strong>Role</strong>.</li>
                <li class="flex gap-2"><span class="font-bold text-red-600 flex-shrink-0">4.</span>Save. The user can now log in at <code class="bg-gray-100 px-1 rounded">/login</code>.</li>
            </ol>

            <h3 class="text-base font-semibold text-gray-800 mb-3">Changing a Password</h3>
            <p class="text-sm text-gray-600 mb-6">Edit any user and enter a new password in the Password field. Leave the field blank to keep the existing password unchanged.</p>

            <div class="bg-red-50 border-l-4 border-red-500 rounded-r-lg p-4">
                <p class="text-sm text-red-800"><strong>Security:</strong> Only <code class="bg-red-100 px-1 rounded">super_admin</code> users can access the Users section. Create admin and editor accounts for staff who manage content, and reserve super_admin for technical administrators only.</p>
            </div>
        </section>

    </div>
</div>
@endsection
