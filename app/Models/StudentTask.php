<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTask extends Model
{
    protected $table = 'student_tasks';

    protected $fillable = [
        'student_id',
        'jenis',
        'nama_mk',
        'title',
        'deadline',
        'is_submitted',
    ];

    protected $casts = [
        'is_submitted' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
