<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentEnrollment extends Model
{
    protected $table = 'student_enrollments';

    protected $fillable = [
        'student_id',
        'course_class_id',
        'academic_year_id',
        'semester_label',
        'kode_mk',
        'nama_mk',
        'sks',
        'kelas',
        'dosen_name',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruangan',
        'schedule_type',
        'krs_status',
        'nilai_angka',
        'nilai_huruf',
        'keaktifan_score',
        'tugas_score',
        'uts_score',
        'uas_score',
    ];

    protected $casts = [
        'sks' => 'integer',
        'nilai_angka' => 'float',
        'keaktifan_score' => 'float',
        'tugas_score' => 'float',
        'uts_score' => 'float',
        'uas_score' => 'float',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
