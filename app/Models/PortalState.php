<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalState extends Model
{
    protected $table = 'portal_states';

    protected $fillable = [
        'portal_key',
        'user_id',
        'state_json',
    ];

    protected $casts = [
        'state_json' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
