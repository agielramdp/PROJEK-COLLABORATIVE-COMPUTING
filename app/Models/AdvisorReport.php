<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvisorReport extends Model
{
    use HasFactory;

    protected $table = 'advisor_reports';

    protected $fillable = [
        'lecturer_id',
        'academic_year_id',
        'title',
        'academic_year_label',
        'angkatan',
        'evaluated_count',
        'notes',
        'status',
        'submitted_at',
    ];

    protected $casts = [
        'evaluated_count' => 'integer',
        'submitted_at'    => 'datetime',
    ];

    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }
}
