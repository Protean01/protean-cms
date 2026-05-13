<?php

namespace App\Http\Controllers;

use App\Models\FormSubmission;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $page = Page::where('page_level', 1)
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->with($this->withSections())
            ->first();

        abort_if(! $page, 404);

        return view('public.pages.page', compact('page'));
    }

    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)
            ->where('status', 'published')
            ->with($this->withSections())
            ->firstOrFail();

        return view('public.pages.page', compact('page'));
    }

    public function showNested(string $_parentSlug, string $slug)
    {
        $page = Page::where('slug', $slug)
            ->where('status', 'published')
            ->with($this->withSections())
            ->firstOrFail();

        return view('public.pages.page', compact('page'));
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:50'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        FormSubmission::create([
            ...$validated,
            'form_type' => 'contact',
            'payload'   => $request->except(['_token', 'name', 'email', 'phone', 'subject', 'message']),
            'status'    => 'new',
        ]);

        return back()->with('contact_success', true);
    }

    private function withSections(): array
    {
        return [
            'parent',
            'sections' => function ($q) {
                $q->where('status', 'active')
                    ->orderBy('sort_order')
                    ->with(['items' => function ($q) {
                        $q->where('status', 'active')->orderBy('sort_order');
                    }]);
            },
        ];
    }
}
