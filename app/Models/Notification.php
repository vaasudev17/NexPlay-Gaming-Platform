<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'game_name',
        'score',
        'rank',
        'type',
        'message'
    ];
}
