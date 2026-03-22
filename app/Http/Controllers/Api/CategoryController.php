<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * List all top-level categories with their children.
    */
    public function index()
    {
        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->get();

        return response()->json($categories);
    }

    /**
     * List all categories flat (useful for dropdowns).
     */
    public function flat()
    {
        $categories = Category::select('id', 'name', 'slug', 'parent_id')->get();

        return response()->json($categories);
    }

    /**
     * Create a new category.
     */
    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return response()->json([
            'message'  => 'Category created successfully.',
            'category' => $category->load('parent', 'children'),
        ], 201);
    }

    /**
     * Show a single category with its parent, children, and products.
     */
    public function show(Category $category)
    {
        return response()->json(
            $category->load(['parent', 'children', 'products'])
        );
    }

    /**
     * Update a category.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        // If a new image is provided and an old one exists, delete the old file
        if ($request->filled('image_path') && $category->image_path) {
            Storage::disk('public')->delete($category->image_path);
        }

        $category->update($request->validated());

        return response()->json([
            'message'  => 'Category updated successfully.',
            'category' => $category->fresh(['parent', 'children']),
        ]);
    }

    /**
     * Delete a category.
     */
    public function destroy(Category $category)
    {
        // Prevent deleting a category that still has products
        if ($category->products()->exists()) {
            return response()->json([
                'message' => 'Cannot delete a category that has products. Reassign or delete the products first.',
            ], 422);
        }

        // Orphan children instead of deleting them (nullOnDelete handles this via FK)
        if ($category->image_path) {
            Storage::disk('public')->delete($category->image_path);
        }

        $category->delete();

        return response()->json(['message' => 'Category deleted successfully.']);
    }
}
