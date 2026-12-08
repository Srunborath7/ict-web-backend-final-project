<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index()
    {
        $categories = Category::latest()->get();

        return view('admin.category', compact('categories'));
    }

    /**
     * Store a newly created category in MongoDB.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:Active,Draft',
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? '',
            'status' => $validated['status'],
        ]);

        return redirect()->route('category')->with('success', 'Category created successfully.');
    }

    /**
     * Update the specified category in MongoDB.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:Active,Draft',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? '',
            'status' => $validated['status'],
        ]);

        return redirect()->route('category')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category from MongoDB.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('category')->with('success', 'Category deleted successfully.');
    }
}
