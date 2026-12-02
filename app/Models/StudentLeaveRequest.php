<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentLeaveRequest extends Model
{
    protected $table = 'student_leave_requests';

    protected $fillable = [
        'student_id',
        'enrollment_id',
        'course_name',
        'tanggal',
        'jenis',
        'keterangan',
        'bukti_path',
        'status',
        'reviewed_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
