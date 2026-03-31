<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::paginate(10);
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'credits' => 'required|integer|min:1|max:10',
        ]);

        Course::create($request->all());

        return redirect()->route('courses.index')
                         ->with('success', 'Thêm môn học thành công!');
    }
}