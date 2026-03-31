<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $students = Student::with('courses')->paginate(10);
        return view('enrollments.index', compact('students'));
    }

    public function create()
    {
        $students = Student::all();
        $courses  = Course::all();
        return view('enrollments.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id'  => 'required|exists:courses,id',
        ]);

        $student = Student::findOrFail($request->student_id);
        $course  = Course::findOrFail($request->course_id);

        // 1. Không cho đăng ký trùng
        if ($student->courses->contains($course->id)) {
            return back()->with('error', 'Sinh viên đã đăng ký môn này rồi!');
        }

        // 2. Giới hạn 18 tín chỉ
        $newTotal = $student->total_credits + $course->credits;
        if ($newTotal > 18) {
            return back()->with('error', "Vượt quá 18 tín chỉ! (Hiện tại: {$student->total_credits} + {$course->credits})");
        }

        $student->courses()->attach($course->id);

        return redirect()->route('enrollments.index')
                         ->with('success', 'Đăng ký môn học thành công!');
    }

    public function destroy(Student $student, Course $course)
    {
        $student->courses()->detach($course->id);
        return back()->with('success', 'Hủy đăng ký thành công!');
    }
}