<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentInvoice extends Model
{
    protected $table = 'student_invoices';

    protected $fillable = [
        'student_id',
        'invoice_no',
        'title',
        'semester',
        'due_date',
        'original_amount',
        'discount_amount',
        'penalty_amount',
        'paid_amount',
        'total_amount',
        'status',
        'krs_locked',
    ];

    protected $casts = [
        'due_date' => 'date',
        'original_amount' => 'integer',
        'discount_amount' => 'integer',
        'penalty_amount' => 'integer',
        'paid_amount' => 'integer',
        'total_amount' => 'integer',
        'krs_locked' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
