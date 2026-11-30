<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LecturerAssignment extends Model
{
    use HasFactory;

    protected $table = 'lecturer_assignments';

    protected $fillable = [
        'nidn',
        'dosen',
        'matkul',
        'kelas',
        'sks',
        'semester',
        'lecturer_id',
    ];

    protected $casts = [
        'sks' => 'integer',
    ];

    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }
}
