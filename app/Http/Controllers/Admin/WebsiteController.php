<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateWebsiteRequest;
use App\Models\Website;
use Illuminate\Support\Facades\Storage;

class WebsiteController extends Controller
{
    public function index()
    {
        $website = Website::first() ?? new Website();
        return view('admin.settings.index', compact('website'));
    }

    public function update(UpdateWebsiteRequest $request)
    {
        $website = Website::firstOrNew();
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($website->logo) {
                Storage::disk('public')->delete($website->logo);
            }
            $data['logo'] = $request->file('logo')->store('branding', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($website->favicon) {
                Storage::disk('public')->delete($website->favicon);
            }
            $data['favicon'] = $request->file('favicon')->store('branding', 'public');
        }

        $website->fill($data)->save();

        return back()->with('success', 'Settings saved.');
    }
}
