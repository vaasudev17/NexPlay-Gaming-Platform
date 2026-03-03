<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JoinRequest extends Model
{
    protected $table = 'join_requests';

    protected $fillable = [
        'user_id',
        'status'
    ];

    // 🔑 THIS IS WHAT YOU WERE MISSING
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
