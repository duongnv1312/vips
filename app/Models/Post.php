<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model {
    use HasFactory;
    
    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'excerpt',
        'content',
        'image',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'status',
        'userid'
    ];
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
        
    }
    public function user()
    {
        return $this->belongsTo(User::class); // Một bài viết chỉ có một người dùng
    }
    // Truy vấn bài viết liên quan (không phải quan hệ Eloquent)
    public function getRelatedPosts()
    {
        return Post::where('category_id', $this->category_id)
        ->where('id', '!=', $this->id) // Loại trừ bài viết hiện tại
        ->latest()
        ->limit(5)
        ->get(); // Phải dùng get() để lấy kết quả
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function seoScore()
    {
        return $this->hasOne(\App\Models\SeoScore::class);
    }
}