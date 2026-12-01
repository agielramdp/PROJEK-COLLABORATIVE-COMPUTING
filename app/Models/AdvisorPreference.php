<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvisorPreference extends Model
{
    use HasFactory;

    protected $table = 'advisor_preferences';

    protected $fillable = [
        'lecturer_id',
        'student_quota',
        'advising_room',
        'online_consultation',
        'krs_submission_notif',
        'allow_student_message',
        'monthly_email_report',
        'avatar_path',
    ];

    protected $casts = [
        'student_quota'         => 'integer',
        'online_consultation'   => 'boolean',
        'krs_submission_notif'  => 'boolean',
        'allow_student_message' => 'boolean',
        'monthly_email_report'  => 'boolean',
    ];

    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }
}
