<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Website;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index()
    {
        $website = Website::first() ?? new Website();
        $theme = $website->theme_settings ?? [];
        return view('admin.theme.index', compact('website', 'theme'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'primary_color'     => ['nullable', 'string', 'max:20'],
            'secondary_color'   => ['nullable', 'string', 'max:20'],
            'accent_color'      => ['nullable', 'string', 'max:20'],
            'header_bg_color'   => ['nullable', 'string', 'max:20'],
            'header_link_color' => ['nullable', 'string', 'max:20'],
            'font_heading'      => ['nullable', 'string', 'max:100'],
            'font_body'         => ['nullable', 'string', 'max:100'],
            'header_style'      => ['nullable', 'string', 'max:50'],
            'footer_style'      => ['nullable', 'string', 'max:50'],
            'button_style'      => ['nullable', 'string', 'max:50'],
            'section_spacing'   => ['nullable', 'string', 'max:20'],
            'animations'        => ['nullable', 'boolean'],
            'show_topbar'       => ['nullable', 'boolean'],
            'custom_css'        => ['nullable', 'string'],
        ]);

        $website = Website::firstOrNew();
        $website->theme_settings = array_merge($website->theme_settings ?? [], $validated);
        $website->save();

        return back()->with('success', 'Theme saved.');
    }
}
