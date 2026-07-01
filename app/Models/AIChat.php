<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIChat extends Model
{
    protected $table = 'chats';

    protected $fillable = [
        'user_id',
        'question',
        'answer'
    ];
}