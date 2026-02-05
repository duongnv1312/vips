<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $faqs = Faq::when($request->keyword, function ($q) use ($request) {
            $q->where('question', 'like', '%' . $request->keyword . '%');
        })
        ->when($request->language, function ($q) use ($request) {
            $q->where('language', $request->language);
        })
        ->orderBy('orderby')
        ->paginate(10);
        
        return view('admin.faqs.index', compact('faqs'));
    }
    
    public function create()
    {
        return view('admin.faqs.create');
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'orderby' => 'nullable|integer',
            'language' => 'nullable|string',
        ]);
        
        $data['active'] = $request->has('active');
        
        Faq::create($data);
        
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ đã được tạo.');
    }
    
    public function edit(Faq $faq)
    {
        return view('admin.faqs.edit', compact('faq'));
    }
    
    public function update(Request $request, Faq $faq)
    {
        $data = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'orderby' => 'nullable|integer',
            'language' => 'nullable|string',
        ]);
        
        $data['active'] = $request->has('active');
        
        $faq->update($data);
        
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ đã được cập nhật.');
    }
    
    public function destroy(Faq $faq)
    {
        $faq->delete();
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ đã được xoá.');
    }
}
