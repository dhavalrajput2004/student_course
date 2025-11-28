<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name'=> $this->name,
            'er_number' => $this->er_number,
            'student_image'=> $this->student_image,
            'address'=> $this->address,
            'phone_number'=> $this->phone_number,
            'email_address'=> $this->email_address,
            'courses'=> $this->whenLoaded('courses', function () {
                return $this->courses->map(function ($course) {
                    return [
                        'id' => $course->id,
                        'name'=> $course->name,
                    ];
                 });
                }),
            'created_at'=> $this->created_at,
            'updated_at'=> $this->updated_at,
        ];
    }
}
