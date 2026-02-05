<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'title',
        'link',
        'content',
        'image',
        'type',
        'position',
        'orderby',
        'active',
    ];
}