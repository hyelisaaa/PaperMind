<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paraphrase extends Model
{
    protected $fillable = [
        'user_id',
        'original_text',
        'paraphrased_text',
        'mode'
    ];
}
