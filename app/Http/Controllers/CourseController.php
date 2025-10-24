<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // show list
    public function index()
    {
        // example: order by description, only id > 2 (you can change)
        $all = Course::orderBy('course_desc')->where('id', '>', 0)->get();
        return view('courses.index', compact('all'));
    }

    // show create form
    public function create()
    {
        return view('courses.create');
    }

    // store new course
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_code' => ['required', 'string', 'max:100'],
            'course_desc' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'], // 2MB
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('courses', 'public'); // storage/app/public/courses
            $validated['photo'] = $path;
        }

        Course::create($validated);

        return redirect()->route('courses.index')->with('status', 'Course added');
    }

    // show single
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    // edit form
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    // update
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'course_code' => ['required', 'string', 'max:100'],
            'course_desc' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            // optionally delete old file here
            $path = $request->file('photo')->store('courses', 'public');
            $validated['photo'] = $path;
        }

        $course->update($validated);

        return redirect()->route('courses.index')->with('status', 'Course updated');
    }

    // delete
    public function destroy(Course $course)
    {
        // optionally delete file: Storage::disk('public')->delete($course->photo);
        $course->delete();
        return redirect()->route('courses.index')->with('status', 'Course deleted');
    }
}
