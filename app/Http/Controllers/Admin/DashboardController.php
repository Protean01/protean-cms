<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormSubmission;
use App\Models\Media;
use App\Models\Page;
use App\Models\User;
use App\Models\Website;

class DashboardController extends Controller
{
    public function index()
    {
        if (! Website::exists()) {
            return redirect()->route('admin.setup');
        }

        $stats = [
            'pages'       => Page::count(),
            'published'   => Page::where('status', 'published')->count(),
            'media'       => Media::count(),
            'users'       => User::count(),
            'submissions' => FormSubmission::where('status', 'new')->count(),
        ];

        $recentSubmissions = FormSubmission::latest()->take(5)->get();
        $recentPages = Page::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentSubmissions', 'recentPages'));
    }
}
