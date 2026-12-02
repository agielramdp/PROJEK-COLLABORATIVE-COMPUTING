<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPreference extends Model
{
    protected $table = 'student_preferences';

    protected $fillable = [
        'student_id',
        'phone',
        'notif_email',
        'notif_pengumuman',
        'notif_jadwal',
        'tema',
        'ukuran_teks',
        'verifikasi_login',
        'saldo',
    ];

    protected $casts = [
        'notif_email' => 'boolean',
        'notif_pengumuman' => 'boolean',
        'notif_jadwal' => 'boolean',
        'verifikasi_login' => 'boolean',
        'saldo' => 'integer',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
