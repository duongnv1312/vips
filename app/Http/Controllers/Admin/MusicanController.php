<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Musican;
use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;

class MusicanController extends Controller
{
    public function index(Request $request)
    {
        $query = Music::query();
        
        // Tìm kiếm tên
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        
        // Lọc theo thể loại
        if ($request->genre) {
            $query->where('genre_id', $request->genre);
        }
        
        // Sắp xếp
        if ($request->sort) {
            switch ($request->sort) {
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'view_asc':
                    $query->orderBy('views', 'asc');
                    break;
                case 'view_desc':
                    $query->orderBy('views', 'desc');
                    break;
            }
        } else {
            $query->orderBy('id', 'desc');
        }
        
        $musics = $query->paginate(20);
        $genres = Genre::all();
        
        return view('admin.music.index', compact('musics', 'genres'));
    }
    
    
    public function create()
    {
        return view('admin.musicans.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'unique:musicans,name',
        ], [
            'name.unique' => 'Nhạc sĩ này đã có',
        ]);
        $musican = new Musican();
        $musican->name = $request->name;
        $musican->content = $request->content;
        $musican->birthday = $request->birthday;
        $musican->birthplace = $request->birthplace;
        $musican->occupation = $request->occupation;
        $musican->genre = $request->genre;
        // $musican->youtube = $request->youtube;
        // $musican->facebook = $request->facebook;
        $musican->slug = $request->slug;
        $musican->view = $request->view;
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = substr(md5(time()),0,10).".".$file->getClientOriginalExtension();
            $file->move('storage/musicans', $filename);
            $musican->avatar =  $filename;
        }
        $musican->save();
        
        return redirect()->route('musicans.index')->with('success', 'Thêm Nhạc sĩ thành công!');
    }
    
    public function edit($id)
    {
        $musican = Musican::findOrFail($id);
        return view('admin.musicans.create', compact('musican'));
    }
    
    public function update(Request $request, $id)
    {
        $musican = Musican::findOrFail($id);

        $request->validate([
            'name' => 'unique:musicans,name,'. $musican->id,
        ], [
            'name.unique' => 'Nhạc sĩ này đã có',
        ]);
        
        $musican->name = $request->name;
        $musican->content = $request->content;
        $musican->birthday = $request->birthday;
        $musican->birthplace = $request->birthplace;
        $musican->occupation = $request->occupation;
        $musican->genre = $request->genre;
        // $musican->youtube = $request->youtube;
        // $musican->facebook = $request->facebook;
        $musican->slug = $request->slug;
        $musican->view = $request->view;
        if ($request->hasFile('avatar')) {
            // Xóa avatar cũ nếu có
            if ($musican->avatar) {
                $avatarPath = public_path('storage/musicans/' . $musican->avatar);
                if (file_exists($avatarPath)) {
                    unlink($avatarPath);
                }
            }
            // Tải lên avatar mới
            $file = $request->file('avatar');
            $filename = substr(md5(time()),0,10).".".$file->getClientOriginalExtension();
            // $path = $file->store("public/musicans", "public");
            // $file->move('storage/musicans', $path);
            $file->move('storage/musicans', $filename);
            $musican->avatar =  $filename;
        }
        
        $musican->save();
        
        return redirect()->route('musicans.index')->with('success', 'Cập nhật Nhạc sĩ thành công!');
    }
    
    public function destroy(Musican $musican)
    {
        $musican->delete();
        return redirect()->route('musicans.index')->with('success', 'Xóa Nhạc sĩ thành công!');
    }

    public function crawl(Request $request)
    {
        $request->validate([
            'wiki_ids' => 'required|string'
        ]);
        
        // Chuẩn hóa dữ liệu đầu vào
        $wikiIds = explode("\n", $request->wiki_ids);
        $wikiIds = array_unique(array_filter(array_map('trim', $wikiIds)));
        
        if (empty($wikiIds)) {
            return response()->json(['status' => 'error', 'message' => 'Danh sách không hợp lệ.']);
        }
        
        // Lấy danh sách wiki_id đã tồn tại trong database
        $existingwikis = Musican::whereIn('wiki_id', $wikiIds)->pluck('wiki_id')->toArray();
        
        // Lọc ra những wiki_id chưa tồn tại
        $newwikis = array_diff($wikiIds, $existingwikis);

        foreach ($newwikis as $wikiId) {
            $response = Http::get('https://vi.wikipedia.org/w/api.php', [
                'action' => 'parse',
                'page' => $wikiId,
                'format' => 'json',
                'prop' => 'text',
            ]);

            if (!$response->successful() || !isset($response['parse']['text']['*'])) {
                return response()->json(['error' => 'Page not found'], 404);
            }
            
            $html = $response['parse']['text']['*'];

            $crawler = new Crawler($html);

            // Khởi tạo các biến cần lấy
            $birthday = null;
            $birthplace = null;
            $occupation = [];
            $avatar = null;
            $year = null; 
            $genre = [];
            $contentHtml = '';
            
            // Duyệt qua các dòng trong infobox
            // Lấy ảnh 
            $crawler->filter('.infobox-image img')->each(function ($node) use (&$avatar) {
                $src = $node->attr('src');
                if ($src && str_starts_with($src, '//')) {
                    $avatar = 'https:' . $src;
                }
            });

            $crawler->filter('.infobox tr')->each(function ($node) use (&$birthday, &$occupation,  &$birthplace, &$genre) {
                $th = $node->filter('th');
                $td = $node->filter('td');
                $tda = $node->filter('td a');
                $label = $th->count() ? trim($th->text()) : '';
                $value = $td->count() ? trim($td->text()) : '';

                // Lấy Quê nhà
                if ($th->count() && str_contains($th->text(), 'Sinh')) {
                    if ($td->count()) {
                        $html = $td->html();

                        // Tách phần sau <br> hoặc xuống dòng
                        if (str_contains($html, '<br')) {
                            // Nếu có thẻ <br>, lấy phần sau <br>
                            $parts = preg_split('/<br\s*\/?>/i', $html);
                            if (isset($parts[2])) {
                                $birthplace = strip_tags(trim($parts[2]));
                            }else{
                                $birthplace = strip_tags(trim($parts[1]));
                            }
                        } else {
                            // Nếu không có <br>, tìm bằng regex
                            $text = strip_tags($td->text());
                            // Ví dụ: "5 tháng 7, 1994, Thái Bình, Việt Nam"
                            if (preg_match('/\d{4},\s*(.+)/u', $text, $matches)) {
                                $birthplace = trim($matches[1]);
                            } else {
                                // fallback: loại phần đầu nếu có ngày
                                $birthplace = preg_replace('/^.*?,\s*/u', '', $text);
                            }
                        }
                    }
                }
                

                // Lấy Thể loại
                if ($th->count() && str_contains($th->text(), 'Thể loại')) {
                    if ($td->count()) {
                        // Lấy <a> trước
                        foreach ($tda as $item) {
                            $genre[] = $item->textContent;
                        }
                    }else{
                        // Lấy text còn lại (ngoài thẻ a)
                        $rawText = $td->text();
                        // Tách theo dấu phẩy
                        $rawParts = array_map('trim', explode(',', $rawText));
                        foreach ($rawParts as $part) {
                            if (!in_array($part, $genre) && !empty($part)) {
                                $genre[] = $part;
                            }
                        }
                    }
                }

                // Lấy Nghề
                if ($th->count() && str_contains($th->text(), 'Nghề')) {
                        foreach ($tda as $item) {
                            $occupation[] = $item->textContent;
                        }
                }

                // Lấy ngày tháng năm sinh
                if (str_contains($label, 'Sinh')) {
                    $birthday = $value;
                }
            });


            $crawler->filter('.infobox tr')->each(function ($tr) use (&$occupation) {
                $header = $tr->filter('th');
                if ($header->count() && str_contains($header->text(), 'Nghề')) {
                    $links = $tr->filter('td a');
                        // Lấy <a> trước
                        foreach ($links as $link) {
                            $occupation[] = $link->textContent;
                        }
                }
            });

            // Chỉ lấy năm sinh
            if ($birthday) {
                preg_match('/\b(19|20)\d{2}\b/', $birthday, $matches);
                $year = $matches[0] ?? null;
            }

            // Lấy nội dung tiểu sử
            foreach (['.infobox', '.vcard', '.plainlist'] as $selector) {
                $crawler->filter($selector)->each(function ($node) {
                    foreach ($node as $domElement) {
                        $domElement->parentNode->removeChild($domElement);
                    }
                });
            }
            $crawler->filter('p')->each(function ($node) use (&$contentHtml) {
                $text = trim($node->text());
                if ($text) {
                    $contentHtml .= '<p>' . e($text) . '</p>';
                }
            });

            $data=[
                'wiki_id' => $wikiId,
                'name'           => to_title($wikiId),
                'birthday'       => $year,
                'birthplace'     => $birthplace,
                'occupation'     => implode(', ', $occupation),
                'avatar'     => $avatar,
                'genre'     => implode(', ', $genre),
                'slug'     => to_slug($wikiId),
                'content'     => $contentHtml,
            ];

            Musican::create($data);
        }
        
        return response()->json(['status' => 'success']);
    }
}