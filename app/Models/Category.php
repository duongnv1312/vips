<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name', 'slug', 'content', 'image', 'meta_title', 'meta_keyword', 'meta_description', 'active', 'language'
    ];
    public function posts()
    {
        return $this->hasMany(Post::class, 'category_id');
    }
}