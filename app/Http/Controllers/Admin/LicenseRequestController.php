<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LicenseRequest;
use App\Models\LicenseUsage;
use App\Models\LicenseWork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LicenseRequestController extends Controller
{
    public function index()
    {
        $requests = LicenseRequest::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.license_requests.index', compact('requests'));
    }
    
    public function show($id)
    {
        $request = LicenseRequest::findOrFail($id);
        
        // Load works thủ công
        $works = DB::table('license_request_works')->where('license_request_id', $id)->get();
      
        return view('admin.license_requests.show', compact('request', 'works'));
    }
}