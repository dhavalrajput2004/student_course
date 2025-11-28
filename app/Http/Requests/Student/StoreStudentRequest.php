<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'er_number' => ['required', 'string', 'max:255', Rule::unique('students', 'er_number')],
            'student_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'address' => ['nullable', 'string'],
            'phone_number' => ['nullable', 'string', 'max:10', 'regex:/^[0-9]+$/'],
            'email_address' => ['required', 'email', 'max:255', Rule::unique('students', 'email_address')],
            'courses' => ['nullable','array'],
            'courses.*' => ['integer','exists:courses,id'],
        ];
    }
}

