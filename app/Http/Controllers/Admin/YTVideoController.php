<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\YT_Playlist;
use App\Models\YT_Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Models\Movie;
use App\Models\MoviesCategory;
use Illuminate\Support\Facades\DB;

class YTVideoController extends Controller
{
    // Trang danh sách playlist
    public function index(Request $request)
    {
        $query = YT_Playlist::select('yt_playlists.*', 'users.name as user_name')
        ->leftJoin('users', 'yt_playlists.user', '=', 'users.id');
        
        if ($request->has('keyword') && $request->keyword != '') {
            $query->where('title', 'like', '%' . $request->keyword . '%');
        }
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $playlists = $query->orderBy('id', 'desc')->paginate(50);
        
        return view('admin.ytplaylists.index', compact('playlists'));
    }
    
    // Chạy lấy video đầu tiên
    public function runVideos(Request $request)
    {
        $apiKey = 'AIzaSyCd4fqYSX0YYqGEz2M9xt2PH6jWdDmq1HE';
        $playlistIds = $request->playlist_ids;
        
        if (empty($playlistIds)) {
            return redirect()->back()->with('error', 'Vui lòng chọn ít nhất một playlist.');
        }
        
        foreach ($playlistIds as $playlistId) {
            
            $apiKey = 'AIzaSyCd4fqYSX0YYqGEz2M9xt2PH6jWdDmq1HE'; 
            $exists = YT_Video::where('playlist_id', $playlistId)->exists(); // check xem playlist_id da co chua
            if (!$exists) {
                $response = Http::get('https://www.googleapis.com/youtube/v3/playlistItems', [
                    'part' => 'snippet',
                    'playlistId' => $playlistId,
                    'maxResults' => 1,
                    'key' => $apiKey,
                ]);
                if ($response->failed()) {
                    continue; // Bỏ qua nếu lỗi
                }
                
                $data = $response->json();
                
                if (empty($data['items'])) {
                    continue; // Playlist không có video
                }
                
                $item = $data['items'][0];
                $videoId = $item['snippet']['resourceId']['videoId'];
                $title = $item['snippet']['title'];
                $description = $item['snippet']['description'];
                
                // Bỏ qua video bị xóa hoặc riêng tư
                if ($title === 'Private video' || $title === 'Deleted video') {
                    continue;
                }
                
                // Gọi API videos để lấy tags
                $videoResponse = Http::get('https://www.googleapis.com/youtube/v3/videos', [
                    'part' => 'snippet',
                    'id' => $videoId,
                    'key' => $apiKey,
                ]);
                
                if ($videoResponse->failed()) {
                    $tags = null; // Nếu lỗi thì bỏ qua tags
                } else {
                    $videoData = $videoResponse->json();
                    
                    if (!empty($videoData['items'])) {
                        $videoSnippet = $videoData['items'][0]['snippet'];
                        $tags = isset($videoSnippet['tags']) ? implode(',', $videoSnippet['tags']) : null;
                    } else {
                        $tags = null;
                    }
                }
                
                $publishedAt = $item['snippet']['publishedAt'] ?? null;
                $publishedAt = $publishedAt ? Carbon::parse($publishedAt)->format('Y-m-d H:i:s') : null;
                
                $playlist = YT_Playlist::where('playlist_id', $playlistId)->first();
                $channelId = $playlist ? $playlist->channel_id : null;
                
                // Kiểm tra nếu video đã tồn tại để tránh lưu trùng
                $existingVideo = YT_Video::where('video_id', $videoId)->first();
                if ($existingVideo) {
                    continue; // Bỏ qua nếu video đã tồn tại
                }
                
                $title = explode('-', $title);
                
                // Lấy phần trước dấu gạch ngang (tên phim)
                $title = trim($title[0]);
                
               
                // Lưu video nếu playlist_id chưa tồn tại
                YT_Video::create([
                    'video_id' => $videoId,
                    'playlist_id' => $playlistId,
                    'title' => $title,
                    'description' => $description,
                    'published_at' => $publishedAt,
                    'channel_id' => $channelId,
                    'tags' => $tags,
                    'status' => "chưa chạy",
                    'type_status' => "secondary",
                    'user' => Auth::id() ?? 0, // Lưu user_id hoặc 0 nếu không có user
                ]);
                
                // Cập nhật status playlist
                YT_Playlist::where('playlist_id', $playlistId)->update([
                    'status' => "Đã chạy", 
                    'type_status' => "success",
                    'time_run' => now(),
                    'user' => Auth::id() ?? 0, // Cập nhật user_id hoặc 0 nếu không có user
                ]);
            }
        }
        return redirect()->back()->with('success', 'Đã chạy lấy video đầu tiên thành công.');
    }
    
