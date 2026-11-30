<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KrsKhs extends Model
{
    use HasFactory;

    protected $table = 'krs_khs';

    protected $fillable = [
        'type',
        'student_id',
        'nim',
        'nama',
        'prodi',
        'semester',
        'sks',
        'ipk',
        'status',
    ];

    protected $casts = [
        'sks' => 'integer',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
