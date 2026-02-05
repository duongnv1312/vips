<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MusicCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'active'];
    
    public function authors()
    {
        return $this->belongsToMany(\App\Models\Author::class, 'author_music_category');
    }
}