<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'slug',
        'content',
        'template',
        'language',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'image',
        'status'
    ];
    public function sections()
    {
        return $this->hasMany(PageSection::class, 'page', 'slug');
    }
}