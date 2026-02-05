<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LicenseRequest extends Model
{
    protected $fillable = [
        'applicant_type', 'full_name', 'dob', 'id_number',
        'permanent_address', 'contact_address', 'phone', 'email',
        'org_name', 'tax_code', 'org_address', 'org_representative',
        'org_position', 'org_phone', 'org_email',
        'usage', 'territory', 'platform', 'usage_duration',
        'copy_count', 'usage_description'
    ];
    
    protected $casts = [
        'usage' => 'array',
    ];
    
    // Optional: Quan hệ ảo nếu vẫn muốn truy xuất danh sách works
    public function works()
    {
        return DB::table('license_request_works')
        ->where('license_request_id', $this->id)
        ->get();
    }
}
