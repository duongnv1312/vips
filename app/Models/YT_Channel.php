<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YT_Channel extends Model
{
    use HasFactory;
    
    protected $table = 'yt_channels';
    
    protected $fillable = [
        'channel_id',
        'channel_name',
        'status',
        'type_status',
        'time_run',
        'user'
    ];
    
    protected $attributes = [
        'status' => "chưa chạy", 
        'time_run' => null,
        'user' => null,
    ];
    
    protected $casts = [
        'time_run' => 'datetime',
    ];
    
    public function playlists()
    {
        return $this->hasMany(YT_Playlist::class, 'channel_id', 'id');
    }
    public function userInfo()
    {
        return $this->belongsTo(User::class, 'user'); // 'user' là cột user_id trong bảng yt_channels
    }
}
