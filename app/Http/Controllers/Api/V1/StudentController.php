<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Student;
use App\Http\Resources\Student\StudentCollection;
use App\Http\Resources\Student\StudentResource;
use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\StudentService;
use Illuminate\Support\Facades\Http;

class StudentController extends Controller
{
    protected $studentService;
    public function __construct(StudentService $studentService)
    {
        $this->studentService = $studentService;
    }

    public function index(Request $request): StudentCollection
    {
        $students = $this->studentService->index($request);
        return new StudentCollection($students->load('courses'));
    }

    public function store(StoreStudentRequest $request): StudentResource
    {
        $validated = $request->validated();
        $student = $this->studentService->store($validated);
        return new StudentResource($student->load('courses'));
    }

    public function show(Student $student): StudentResource
    {
        $student = $this->studentService->show($student);
        return new StudentResource($student->load('courses'));
    }

    public function update(Student $student, UpdateStudentRequest $request): StudentResource
    {  
        $validated = $request->validated();
        $student = $this->studentService->update($student, $validated);
        return new StudentResource($student->load('courses'));
    }

    public function destroy(Student $student)
    {  
        $this->studentService->delete($student);
        return response()->json(['message'=>'Student deleted'],204);
    }
}