<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Formation;
use Illuminate\Http\Request;

class FormationApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Formation::with('category')->published();

        if ($request->category_id) $query->where('category_id', $request->category_id);
        if ($request->level) $query->where('level', $request->level);
        if ($request->search) {
            $query->where(fn($q) => $q
                ->where('title_fr', 'like', "%{$request->search}%")
                ->orWhere('title_en', 'like', "%{$request->search}%"));
        }

        $formations = $query->paginate($request->per_page ?? 12);

        return response()->json([
            'data'       => $formations->items(),
            'total'      => $formations->total(),
            'per_page'   => $formations->perPage(),
            'last_page'  => $formations->lastPage(),
            'current_page' => $formations->currentPage(),
        ]);
    }

    public function show(Formation $formation)
    {
        if ($formation->status->value !== 'published') {
            return response()->json(['message' => 'Not found.'], 404);
        }
        return response()->json($formation->load(['category', 'sessions']));
    }

    public function categories()
    {
        return response()->json(Category::where('is_active', true)->get());
    }
}
