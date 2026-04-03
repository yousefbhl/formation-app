<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Formation;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $formations = Formation::with('category')->published()->latest()->limit(6)->get();
        $categories = Category::withCount('formations')->where('is_active', true)->get();
        $posts      = Post::with('author')->published()->latest()->limit(3)->get();
        return view('public.pages.home', compact('formations', 'categories', 'posts'));
    }

    public function about()
    {
        return view('public.pages.about');
    }
}
