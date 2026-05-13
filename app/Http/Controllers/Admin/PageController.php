<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePageRequest;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::whereNull('parent_page_id')
            ->with('children.children')
            ->orderBy('sort_order')
            ->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        $parents = Page::whereIn('page_level', [1, 2])->orderBy('title')->get();
        return view('admin.pages.create', compact('parents'));
    }

    public function store(StorePageRequest $request)
    {
        $data = $request->validated();
        $data['page_level'] = $this->resolveLevel($data['parent_page_id'] ?? null);

        Page::create($data);

        return redirect()->route('admin.pages.index')->with('success', 'Page created.');
    }

    public function edit(Page $page)
    {
        $parents = Page::whereIn('page_level', [1, 2])
            ->where('id', '!=', $page->id)
            ->orderBy('title')
            ->get();

        return view('admin.pages.edit', compact('page', 'parents'));
    }

    public function update(UpdatePageRequest $request, Page $page)
    {
        $data = $request->validated();
        $data['page_level'] = $this->resolveLevel($data['parent_page_id'] ?? null);

        $page->update($data);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated.');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return back()->with('success', 'Page deleted.');
    }

    public function duplicate(Page $page)
    {
        $new = $page->replicate();
        $new->title = $page->title . ' (Copy)';
        $new->slug = $page->slug . '-copy-' . time();
        $new->status = 'draft';
        $new->published_at = null;
        $new->save();

        foreach ($page->sections as $section) {
            $newSection = $section->replicate();
            $newSection->page_id = $new->id;
            $newSection->save();

            foreach ($section->items as $item) {
                $newItem = $item->replicate();
                $newItem->page_section_id = $newSection->id;
                $newItem->save();
            }
        }

        return redirect()->route('admin.pages.edit', $new)->with('success', 'Page duplicated.');
    }

    public function reorder(Request $request)
    {
        $request->validate(['order' => 'required|array']);
        foreach ($request->order as $position => $id) {
            Page::where('id', $id)->update(['sort_order' => $position]);
        }
        return response()->json(['ok' => true]);
    }

    private function resolveLevel(?int $parentId): int
    {
        if (! $parentId) {
            return 1;
        }
        $parent = Page::find($parentId);
        return $parent ? min($parent->page_level + 1, 3) : 1;
    }
}
