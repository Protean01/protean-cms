<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSectionItemRequest;
use App\Models\PageSection;
use App\Models\SectionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SectionItemController extends Controller
{
    public function store(StoreSectionItemRequest $request, PageSection $section)
    {
        $data = $request->validated();
        $data['page_section_id'] = $section->id;
        $data['sort_order'] = $section->items()->max('sort_order') + 1;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('sections', 'public');
        }

        SectionItem::create($data);

        return redirect()->route('admin.pages.sections.index', $section->page_id)
            ->with('success', 'Item added.');
    }

    public function edit(SectionItem $item)
    {
        $media = Media::where('type', 'image')->latest()->limit(80)->get();
        return view('admin.sections.item-edit', compact('item', 'media'));
    }

    public function update(StoreSectionItemRequest $request, SectionItem $item)
    {
        $data = $request->validated();

        $clearImage = (bool) ($data['clear_image'] ?? false);
        $imagePath  = $data['image_path'] ?? null;
        unset($data['clear_image'], $data['image_path']);

        if ($clearImage) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = null;
        } elseif ($request->hasFile('image')) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('sections', 'public');
        } elseif ($imagePath) {
            $data['image'] = $imagePath;
        }

        $item->update($data);

        return redirect()->route('admin.pages.sections.index', $item->section->page_id)
            ->with('success', 'Item updated.');
    }

    public function destroy(SectionItem $item)
    {
        $pageId = $item->section->page_id;
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();

        return redirect()->route('admin.pages.sections.index', $pageId)
            ->with('success', 'Item deleted.');
    }

    public function reorder(Request $request)
    {
        $request->validate(['order' => 'required|array']);
        foreach ($request->order as $position => $id) {
            SectionItem::where('id', $id)->update(['sort_order' => $position]);
        }
        return response()->json(['ok' => true]);
    }
}
