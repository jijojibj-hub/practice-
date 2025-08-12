<?php

namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;


use Illuminate\Support\Facades\Auth; 
class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|in:Beginner,Intermediate,Advanced',
            'price' => 'required|numeric|min:0',
        ]);

        Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'level' => $request->level,
            'price' => $request->price,
            'created_by' => Auth::id(),
       ]);
        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         $course = Course::findOrFail($id); // ✅ record le aayega ya 404 dega
    return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $course = Course::findOrFail($id);

    // Return the edit view with course data
        return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|in:Beginner,Intermediate,Advanced',
            'price' => 'required|numeric|min:0',
        ]);

        $course->update($request->all());

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }
}
