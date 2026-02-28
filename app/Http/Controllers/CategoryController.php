<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::orderBy('sort_order', 'asc')->paginate(10);
        $minOrder = Category::min('sort_order');
        $maxOrder = Category::max('sort_order');
        return view('categories.index', compact('categories', 'minOrder', 'maxOrder'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        // Set the sort_order to the end of the list
        $validated['sort_order'] = Category::max('sort_order') + 1;
        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->route('categories.index')->with('error', 'Kategori tidak bisa dihapus karena masih memiliki produk');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus');
    }

    /**
     * Move the category one position up (decrease sort_order)
     */
    public function moveUp(Category $category)
    {
        $prev = Category::where('sort_order', '<', $category->sort_order)->orderBy('sort_order', 'desc')->first();
        if ($prev) {
            $temp = $prev->sort_order;
            $prev->sort_order = $category->sort_order;
            $category->sort_order = $temp;
            $prev->save();
            $category->save();
        }

        return redirect()->back();
    }

    /**
     * Move the category one position down (increase sort_order)
     */
    public function moveDown(Category $category)
    {
        $next = Category::where('sort_order', '>', $category->sort_order)->orderBy('sort_order', 'asc')->first();
        if ($next) {
            $temp = $next->sort_order;
            $next->sort_order = $category->sort_order;
            $category->sort_order = $temp;
            $next->save();
            $category->save();
        }

        return redirect()->back();
    }
}
