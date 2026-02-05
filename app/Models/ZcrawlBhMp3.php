<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZcrawlBhMp3 extends Model
{
    use HasFactory;
    
    protected $table = 'zcrawl_bh_mp3';
    
    protected $fillable = [
        'name',
        'artist',
        'writer',
        'link',
        'link_mp3',
        'idmp3',
        'status',
    ];
    
    protected $casts = [
        'status' => 'integer',
    ];
    
    // Extract ID MP3 từ URL
    public static function extractIdMp3($url)
    {
        if (preg_match('/\/([A-Z0-9]+)\.html/i', $url, $matches)) {
            return $matches[1];
        }
        return null;
    }
    
    // Scope: Lọc theo status
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
    
    // Scope: Chưa có link MP3
    public function scopeNoMp3Link($query)
    {
        return $query->whereNull('link_mp3')->orWhere('link_mp3', '');
    }
    
    // Scope: Đã có link MP3
    public function scopeHasMp3Link($query)
    {
        return $query->whereNotNull('link_mp3')->where('link_mp3', '!=', '');
    }
}