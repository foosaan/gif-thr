<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\ImageOptimizer;
use App\Models\Category;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type', 'photo');
        $items = Photo::with('category')->where('type', $type)->orderBy('order')->get();

        return view('admin.photos.index', [
            'items' => $items,
            'type' => $type,
        ]);
    }

    public function create(Request $request)
    {
        $type = $request->query('type', 'photo');
        $categories = Category::where('type', $type)->orderBy('order')->get();
        $selectedCategory = $request->query('category');
        return view('admin.photos.form', compact('categories', 'selectedCategory', 'type'));
    }

    public function store(Request $request)
    {
        $type = $request->input('upload_type', 'photo');

        if ($type === 'video') {
            // Video: save Google Drive link
            $request->validate([
                'category_id' => 'required|exists:categories,id',
                'video_url' => 'required|url',
                'title' => 'required|string|max:255',
                'is_featured' => 'nullable|boolean',
            ]);

            Photo::create([
                'title' => $request->title,
                'category_id' => $request->category_id,
                'video_url' => $request->video_url,
                'image_path' => null,
                'thumbnail_path' => null,
                'type' => 'video',
                'description' => $request->description,
                'is_featured' => $request->boolean('is_featured'),
                'order' => Photo::max('order') + 1,
            ]);

            if ($request->has('redirect_category')) {
                return redirect()->route('admin.categories.show', $request->redirect_category)->with('success', 'Video berhasil ditambahkan!');
            }

            return redirect()->route('admin.photos.index', ['type' => 'video'])->with('success', 'Video berhasil ditambahkan!');
        }

        // Photo: upload files
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'files' => 'required|array|min:1',
            'files.*' => 'file|mimes:jpeg,png,jpg,webp|max:1048576',
            'titles' => 'nullable|array',
            'titles.*' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
        ]);

        $photoCount = 0;

        foreach ($request->file('files') as $index => $file) {
            $path = $file->store('photos', 'public');

            $title = $request->input("titles.{$index}")
                ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

            $thumbnailPath = ImageOptimizer::generateThumbnail($file, $path);

            Photo::create([
                'title' => $title,
                'category_id' => $request->category_id,
                'image_path' => $path,
                'thumbnail_path' => $thumbnailPath,
                'type' => 'photo',
                'description' => null,
                'is_featured' => $request->boolean('is_featured'),
                'order' => Photo::max('order') + 1,
            ]);

            $photoCount++;
        }

        $message = "{$photoCount} foto berhasil diupload!";

        if ($request->has('redirect_category')) {
            return redirect()->route('admin.categories.show', $request->redirect_category)->with('success', $message);
        }

        return redirect()->route('admin.photos.index', ['type' => 'photo'])->with('success', $message);
    }

    public function edit(Photo $photo)
    {
        $categories = Category::where('type', $photo->type)->orderBy('order')->get();
        return view('admin.photos.form', compact('photo', 'categories'));
    }

    public function update(Request $request, Photo $photo)
    {
        if ($photo->isVideo()) {
            // Video: update Google Drive link
            $request->validate([
                'title' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'video_url' => 'required|url',
                'description' => 'nullable|string',
                'is_featured' => 'nullable|boolean',
            ]);

            $photo->update([
                'title' => $request->title,
                'category_id' => $request->category_id,
                'video_url' => $request->video_url,
                'description' => $request->description,
                'is_featured' => $request->boolean('is_featured'),
            ]);
        } else {
            // Photo: update with optional file replacement
            $request->validate([
                'title' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:1048576',
                'description' => 'nullable|string',
                'is_featured' => 'nullable|boolean',
            ]);

            $data = [
                'title' => $request->title,
                'category_id' => $request->category_id,
                'description' => $request->description,
                'is_featured' => $request->boolean('is_featured'),
            ];

            if ($request->hasFile('image')) {
                if ($photo->image_path) {
                    Storage::disk('public')->delete($photo->image_path);
                }

                $file = $request->file('image');
                $data['image_path'] = $file->store('photos', 'public');

                if ($photo->thumbnail_path) {
                    Storage::disk('public')->delete($photo->thumbnail_path);
                }
                $data['thumbnail_path'] = ImageOptimizer::generateThumbnail($file, $data['image_path']);
            }

            $photo->update($data);
        }

        return redirect()->route('admin.photos.index', ['type' => $photo->type])
            ->with('success', ($photo->isVideo() ? 'Video' : 'Foto') . ' berhasil diperbarui!');
    }

    public function destroy(Photo $photo)
    {
        $categoryId = $photo->category_id;
        $type = $photo->type;

        // Only delete local files for non-GDrive entries
        if (!$photo->isGdriveVideo()) {
            if ($photo->image_path) {
                Storage::disk('public')->delete($photo->image_path);
            }
            if ($photo->thumbnail_path) {
                Storage::disk('public')->delete($photo->thumbnail_path);
            }
        }

        $photo->delete();

        if (request()->has('from_category')) {
            return redirect()->route('admin.categories.show', $categoryId)->with('success', 'Media berhasil dihapus!');
        }

        return redirect()->route('admin.photos.index', ['type' => $type])->with('success', 'Media berhasil dihapus!');
    }
}
