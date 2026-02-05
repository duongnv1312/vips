<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name', 'logo', 'logo_footer', 'meta_title',
        'meta_keyword', 'meta_description', 'code_header', 'code_footer',
        'phone', 'email', 'address','facebook', 'zalo', 'youtube', 'google','address_en',
        'email_contact','email_sub','email_online',
    ];
}