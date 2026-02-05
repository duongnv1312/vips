<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LicenseRequest;
use Illuminate\Support\Facades\DB;
use App\Models\Faq;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

class LicenseRequestController extends Controller
{
    public function create()
    {
        $language = app()->getLocale();
        $faqs = Faq::where('active', true)
        ->where('language', $language) // hoặc $request->language nếu từ request
        ->orderBy('orderby')
        ->get();
        $settings = \App\Models\Setting::first();
        return view('pages.license',compact('settings','faqs'));
    }
    
    public function store(Request $request)
    {
        // Kiểm tra và validate dữ liệu
        $request->validate([
            'applicant_type' => 'required|in:individual,organization',
            'email' => 'required|email',
            'phone' => 'required',
            'usage' => 'nullable|array',
            
            // Các trường yêu cầu khi applicant_type là 'individual'
            'full_name' => 'required_if:applicant_type,individual',
            'id_number' => 'required_if:applicant_type,individual',
            'phone' => 'required_if:applicant_type,individual',
            'email' => 'required_if:applicant_type,individual',
            
            // Các trường yêu cầu khi applicant_type là 'organization'
            'org_name' => 'required_if:applicant_type,organization',
            'tax_code' => 'required_if:applicant_type,organization',
            'org_address' => 'required_if:applicant_type,organization',
            'org_phone' => 'required_if:applicant_type,organization',
            'org_email' => 'required_if:applicant_type,organization',
        ]);
        
        // Bắt đầu giao dịch để lưu dữ liệu
        DB::beginTransaction();
        
        try {
            // Tạo bản ghi trong license_requests
            $license = LicenseRequest::create([
                'applicant_type' => $request->input('applicant_type'),
                
                // Cá nhân
                'full_name' => $request->input('full_name'),
                'dob' => $request->input('dob'),
                'id_number' => $request->input('id_number'),
                'permanent_address' => $request->input('permanent_address'),
                'contact_address' => $request->input('contact_address'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                
                // Tổ chức
                'org_name' => $request->input('org_name'),
                'tax_code' => $request->input('tax_code'),
                'org_address' => $request->input('org_address'),
                'org_representative' => $request->input('org_representative'),
                'org_position' => $request->input('org_position'),
                'org_phone' => $request->input('org_phone'),
                'org_email' => $request->input('org_email'),
                
                // Các trường bổ sung
                'usage' => $request->input('usage'),
                'territory' => $request->input('territory'),
                'platform' => $request->input('platform'),
                'usage_duration' => $request->input('usage_duration'),
                'copy_count' => $request->input('copy_count'),
                'usage_description' => $request->input('usage_description'),
            ]);
            
            // Lưu danh sách tác phẩm nếu có
            if ($request->has('works')) {
                foreach ($request->input('works') as $work) {
                    if (!empty($work['title'])) {
                        DB::table('license_request_works')->insert([
                            'license_request_id' => $license->id,
                            'title' => $work['title'],
                            'author' => $work['author'] ?? null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
            
            // Cam kết thay đổi trong cơ sở dữ liệu
            DB::commit();
            
            $works = DB::table('license_request_works')->where('license_request_id', $license->id)->get();
            $settings = Setting::first(); 
            $emails = array_filter(array_map('trim', explode(',', $settings->email_online)));
            $to = array_shift($emails);
            
            $data = [
                'license' => $license,
                'works' => $works,
            ];
            
            Mail::send('partials.email_license_request', $data, function ($message) use ($to, $emails) {
                $message->to($to)
                ->subject('YÊU CẦU CẤP PHÉP ONLINE');
                
                if (!empty($emails)) {
                    $message->cc($emails);
                }
            });
            // Quay lại và thông báo thành công
            return redirect()->back()->with('success', 'Đã gửi yêu cầu cấp phép thành công!');
        } catch (\Exception $e) {
            // Rollback nếu có lỗi
            DB::rollBack();
            // Log lỗi và trả thông báo
            \Log::error('Lỗi khi lưu dữ liệu yêu cầu cấp phép: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Đã xảy ra lỗi: ' . $e->getMessage());
        }
    }
    
}