<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MusicanSong extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    protected $table = 'musicans_songs';

    public function musican()
    {
        return $this->belongsToMany(Musican::class,'musicans_and_songs','song_id','musican_id')->orderBy('created_at', 'desc');  
    }


}