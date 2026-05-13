<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePageSectionRequest;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\Request;

class PageSectionController extends Controller
{
    public function index(Page $page)
    {
        $sections = $page->sections()->with('items')->get();
        return view('admin.sections.index', compact('page', 'sections'));
    }

    public function store(StorePageSectionRequest $request, Page $page)
    {
        $data = $request->validated();
        $data['page_id'] = $page->id;
        $data['sort_order'] = $page->sections()->max('sort_order') + 1;

        $section = PageSection::create($data);

        return redirect()->route('admin.pages.sections.index', $page)
            ->with('success', 'Section added.');
    }

    public function edit(PageSection $section)
    {
        return view('admin.sections.edit', compact('section'));
    }

    public function update(StorePageSectionRequest $request, PageSection $section)
    {
        $section->update($request->validated());
        return redirect()->route('admin.pages.sections.index', $section->page_id)
            ->with('success', 'Section updated.');
    }

    public function destroy(PageSection $section)
    {
        $pageId = $section->page_id;
        $section->delete();
        return redirect()->route('admin.pages.sections.index', $pageId)
            ->with('success', 'Section deleted.');
    }

    public function reorder(Request $request)
    {
        $request->validate(['order' => 'required|array']);
        foreach ($request->order as $position => $id) {
            PageSection::where('id', $id)->update(['sort_order' => $position]);
        }
        return response()->json(['ok' => true]);
    }
}
