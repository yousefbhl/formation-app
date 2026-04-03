<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Formation;
use Illuminate\Http\Request;

class FormationPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Formation::with('category')->published();

        if ($request->category) {
            $locale = app()->getLocale();
            $query->whereHas('category', fn($q) => $q->where("slug_{$locale}", $request->category));
        }

        if ($request->level) {
            $query->where('level', $request->level);
        }

        if ($request->search) {
            $locale = app()->getLocale();
            $query->where("title_{$locale}", 'like', "%{$request->search}%");
        }

        $formations = $query->paginate(12);
        $categories = Category::where('is_active', true)->get();
        return view('public.formations.index', compact('formations', 'categories'));
    }

    public function show(string $locale, string $slug)
    {
        $slugField  = "slug_{$locale}";
        $formation  = Formation::with(['category', 'sessions.trainer'])
            ->published()
            ->where($slugField, $slug)
            ->firstOrFail();

        $related = Formation::published()
            ->where('category_id', $formation->category_id)
            ->where('id', '!=', $formation->id)
            ->limit(3)->get();

        return view('public.formations.show', compact('formation', 'related'));
    }
}
