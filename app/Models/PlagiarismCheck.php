<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlagiarismCheck extends Model
{
    protected $fillable = [
        'user_id',
        'original_text',
        'plagiarism_score',
        'result'
    ];
}