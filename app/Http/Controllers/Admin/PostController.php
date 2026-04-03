<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage-blog');
    }

    public function index(Request $request)
    {
        $query = Post::with(['category', 'author']);
        if ($request->search) {
            $query->where('title_fr', 'like', "%{$request->search}%")
                  ->orWhere('title_en', 'like', "%{$request->search}%");
        }
        $posts = $query->latest()->paginate(15);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'         => 'required|exists:categories,id',
            'title_fr'            => 'required|string|max:255',
            'title_en'            => 'required|string|max:255',
            'content_fr'          => 'required|string',
            'content_en'          => 'required|string',
            'status'              => 'required|in:draft,published,archived',
            'image'               => 'nullable|image|max:2048',
            'seo_title_fr'        => 'nullable|string|max:255',
            'seo_title_en'        => 'nullable|string|max:255',
            'meta_description_fr' => 'nullable|string|max:500',
            'meta_description_en' => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }
        $data['author_id'] = auth()->id();
        if ($data['status'] === 'published') $data['published_at'] = now();

        Post::create($data);
        return redirect()->route('admin.posts.index')->with('success', 'Article créé.');
    }

    public function edit(Post $post)
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'category_id'         => 'required|exists:categories,id',
            'title_fr'            => 'required|string|max:255',
            'title_en'            => 'required|string|max:255',
            'content_fr'          => 'required|string',
            'content_en'          => 'required|string',
            'status'              => 'required|in:draft,published,archived',
            'image'               => 'nullable|image|max:2048',
            'seo_title_fr'        => 'nullable|string|max:255',
            'seo_title_en'        => 'nullable|string|max:255',
            'meta_description_fr' => 'nullable|string|max:500',
            'meta_description_en' => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('image')) {
            if ($post->image) Storage::disk('public')->delete($post->image);
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);
        return redirect()->route('admin.posts.index')->with('success', 'Article mis à jour.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return response()->json(['success' => true]);
    }
}
