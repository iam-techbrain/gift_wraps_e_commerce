<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->has('active')) {
            $query->where('is_active', $request->boolean('active'));
        } else {
            $query->where('is_active', true);
        }

        $categories = $query->withCount('products')->get();

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'data' => $categories,
            ]);
        }

        return Inertia::render('Categories/Index', compact('categories'));
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $category = Category::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Category created successfully',
                'data' => $category,
            ], 201);
        }

        return redirect()->back()->with('success', 'Category created successfully');
    }

    /**
     * Display the specified category.
     */
    public function show(Request $request, $idOrSlug)
    {
        $query = Category::query();
        if (is_numeric($idOrSlug)) {
            $query->where('id', $idOrSlug)->orWhere('slug', $idOrSlug);
        } else {
            $query->where('slug', $idOrSlug);
        }

        $category = $query->firstOrFail();

        $products = $category->products()
            ->where('is_active', true)
            ->paginate(12);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $category,
                'products' => $products,
            ]);
        }

        return view('categories.show', compact('category', 'products'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if (isset($validated['name']) && empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $category->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully',
                'data' => $category,
            ]);
        }

        return redirect()->back()->with('success', 'Category updated successfully');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Request $request, Category $category)
    {
        $productCount = $category->products()->count();
        if ($productCount > 0) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot delete category! It contains {$productCount} product(s). Please move or delete the products first.",
                ], 422);
            }

            return redirect()->back()->with('error', "Cannot delete category! It contains {$productCount} product(s). Please move or delete the products first.");
        }

        if (!empty($category->image) && file_exists(public_path($category->image))) {
            @unlink(public_path($category->image));
        }

        $category->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully',
            ]);
        }

        return redirect()->back()->with('success', 'Category deleted successfully');
    }
}
