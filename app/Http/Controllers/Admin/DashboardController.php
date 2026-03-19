<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Photo;
use App\Models\Visitor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPhotos = Photo::where('type', 'photo')->count();
        $totalVideos = Photo::where('type', 'video')->count();
        $totalCategories = Category::count();
        $featuredCount = Photo::where('is_featured', true)->count();
        $recentPhotos = Photo::with('category')->where('type', 'photo')->latest()->take(4)->get();
        $recentVideos = Photo::with('category')->where('type', 'video')->latest()->take(4)->get();

        $totalVisitors = Visitor::uniqueCount();
        $todayVisitors = Visitor::where('visited_date', now()->toDateString())->count();

        return view('admin.dashboard', compact(
            'totalPhotos', 'totalVideos', 'totalCategories', 'featuredCount',
            'recentPhotos', 'recentVideos', 'totalVisitors', 'todayVisitors'
        ));
    }
}
