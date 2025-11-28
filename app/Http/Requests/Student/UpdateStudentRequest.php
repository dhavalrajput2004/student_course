<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $studentId = $this->route('student');
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'er_number' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('students', 'er_number')->ignore($studentId),
            ],
            'student_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'address' => ['nullable', 'string'],
            'phone_number' => ['nullable', 'string', 'max:10', 'regex:/^[0-9]+$/'],
            'email_address' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email_address')->ignore($studentId),
            ],
            /*'course_id' => ['nullable', 'exists:courses,id'],
            'name' => 'sometimes|required|string|max:255',
            'er_number' => 'sometimes|required|string|unique:students,er_number|max:255'.$studentId,
            'student_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'address' => 'nullable|string',
            'phone_number' => 'nullable|string|max:10',
            'email_address' => 'sometimes|required|email|unique:students,er_number|max:255'.$studentId,
            'course_id' => 'nullable|exists:courses,id', */
        ];
    }
}
