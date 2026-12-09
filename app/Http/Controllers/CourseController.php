<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     */
    public function index()
    {
        $courses = Course::latest()->get();

        return view('admin.course', compact('courses'));
    }

    /**
     * Store a newly created course in MongoDB.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:Active,Draft',
        ]);

        Course::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? '',
            'status' => $validated['status'],
        ]);

        return redirect()->route('course')->with('success', 'Course created successfully.');
    }

    /**
     * Update the specified course in MongoDB.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:Active,Draft',
        ]);

        $course = Course::findOrFail($id);
        $course->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? '',
            'status' => $validated['status'],
        ]);

        return redirect()->route('course')->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified course from MongoDB.
     */
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return redirect()->route('course')->with('success', 'Course deleted successfully.');
    }
}
