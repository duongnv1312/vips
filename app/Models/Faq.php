<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['question', 'answer', 'active', 'orderby', 'language'];
    
    protected $casts = [
        'active' => 'boolean',
        'orderby' => 'integer',
    ];
}