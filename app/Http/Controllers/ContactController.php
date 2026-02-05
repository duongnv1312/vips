<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Models\Setting; 
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
   
    
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Liên hệ đã bị xóa!');
    }
    public function create()
    {
        $settings = Setting::first(); 
        return view('pages.contact', compact('settings'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255', 'not_regex:/https?:\/\//i'],
            'email'   => 'required|email',
            'phone' => [
                'nullable',
                'regex:/^(\(?\+?(\d{2,4})\)?[\s\.]?)?(\d{2,4})[\s\.]?\d{3}[\s\.]?\d{3,4}$/'
            ],
            'content' => ['required', 'string', 'not_regex:/https?:\/\//i'],
        ], [
            'name.required'    => 'Vui lòng nhập tên.',
            'email.required'   => 'Vui lòng nhập email.',
            'email.email'      => 'Email không hợp lệ.',
            'phone.regex'      => 'Số điện thoại không hợp lệ.',
            'content.required' => 'Vui lòng nhập nội dung.',
        ]);
        
        Contact::create([
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'phone'   => $validated['phone'] ?? null,
            'type'    => 1, // lien he
            'content' => $validated['content'],
        ]);
        
        $data = $request->only('name', 'email', 'phone', 'content');
        
        $settings = Setting::first(); // hoặc cách bạn lấy setting
        
        // Tách danh sách email
        $emails = array_map('trim', explode(',', $settings->email_contact));
        $to = array_shift($emails);
        
        Mail::send('partials.email', $data, function ($message) use ($data, $to, $emails) {
            $message->to($to)
            ->subject('LIÊN HỆ');
            
            if (!empty($emails)) {
                $message->cc($emails);
            }
        });
        
        return redirect()->back()->with('success', 'Cảm ơn bạn đã liên hệ. Chúng tôi sẽ phản hồi sớm nhất!');
    }
    public function subscription(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255', 'not_regex:/https?:\/\//i'],
            'title'    => 'required|string|max:255',
            'phone' => [
                'nullable',
                'regex:/^(\(?\+?(\d{2,4})\)?[\s\.]?)?(\d{2,4})[\s\.]?\d{3}[\s\.]?\d{3,4}$/'
            ],
            'email'   => 'required|email',
            'title'   => 'required|string|max:255',
            'content' => ['required', 'string', 'not_regex:/https?:\/\//i'],
        ], [
            'name.required'    => 'Vui lòng nhập tên.',
            'email.required'   => 'Vui lòng nhập email.',
            'phone.regex'      => 'Số điện thoại không hợp lệ.',
            'content.required' => 'Vui lòng nhập nội dung.',
        ]);
        
        Contact::create([
            'name'    => $validated['name'],
            'title'    => $validated['title'],
            'email'   => $validated['email'],
            'phone'   => $validated['phone'] ?? null,
            'type'    => 2, // dang ky
            'content' => $validated['content'],
        ]);
        
        $data = $request->only('name', 'email', 'phone', 'content');
        
        $settings = Setting::first(); // hoặc cách bạn lấy setting
        
        // Tách danh sách email
        $emails = array_map('trim', explode(',', $settings->email_sub));
        $to = array_shift($emails);
        
        Mail::send('partials.email', $data, function ($message) use ($data, $to, $emails) {
            $message->to($to)
            ->subject('ĐĂNG KÝ TƯ VẤN');
            
            if (!empty($emails)) {
                $message->cc($emails);
            }
        });
        
        return redirect()->to(url()->previous() . '#box_email')->with('success', 'Cảm ơn bạn đã đăng ký. Chúng tôi sẽ phản hồi sớm nhất!');
    }
}
