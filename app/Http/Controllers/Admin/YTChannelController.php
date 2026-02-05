<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\YT_Channel;
use App\Models\YT_Playlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class YTChannelController extends Controller
{
    public function index(Request $request)
    {
        $query = YT_Channel::select('yt_channels.*', 'users.name as user_name')
        ->leftJoin('users', 'yt_channels.user', '=', 'users.id');
        
        if ($request->has('keyword') && $request->keyword != '') {
            $query->where('yt_channels.channel_id', 'like', '%' . $request->keyword . '%')
            ->orWhere('yt_channels.channel_name', 'like', '%' . $request->keyword . '%');
        }
        
        $channels = $query->orderBy('yt_channels.id', 'desc')->paginate(10);
        
        return view('admin.ytchannels.index', compact('channels'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'channel_ids' => 'required|string'
        ]);
        
        // Chuẩn hóa dữ liệu đầu vào
        $channelIds = explode("\n", $request->channel_ids);
        $channelIds = array_unique(array_filter(array_map('trim', $channelIds)));
        
        if (empty($channelIds)) {
            return response()->json(['status' => 'error', 'message' => 'Danh sách kênh không hợp lệ.']);
        }
        
        // Lấy danh sách channel_id đã tồn tại trong database
        $existingChannels = YT_Channel::whereIn('channel_id', $channelIds)->pluck('channel_id')->toArray();
        
        // Lọc ra những channel_id chưa tồn tại
        $newChannels = array_diff($channelIds, $existingChannels);
        
        foreach ($newChannels as $channelId) {
            YT_Channel::create([
                'channel_id' => $channelId
            ]);
        }
        
        return response()->json(['status' => 'success']);
    }
    
    public function run($id)
    {
        $apiKey = 'AIzaSyCd4fqYSX0YYqGEz2M9xt2PH6jWdDmq1HE'; // Thay bằng API Key của bạn
        $nextPageToken = null;
        
        do {
            // Gọi API để lấy danh sách playlist của kênh
            $response = Http::get('https://www.googleapis.com/youtube/v3/playlists', [
                'part' => 'snippet',
                'channelId' => $id,
                'maxResults' => 50, // tối đa 50 playlist mỗi lần
                'pageToken' => $nextPageToken,
                'key' => $apiKey,
            ]);

            if ($response->failed()) {
                return response()->json(['error' => 'Không thể lấy danh sách playlist.'], 500);
            }
            
            $data = $response->json();
            dd($data);
            foreach ($data['items'] as $item) {
                $playlistId = $item['id'];
                $title = $item['snippet']['title'];
                $description = $item['snippet']['description'];
                
                // Kiểm tra nếu playlist đã tồn tại thì update
                $existing = YT_Playlist::where('playlist_id', $playlistId)->first();
                
                if ($existing) {
                    $existing->update([
                        'title' => $title,
                        'description' => $description,
                        'channel_id' => $id,
                        'status' => "chưa chạy",
                        'type_status' => "secondary",
                        'time_run' => null,
                        'user' => Auth::id() ?? 0,
                    ]);
                } else {
                    YT_Playlist::create([
                        'playlist_id' => $playlistId,
                        'channel_id' => $id,
                        'title' => $title,
                        'description' => $description,
                        'status' => "chưa chạy",
                        'type_status' => "secondary",
                        'time_run' => null,
                        'user' => Auth::id() ?? 0,
                    ]);
                }
            }
            
            // Lấy token trang tiếp theo nếu còn
            $nextPageToken = $data['nextPageToken'] ?? null;
            
        } while ($nextPageToken);
        
        YT_Channel::where('channel_id', $id)->update([
            'status' => "Đã chạy",
            'type_status' => "success",
            'time_run' => now(),
            'user' => Auth::id() ?? 0,
        ]);
        
        return response()->json(['message' => 'Đã cập nhật danh sách playlist và trạng thái kênh thành công.'], 200);
    }
}
