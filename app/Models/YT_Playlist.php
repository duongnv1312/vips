<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YT_Playlist extends Model
{
    use HasFactory;
    
    // Tên bảng
    protected $table = 'yt_playlists';
    
    // Trường cho phép ghi
    protected $fillable = [
        'playlist_id',
        'channel_id',
        'title',
        'description',
    ];
    protected $casts = [
        'time_run' => 'datetime',
    ];
    
    // Quan hệ N-1 với channel
    public function channel()
    {
        return $this->belongsTo(YT_Channel::class, 'channel_id', 'id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user', 'id'); // 'user' là trường lưu user_id
    }
    
}
