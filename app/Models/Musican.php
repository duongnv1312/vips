<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Musican extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    protected $table = 'musicans';

    public function musican_song() {
        return $this->belongsToMany(MusicanSong::class,'musicans_and_songs','musican_id','song_id')->orderBy('created_at', 'desc');      
    }

    public function musican_song_loadmore() {
        return $this->belongsToMany(MusicanSong::class,'musicans_and_songs','musican_id','song_id')->orderBy('created_at', 'desc')->take(5);      
    }
}