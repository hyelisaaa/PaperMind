<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIDetection extends Model
{
    protected $table = 'ai_detections';

    protected $fillable = [
        'user_id',
        'text',
        'ai_score',
        'human_score',
        'result'
    ];
}