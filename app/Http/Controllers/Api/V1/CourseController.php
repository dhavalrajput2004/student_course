<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Course;
use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use Illuminate\Http\Request;
use App\Http\Resources\Course\CourseCollection;
use App\Http\Resources\Course\CourseResource;
use App\Services\CourseService;

class CourseController extends Controller
{
    protected $courseService;
    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }
    
    public function index(Request $request): CourseCollection
    {
        $search = $request->input('search');
        $courses = $this->courseService->index($search);
        return new CourseCollection($courses);
    }

    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();
        $course = $this->courseService->store($validated);
        return new CourseResource($course);
    }

    public function show(Course $course): CourseResource
    {
        $course = $this->courseService->show($course);
        return new CourseResource($course);
    }

    public function update(UpdateCourseRequest $request, Course $course): CourseResource
    {
        $validated = $request->validated();
        $course = $this->courseService->update($course, $validated);
        return new CourseResource($course);
    }

    public function destroy(Course $course)
    {
        return $this->courseService->delete($course);
    }
}
