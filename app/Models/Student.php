<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Builder;

class Student extends Model
{
    use HasFactory,HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'er_number',
        'student_image',
        'address'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class,'student_course', 'student_id', 'course_id')->withTimestamps();
    }

    public function scopeFilter(Builder $query, string $search = null): void
    {
        $query->when($search, function (Builder $query, string $search) {
            $query->where(function (Builder $query) use ($search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('er_number', 'like', "%$search%")
                    ->orWhere('email_address', 'like', "%$search%");
            })->orWhereHas('courses', function (Builder $query) use ($search) {
                $query->where('name', 'like', "%$search%");
            });
        });
    }
 /*class Student extends Model
{
    public function scopeFilterByCourse(Builder $query, $courseName)
    {
        if (!empty($courseName)) {
            return $query->whereHas('courses', function ($query) use ($courseName) {
                $query->where('course_name', $courseName);
            });
        }
        return $query;
    }
}*/

    /*public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }*/
}
