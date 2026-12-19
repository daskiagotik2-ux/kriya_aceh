<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => Category::withCount('products')->orderBy('name')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.categories.create', ['category' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'name_en' => ['nullable', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);
        Category::create([
            'name' => $data['name'],
            'name_translations' => array_filter(['id' => $data['name'], 'en' => $data['name_en'] ?? null]),
            'icon' => $data['icon'] ?? null,
            'slug' => Str::slug($data['name']),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,'.$category->id],
            'name_en' => ['nullable', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);
        $category->update([
            'name' => $data['name'],
            'name_translations' => array_filter(['id' => $data['name'], 'en' => $data['name_en'] ?? null]),
            'icon' => $data['icon'] ?? null,
            'slug' => Str::slug($data['name']),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        abort_if($category->products()->exists(), 422, 'Kategori masih dipakai oleh produk.');
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
