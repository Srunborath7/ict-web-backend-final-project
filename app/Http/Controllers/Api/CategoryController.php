<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateCategoryRequest;
use App\Models\Category;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    use ApiResponseTrait;

    /**
     * Display a listing of categories.
     */
    public function index(Request $request)
    {
        $query = Category::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('name', 'like', "%{$search}%");
        }

        $categories = $query->get();

        return $this->successResponse($categories, 'Categories retrieved successfully.');
    }

    /**
     * Store a newly created category in MongoDB.
     */
    public function store(CreateCategoryRequest $request)
    {
        $validated = $request->validated();

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? '',
            'status' => $validated['status'] ?? 'Active',
        ]);

        return $this->successResponse($category, 'Category created successfully.', 201);
    }

    /**
     * Display the specified category.
     */
    public function show(string $id)
    {
        $category = Category::find($id);

        if (! $category) {
            return $this->notFoundResponse('Category not found.');
        }

        return $this->successResponse($category, 'Category retrieved successfully.');
    }

    /**
     * Update the specified category in MongoDB.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::find($id);

        if (! $category) {
            return $this->notFoundResponse('Category not found.');
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:500',
            'status' => 'sometimes|required|in:Active,Draft',
        ]);

        $data = [];

        if (array_key_exists('name', $validated)) {
            $data['name'] = $validated['name'];
            $data['slug'] = Str::slug($validated['name']);
        }

        if (array_key_exists('description', $validated)) {
            $data['description'] = $validated['description'] ?? '';
        }

        if (array_key_exists('status', $validated)) {
            $data['status'] = $validated['status'];
        }

        $category->update($data);

        return $this->successResponse($category->fresh(), 'Category updated successfully.');
    }

    /**
     * Remove the specified category from MongoDB.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);

        if (! $category) {
            return $this->notFoundResponse('Category not found.');
        }

        $category->delete();

        return $this->successResponse(null, 'Category deleted successfully.');
    }
}
