<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Humanize extends Model
{
    protected $fillable = [
        'user_id',
        'original_text',
        'humanized_text',
    ];
}