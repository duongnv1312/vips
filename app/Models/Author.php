<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $table = 'authors';
    
    protected $fillable = [
        'wiki_id',
        'name',
        'birthday',
        'birthplace',
        'occupation',
        'genre',
        'avatar',
        'content',
        'youtube',
        'facebook',
        'slug',
        'view',
        'stt',
        'active',
    ];
    
    // Tạm thời sử dụng genre dạng text,
    // sau này bạn muốn tách bảng riêng thì chỉ cần đổi quan hệ
    public function musicCategories()
    {
        return $this->belongsToMany(
            \App\Models\MusicCategory::class,
            'author_music_category'
            );
    }
}