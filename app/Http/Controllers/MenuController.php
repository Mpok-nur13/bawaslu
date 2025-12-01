<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get menus in hierarchical tree structure
        $menus = Menu::getFlatListWithIndentation();
        return view('admin.menus.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pages = \App\Models\Page::active()->orderBy('title')->get();
        // Get all menus in hierarchical format for dropdown
        $parentMenus = Menu::getFlatListWithIndentation();
        return view('admin.menus.create', compact('pages', 'parentMenus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:menus,id',
            'title' => 'required|string|max:255',
            'link_type' => 'required|in:url,page',
            'url' => 'required_if:link_type,url|nullable|string|max:255',
            'page_id' => 'required_if:link_type,page|nullable|exists:pages,id',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Menu::create($validated);

        return redirect()->route('menus.index')
                        ->with('success', 'Menu berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        return view('admin.menus.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        $pages = \App\Models\Page::active()->orderBy('title')->get();
        // Get all menus except current and its descendants (prevent circular reference)
        $parentMenus = Menu::getFlatListWithIndentation($menu->id);
        
        // Remove descendants from the list
        $descendantIds = $this->getDescendantIds($menu);
        $parentMenus = $parentMenus->filter(function($item) use ($descendantIds) {
            return !in_array($item->id, $descendantIds);
        });
        
        return view('admin.menus.edit', compact('menu', 'pages', 'parentMenus'));
    }

    /**
     * Get all descendant IDs of a menu
     */
    private function getDescendantIds(Menu $menu)
    {
        $ids = [];
        foreach ($menu->children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $this->getDescendantIds($child));
        }
        return $ids;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:menus,id|not_in:' . $menu->id,
            'title' => 'required|string|max:255',
            'link_type' => 'required|in:url,page',
            'url' => 'required_if:link_type,url|nullable|string|max:255',
            'page_id' => 'required_if:link_type,page|nullable|exists:pages,id',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $menu->update($validated);

        return redirect()->route('menus.index')
                        ->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('menus.index')
                        ->with('success', 'Menu berhasil dihapus.');
    }

    /**
     * Update menu order via AJAX
     */
    public function updateOrder(Request $request)
    {
        $order = $request->input('order');

        foreach ($order as $index => $menuId) {
            Menu::where('id', $menuId)->update(['order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Toggle menu status
     */
    public function toggleStatus(Menu $menu)
    {
        $menu->update(['is_active' => !$menu->is_active]);

        return redirect()->route('menus.index')
                        ->with('success', 'Status menu berhasil diubah.');
    }
}
