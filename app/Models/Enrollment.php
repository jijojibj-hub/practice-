<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'status',
        'enrolled_at',
    ];

    /**
     * Relation: Enrollment belongs to a student (user)
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation: Enrollment belongs to a course
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
