<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SetupController extends Controller
{
    public function index()
    {
        $website = Website::first();
        return view('admin.setup.index', compact('website'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'footer_tagline'  => ['nullable', 'string', 'max:500'],
            'default_description' => ['nullable', 'string', 'max:500'],
            'logo'            => ['nullable', 'file', 'image', 'max:2048'],
            'favicon'         => ['nullable', 'file', 'image', 'max:512'],
            'address'         => ['nullable', 'string', 'max:255'],
            'phone'           => ['nullable', 'string', 'max:50'],
            'email'           => ['nullable', 'email', 'max:255'],
            'facebook'        => ['nullable', 'url', 'max:500'],
            'linkedin'        => ['nullable', 'url', 'max:500'],
            'twitter'         => ['nullable', 'url', 'max:500'],
            'instagram'       => ['nullable', 'url', 'max:500'],
            'youtube'         => ['nullable', 'url', 'max:500'],
            'primary_color'   => ['nullable', 'string', 'max:20'],
            'secondary_color' => ['nullable', 'string', 'max:20'],
            'accent_color'    => ['nullable', 'string', 'max:20'],
            'font_heading'    => ['nullable', 'string', 'max:100'],
            'font_body'       => ['nullable', 'string', 'max:100'],
        ]);

        $website = Website::firstOrNew();

        if ($request->hasFile('logo')) {
            if ($website->logo) {
                Storage::disk('public')->delete($website->logo);
            }
            $website->logo = $request->file('logo')->store('branding', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($website->favicon) {
                Storage::disk('public')->delete($website->favicon);
            }
            $website->favicon = $request->file('favicon')->store('branding', 'public');
        }

        $website->name   = $validated['name'];
        $website->status = 'active';

        $website->seo_defaults = [
            'default_title'       => $validated['name'] . ' — ' . ($validated['footer_tagline'] ?? ''),
            'default_description' => $validated['default_description'] ?? '',
            'footer_tagline'      => $validated['footer_tagline'] ?? '',
        ];

        $website->contact_info = [
            'address'   => $validated['address']   ?? '',
            'phone'     => $validated['phone']     ?? '',
            'email'     => $validated['email']     ?? '',
            'facebook'  => $validated['facebook']  ?? '',
            'linkedin'  => $validated['linkedin']  ?? '',
            'twitter'   => $validated['twitter']   ?? '',
            'instagram' => $validated['instagram'] ?? '',
            'youtube'   => $validated['youtube']   ?? '',
        ];

        $existing = $website->theme_settings ?? [];
        $website->theme_settings = array_merge($existing, [
            'primary_color'   => $validated['primary_color']   ?? '#dc2626',
            'secondary_color' => $validated['secondary_color'] ?? '#111827',
            'accent_color'    => $validated['accent_color']    ?? '#f59e0b',
            'font_heading'    => $validated['font_heading']    ?? '',
            'font_body'       => $validated['font_body']       ?? '',
            'animations'      => true,
            'show_topbar'     => true,
            'button_style'    => 'rounded',
            'section_spacing' => 'normal',
            'custom_css'      => '',
        ]);

        $website->save();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Website configured successfully. Welcome to Protean CMS!');
    }
}
