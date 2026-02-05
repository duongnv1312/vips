<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YT_Video extends Model
{
    use HasFactory;
    
    protected $table = 'yt_videos';
    
    protected $fillable = [
        'video_id',
        'playlist_id',
        'title',
        'description',
        'published_at',
        'channel_id',
        'tags',
        'user',
        'status',
        'type_status',
    ];
    
    // Nếu sau này bạn muốn truy xuất playlist của video
    public function playlist()
    {
        return $this->belongsTo(YT_Playlist::class, 'playlist_id', 'playlist_id');
    }
    
    // Nếu sau này bạn muốn truy xuất channel của video
    public function channel()
    {
        return $this->belongsTo(YT_Channel::class, 'channel_id', 'channel_id');
    }
    
    // Nếu sau này bạn muốn truy xuất thông tin user qua username
    public function userDetail()
    {
        return $this->belongsTo(User::class, 'user', 'username');
    }
    
    // Optional: Nếu bạn muốn parse tags về dạng array
    public function getTagsArrayAttribute()
    {
        return $this->tags ? explode(',', $this->tags) : [];
    }
}