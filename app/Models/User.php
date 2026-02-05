<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $fillable = [
        'name', 'email', 'password', 'fullname', 'avatar', 'content', 'is_admin',
    ];
    public function posts()
    {
        return $this->hasMany(Post::class); // Một người dùng có nhiều bài viết
    }
    
}
