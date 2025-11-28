<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'course_image',
        'description',
        'code',
    ];

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class,'student_course', 'course_id', 'student_id')->withTimestamps();
    }
}
