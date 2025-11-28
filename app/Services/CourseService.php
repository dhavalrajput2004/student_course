<?php

namespace App\Services;

use App\Models\Course;
use Illuminate\Support\Facades\Storage;
use App\Services\Collection;

class CourseService
{
    public function index($search = null)
    {
        return Course::when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%$search%");
        })->get();
    }

    public function store(array $data):Course
    {
        if (isset($data['course_image'])) {
            $data['course_image'] = $data['course_image']->store('course_images', 'public');
        }
        $course = Course::create($data);
        return $course;
    }

    public function show(Course $course): Course
    {
        return $course;
    }

    public function update(Course $course, array $data): Course
    {
        if (isset($data['course_image'])) {
            if ($course->course_image) {
                Storage::disk('public')->delete($course->course_image);
            }
            $data['course_image'] = $data['course_image']->store('course_images', 'public');
        }

        $course->update($data);
        return $course;
    }

    public function delete(Course $course)
    {
        if ($course->students()->count() > 0) {
            return response()->json(['message' => 'Cannot delete course with enrolled students.'], 400);
        }

        if ($course->course_image) {
            Storage::disk('public')->delete($course->course_image);
        }

        $course->delete();
        return response()->json(['message' => 'Course deleted.'], 204);
    }
}
