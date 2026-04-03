<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\FormationStatus;
use App\Enums\FormationLevel;
use App\Models\Category;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FormationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage-formations');
    }

    public function index(Request $request)
    {
        $query = Formation::with('category');

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title_fr', 'like', "%{$request->search}%")
                  ->orWhere('title_en', 'like', "%{$request->search}%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $formations = $query->latest()->paginate(15);
        $categories = Category::active()->get();
        $statuses   = FormationStatus::cases();

        return view('admin.formations.index', compact('formations', 'categories', 'statuses'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $statuses   = FormationStatus::cases();
        $levels     = FormationLevel::cases();
        return view('admin.formations.create', compact('categories', 'statuses', 'levels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'          => 'required|exists:categories,id',
            'title_fr'             => 'required|string|max:255',
            'title_en'             => 'required|string|max:255',
            'short_description_fr' => 'nullable|string',
            'short_description_en' => 'nullable|string',
            'description_fr'       => 'nullable|string',
            'description_en'       => 'nullable|string',
            'price'                => 'required|numeric|min:0',
            'duration'             => 'required|integer|min:1',
            'level'                => 'required|in:beginner,intermediate,advanced',
            'status'               => 'required|in:draft,published,archived',
            'image'                => 'nullable|image|max:2048',
            'seo_title_fr'         => 'nullable|string|max:255',
            'seo_title_en'         => 'nullable|string|max:255',
            'meta_description_fr'  => 'nullable|string|max:500',
            'meta_description_en'  => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('formations', 'public');
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        Formation::create($data);

        return redirect()->route('admin.formations.index')
            ->with('success', __('Formation créée avec succès.'));
    }

    public function edit(Formation $formation)
    {
        $categories = Category::where('is_active', true)->get();
        $statuses   = FormationStatus::cases();
        $levels     = FormationLevel::cases();
        return view('admin.formations.edit', compact('formation', 'categories', 'statuses', 'levels'));
    }

    public function update(Request $request, Formation $formation)
    {
        $data = $request->validate([
            'category_id'          => 'required|exists:categories,id',
            'title_fr'             => 'required|string|max:255',
            'title_en'             => 'required|string|max:255',
            'short_description_fr' => 'nullable|string',
            'short_description_en' => 'nullable|string',
            'description_fr'       => 'nullable|string',
            'description_en'       => 'nullable|string',
            'price'                => 'required|numeric|min:0',
            'duration'             => 'required|integer|min:1',
            'level'                => 'required|in:beginner,intermediate,advanced',
            'status'               => 'required|in:draft,published,archived',
            'image'                => 'nullable|image|max:2048',
            'seo_title_fr'         => 'nullable|string|max:255',
            'seo_title_en'         => 'nullable|string|max:255',
            'meta_description_fr'  => 'nullable|string|max:500',
            'meta_description_en'  => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('image')) {
            if ($formation->image) Storage::disk('public')->delete($formation->image);
            $data['image'] = $request->file('image')->store('formations', 'public');
        }

        if ($data['status'] === 'published' && !$formation->published_at) {
            $data['published_at'] = now();
        }

        $formation->update($data);

        return redirect()->route('admin.formations.index')
            ->with('success', __('Formation mise à jour.'));
    }

    public function destroy(Formation $formation)
    {
        $formation->delete();
        return response()->json(['success' => true]);
    }

    public function toggleStatus(Request $request, Formation $formation)
    {
        $formation->update(['status' => $request->status]);
        return response()->json(['success' => true, 'status' => $formation->fresh()->status]);
    }
}
