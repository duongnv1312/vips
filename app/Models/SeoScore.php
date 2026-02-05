<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoScore extends Model
{
    protected $fillable = ['post_id', 'score'];
    
    public function post() {
        return $this->belongsTo(Post::class);
    }
}