<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;  

class StudentController extends Controller
{
       public function index()
{
    $students = Student::with('courses')->paginate(10);
    return view('students.index', compact('students'));
}

public function create()
{
    $courses = Course::all();
    return view('students.create', compact('courses'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'er_number' => 'required',
        'student_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        'address' => 'required',
        'phone_number' => 'required',
        'email_address' => 'required|email',
    ]);

    $student = Student::create($request->all());

    if ($request->hasFile('student_image')) {
        $imagePath = $request->file('student_image')->store('student_images', 'public');
        $student->student_image = $imagePath;
        $student->save();
    }

    return redirect()->route('students.index')->with('success', 'Student created successfully.');
}

     public function edit(Student $student)
    {
        $courses = Course::all();
        return view('students.edit', compact('student', 'courses'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'er_number' => 'required',
            'student_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'address' => 'required',
            'phone_number' => 'required',
            'email_address' => 'required|email',
        ]);

        $student->update($request->all());

        if ($request->hasFile('student_image')) {
            if ($student->student_image) {
                Storage::disk('public')->delete($student->student_image);
            }
            $imagePath = $request->file('student_image')->store('student_images', 'public');
            $student->student_image = $imagePath;
            $student->save();
        }

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    
}