    public function videoIndex(Request $request)
    {
        $query = YT_Video::select('yt_videos.*', 'users.name as user_name')
        ->leftJoin('users', 'yt_videos.user', '=', 'users.id');
        
        if ($request->has('keyword') && $request->keyword != '') {
            $query->where('yt_videos.title', 'like', '%' . $request->keyword . '%')
            ->orWhere('yt_videos.video_id', 'like', '%' . $request->keyword . '%');
        }
        
        $videos = $query->orderBy('yt_videos.id', 'desc')->paginate(10);
        
        return view('admin.ytplaylists.videos', compact('videos'));
    }
    
    public function updateTitle(Request $request, $id)
    {
        $video = YT_Video::find($id);
        if ($video) {
            $video->title = $request->title;
            $video->save();
            
            return response()->json(['success' => true]);
        }
        
        return response()->json(['success' => false]);
    }
    
    public function updateStatus(Request $request, $id)
    {
        $video = YT_Video::find($id);
        
        if (!$video) {
            return response()->json(['success' => false, 'message' => 'Video không tồn tại']);
        }
        
        if ($video->status == "Đã chạy") {
            return response()->json(['success' => false, 'message' => 'Video đã sang phim, không thể thay đổi']);
        }
        
        // Nếu status = 0 → chuyển thành 2
        if ($video->status == "Chưa chạy") {
            $video->status = "Đang chạy";
            $video->type_status = "primary";
        }
        // Nếu status = 2 → chuyển thành 0
        elseif ($video->status == "Đang chạy") {
            $video->status = "Chưa chạy";
            $video->type_status = "secondary";
        }
        
        $video->save();
        
        return response()->json([
            'success' => true,
            'new_status' => $video->status,
            'message' => 'Cập nhật trạng thái thành công'
        ]);
    }
    
