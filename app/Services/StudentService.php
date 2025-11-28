<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;

class StudentService
{
    public function index($request): Collection
    {
        $search = $request->input('search');
        return Student::filter($search)->get();
    }

    public function store(array $data): Student
    {
        if (isset($data['student_image'])) {
            $data['student_image'] = $data['student_image']->store('student_images', 'public');
        }
        $student = Student::create($data);
        if(isset($data['courses'])){
           // dd($data['courses']);
            $student->courses()->attach($data['courses']);
        }
        return $student;
    }

    public function show(Student $student): Student
    {
        return $student;
        //->load('courses');
    }

    public function update(Student $student, array $data): Student
    {
        if (isset($data['student_image'])) {
            if ($student->student_image) {
                Storage::disk('public')->delete($student->student_image);
            }
            $data['student_image'] = $data['student_image']->store('student_images', 'public');
        }

        $student->update($data);

        if (isset($data['courses'])) {
            $student->courses()->sync($data['courses']);
        }else{
          $student->courses()->detach();
        }

        return $student;
    }

    public function delete(Student $student): void
    {
        if ($student->student_image) {
            Storage::disk('public')->delete($student->student_image);
        }
        $student->courses()->detach();
        $student->delete();
    }
}