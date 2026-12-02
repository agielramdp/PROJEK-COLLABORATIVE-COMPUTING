<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAttendance extends Model
{
    protected $table = 'student_attendances';

    protected $fillable = [
        'student_id',
        'course_class_id',
        'semester_label',
        'nama_mk',
        'meeting_number',
        'date',
        'status',
        'note',
    ];

    protected $casts = [
        'date' => 'date',
        'meeting_number' => 'integer',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
