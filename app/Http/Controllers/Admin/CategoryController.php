<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage-categories');
    }

    public function index(Request $request)
    {
        $query = Category::withCount('formations');
        if ($request->search) {
            $query->where('name_fr', 'like', "%{$request->search}%")
                  ->orWhere('name_en', 'like', "%{$request->search}%");
        }
        $categories = $query->latest()->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_fr' => 'required|string|max:255|unique:categories',
            'name_en' => 'required|string|max:255',
        ]);
        Category::create($request->only('name_fr', 'name_en'));
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name_fr' => 'required|string|max:255|unique:categories,name_fr,' . $category->id,
            'name_en' => 'required|string|max:255',
        ]);
        $category->update($request->only('name_fr', 'name_en'));
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(['success' => true]);
    }

    public function toggleStatus(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);
        return response()->json(['success' => true, 'is_active' => $category->fresh()->is_active]);
    }
}