    public function runSelected(Request $request)
    {
        $ids = $request->input('ids');
        
        if (empty($ids)) {
            // Nếu không có select, lấy 10 video cũ nhất có status = 1
            $videos = YT_Video::where('status', "Chưa chạy")
            ->orderBy('created_at', 'asc')
            ->limit(10)
            ->get();
            
            if ($videos->isEmpty()) {
                return redirect()->route('videos.index')->with('error', 'Không có video nào để chạy.');
            }
        } else {
            // Nếu có select thủ công
            $videoIds = explode(',', $ids);
            $videos = YT_Video::whereIn('id', $videoIds)->get();
            
            if ($videos->isEmpty()) {
                return redirect()->route('videos.index')->with('error', 'Video được chọn không tồn tại.');
            }
        }
        
        foreach ($videos as $video) {
            // Tạo slug
            $slug = Str::slug($video->title);
            
            // Kiểm tra xem đã có slug này trong bảng movies chưa
            $movie = Movie::where('slug', $slug)->first();
            
            if (!$movie) {
                $content = "Tôi muốn bạn viết cho tôi nội dung phim (khoảng 300 chữ) cho phim trên youtube '" . $video->title . "', lưu ý: không được nhắc đến số tập, tên nhân vật trong nội dung.";
                $content .= "Nội dung mô tả về video: ".$video->description;
                $content .= "Tags video: ".$video->tags;
                $content .= " Viết thêm meta description dưới 170 ký tự, mô tả ngắn gọn và hấp dẫn cho phim.";
                $content .= " Viết thêm meta keyword với 3 từ khóa liên quan đến phim, cách nhau bằng dấu phẩy.";
                $content .= " Yêu cầu trả về kết quả duy nhất dưới dạng JSON chuẩn với đúng 3 trường như sau: ";
                $content .= " { \"content\": \"Viết nội dung tại đây...\", \"meta_description\": \"Meta description tại đây...\", \"meta_keyword\": \"Meta keyword tại đây...\" } ";
                $content .= " Chỉ trả về JSON thuần, không được kèm ký hiệu nào khác, không được kèm dấu ``` hoặc bất kỳ văn bản phụ nào trước hoặc sau JSON.";
                $content .= " Tuyệt đối không được thêm tiêu đề, ghi chú, dấu hiệu nhận biết, hoặc bất kỳ ký tự nào ngoài JSON.";
                $content .= " Ví dụ định dạng đúng: { \"content\": \"...\", \"meta_description\": \"...\", \"meta_keyword\": \"...\" }";
                
                $content_api = $this->get_content_movie($content);
                $result = json_decode($content_api);
                
                
                $content_movie = $video->meta_description;
                $meta_description = $video->title;
                $meta_keyword ="";
                if ($result && isset($result->content) && isset($result->meta_description)) {
                    $content_movie = $result->content;
                    $meta_description = $result->meta_description;
                    $meta_keyword = $result->meta_keyword;
                }
                
                // Nếu chưa có thì thêm mới
                $movie = new Movie();
                $movie->title = $video->title;
                $movie->link = 'https://www.youtube.com/watch?v=' . $video->video_id;
                $movie->publication_date = $video->published_at;
                $movie->slug = $slug;
                $movie->content = $content_movie;
                $movie->meta_title = $video->title;
                $movie->meta_keyword = $meta_keyword;
                $movie->meta_description = $meta_description;
                $movie->active = 1;
                $movie->userid = Auth::id() ?? 0;
                $movie->save();
            }
            
            
            // Xử lý danh mục
            $tags = explode(',', $video->tags);
            $categoryIds = [];
            
            foreach ($tags as $tagName) {
                $tagName = trim($tagName);
                
                $category = MoviesCategory::where('title', $tagName)->first();
                
                if ($category) {
                    $categoryIds[] = $category->id;
                }
            }
            
            // Nếu không tìm được danh mục nào, gán vào 'Thể loại khác'
            if (empty($categoryIds)) {
                $otherCategory = MoviesCategory::where('title', 'Thể loại khác')->first();
                if ($otherCategory) {
                    $categoryIds[] = $otherCategory->id;
                }
            }
            
            // Lưu vào bảng trung gian
            foreach ($categoryIds as $catId) {
                $exists = DB::table('movies_categories_rl')
                ->where('movie_id', $movie->id)
                ->where('category_id', $catId)
                ->exists();
                
                if (!$exists) {
                    DB::table('movies_categories_rl')->insert([
                        'movie_id' => $movie->id,
                        'category_id' => $catId,
                    ]);
                }
            }
            
            // Cập nhật lại video đã xử lý
            $video->status = "Đã chạy"; // Đã sang phim
            $video->save();
        }
        
        return redirect()->route('videos.index')->with('success', 'Đã chuyển các video sang phim thành công!');
    }
    public function get_content_movie($content)
    {
        $messages[] = array(
            'role' => "user",
            'content' => $content,
        );
        // Thông tin request
        $apiKey = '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';
        
        $data = [
            'model' => 'claude-3-7-sonnet-20250219',
            'max_tokens' => 3000,
            'messages' => $messages
        ];
       
        try {
            // Gửi request
            $response = Http::withHeaders([
                'x-api-key' => $apiKey,
                'anthropic-version' => '2023-06-01',
                'Content-Type' => 'application/json',
            ])->post('https://api.anthropic.com/v1/messages', $data);
            
            if ($response->successful()) {
                $responseData = $response->json();
                $contentChat = $responseData['content'][0]['text'] ?? null;
                
                return $contentChat;
            } else {
                // Ghi log nếu cần
                // Log::error('API call failed', ['response' => $response->body()]);
                return null;
            }
        } catch (\Exception $e) {
            // Ghi log nếu cần
            // Log::error('API Exception', ['message' => $e->getMessage()]);
            return null;
        }
    }
}