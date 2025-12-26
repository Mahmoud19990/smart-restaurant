<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\MenuCategory;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $items = MenuItem::with('menuCategory')->get();
        return view('admin.menu.index', compact('items'));
    }

    public function create()
    {
        $categories = MenuCategory::all();
        return view('admin.menu.create', compact('categories'));
    }

 public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|min:3|max:100',
        'price' => 'required|numeric|min:1',
        'menu_category_id' => 'required|exists:menu_categories,id',
    ]);

    MenuItem::create($validated);

    return redirect('/admin/menu')->with('success', 'Item added successfully');
}


    public function edit($id)
    {
        $item = MenuItem::findOrFail($id);
        $categories = MenuCategory::all();
        return view('admin.menu.edit', compact('item', 'categories'));
    }

 public function update(Request $request, $id)
{
    $validated = $request->validate([
        'name' => 'required|string|min:3|max:100',
        'price' => 'required|numeric|min:1',
        'menu_category_id' => 'required|exists:menu_categories,id',
    ]);

    $item = MenuItem::findOrFail($id);
    $item->update($validated);

    return redirect('/admin/menu')->with('success', 'Item updated successfully');
}


    public function destroy($id)
    {
        MenuItem::destroy($id);
        return redirect('/admin/menu');
    }
}
