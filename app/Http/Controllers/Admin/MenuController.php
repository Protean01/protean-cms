<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::withCount('allItems')->get();
        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:50'],
        ]);

        $menu = Menu::create($request->only('title', 'location'));

        return redirect()->route('admin.menus.edit', $menu)->with('success', 'Menu created.');
    }

    public function edit(Menu $menu)
    {
        $menu->load('allItems.page');
        $pages = \App\Models\Page::orderBy('title')->get();
        return view('admin.menus.edit', compact('menu', 'pages'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'title'    => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:50'],
            'status'   => ['required', 'in:active,inactive'],
        ]);

        $menu->update($request->only('title', 'location', 'status'));

        return back()->with('success', 'Menu updated.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('admin.menus.index')->with('success', 'Menu deleted.');
    }
}
