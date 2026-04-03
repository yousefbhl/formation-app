<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with(['category', 'author'])->published();
        if ($request->search) {
            $locale = app()->getLocale();
            $query->where("title_{$locale}", 'like', "%{$request->search}%");
        }
        $posts = $query->latest()->paginate(9);
        return view('public.posts.index', compact('posts'));
    }

    public function show(string $locale, string $slug)
    {
        $slugField = "slug_{$locale}";
        $post      = Post::with(['category', 'author'])
            ->published()
            ->where($slugField, $slug)
            ->firstOrFail();
        return view('public.posts.show', compact('post'));
    }
}
