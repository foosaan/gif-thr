<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type', 'photo');

        $categories = Category::where('type', $type)
            ->withCount('photos as media_count')
            ->orderBy('order')
            ->get();

        // Get cover image for each category
        foreach ($categories as $category) {
            $category->cover = $category->photos()->first();
        }

        return view('admin.categories.index', compact('categories', 'type'));
    }

    public function show(Category $category)
    {
        $media = $category->photos()->orderBy('order')->get();

        return view('admin.categories.show', compact('category', 'media'));
    }

    public function create(Request $request)
    {
        $type = $request->query('type', 'photo');

        return view('admin.categories.form', compact('type'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:photo,video',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'type' => $request->type,
            'order' => Category::max('order') + 1,
        ]);

        return redirect()->route('admin.categories.index', ['type' => $request->type])
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|string|max:255']);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('admin.categories.index', ['type' => $category->type])
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Category $category)
    {
        $type = $category->type;
        $category->delete();

        return redirect()->route('admin.categories.index', ['type' => $type])
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
