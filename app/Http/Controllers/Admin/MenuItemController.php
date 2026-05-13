<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function store(Request $request, Menu $menu)
    {
        $request->validate([
            'label'     => ['required', 'string', 'max:100'],
            'page_id'   => ['nullable', 'exists:pages,id'],
            'url'       => ['nullable', 'string', 'max:500'],
            'parent_id' => ['nullable', 'exists:menu_items,id'],
            'target'    => ['in:_self,_blank'],
        ]);

        $data = $request->only('label', 'page_id', 'url', 'parent_id', 'target');
        $data['menu_id'] = $menu->id;
        $data['sort_order'] = $menu->allItems()->max('sort_order') + 1;

        MenuItem::create($data);

        return back()->with('success', 'Item added.');
    }

    public function update(Request $request, MenuItem $item)
    {
        $request->validate([
            'label'     => ['required', 'string', 'max:100'],
            'page_id'   => ['nullable', 'exists:pages,id'],
            'url'       => ['nullable', 'string', 'max:500'],
            'target'    => ['in:_self,_blank'],
            'status'    => ['in:active,inactive'],
        ]);

        $item->update($request->only('label', 'page_id', 'url', 'target', 'status'));

        return back()->with('success', 'Item updated.');
    }

    public function destroy(MenuItem $item)
    {
        $item->delete();
        return back()->with('success', 'Item removed.');
    }

    public function reorder(Request $request)
    {
        $request->validate(['order' => 'required|array']);
        foreach ($request->order as $position => $id) {
            MenuItem::where('id', $id)->update(['sort_order' => $position]);
        }
        return response()->json(['ok' => true]);
    }
}
