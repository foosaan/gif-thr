<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Photo;
use App\Models\Setting;
use App\Models\Visitor;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        // Interleave photos from different categories for visual variety
        $photos = $this->interleaveByCategory(
            Photo::with('category')->where('type', 'photo')->orderBy('order')->get()
        );
        $videos = $this->interleaveByCategory(
            Photo::with('category')->where('type', 'video')->orderBy('order')->get()
        );
        $photoCategories = Category::photo()->orderBy('order')->get();
        $videoCategories = Category::video()->orderBy('order')->get();

        // Build settings array from individual Setting::get calls
        $settings = [
            'site_name' => Setting::get('site_name', 'Photography Portfolio'),
            'name' => Setting::get('name'),
            'tagline' => Setting::get('tagline'),
            'bio' => Setting::get('bio'),
            'email' => Setting::get('email'),
            'whatsapp' => Setting::get('whatsapp'),
            'instagram' => Setting::get('instagram'),
            'github' => Setting::get('github'),
            'linkedin' => Setting::get('linkedin'),
            'profile_photo' => Setting::get('profile_photo'),
            'showreel_video' => Setting::get('showreel_video'),
            'cv_file' => Setting::get('cv_file'),
        ];

        // Track visitor
        Visitor::track();
        $visitorCount = Visitor::uniqueCount();

        return view('portfolio.index', compact('photos', 'videos', 'photoCategories', 'videoCategories', 'settings', 'visitorCount'));
    }

    /**
     * Interleave items from different categories (round-robin).
     * Featured items appear first, then alternating between categories.
     */
    private function interleaveByCategory($items)
    {
        // Separate featured and non-featured
        $featured = $items->where('is_featured', true);
        $regular = $items->where('is_featured', false);

        // Group regular items by category
        $grouped = $regular->groupBy('category_id');

        // Round-robin interleave
        $interleaved = collect();
        $queues = $grouped->map(fn($g) => $g->values()->all())->all();

        while (!empty($queues)) {
            foreach ($queues as $catId => &$queue) {
                if (!empty($queue)) {
                    $interleaved->push(array_shift($queue));
                }
                if (empty($queue)) {
                    unset($queues[$catId]);
                }
            }
        }

        // Featured first, then interleaved regular
        return $featured->merge($interleaved);
    }
}
