<?php
namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
    public function updateDsbaihat(Request $request)
    {
        // Lấy dữ liệu cần thiết
        $data = $request->only([
            'assetid', 'right_area', 'sr_id', 'title', 'title_s', 'label',
            'count_old', 'count_w', 'writer', 'lyric', 'last_get_time',
            'status', 'status_pls', 'created_at'
        ]);

        if (empty($data['assetid'])) {
            return response()->json(['status' => 'error', 'message' => 'Missing assetid'], 422);
        }

        // Nếu ngày sai định dạng, có thể gây lỗi → nên xử lý trước khi insert/update
        if (!empty($data['last_get_time'])) {
            try {
                $data['last_get_time'] = date('Y-m-d', strtotime($data['last_get_time']));
            } catch (\Exception $e) {
                return response()->json(['status' => 'error', 'message' => 'Invalid date format']);
            }
        }

        // Xử lý nếu Laravel không dùng timestamp (vì `created_at` là tinytext)
        if (empty($data['created_at'])) {
            $data['created_at'] = now()->toDateTimeString();
        }

        // Cập nhật hoặc thêm mới dựa trên assetid
        DB::table('dsbaihat')->updateOrInsert(
            ['assetid' => $data['assetid']],
            $data
        );

        return response()->json(['status' => 'success', 'message' => 'Bài hát đã được cập nhật hoặc thêm mới.']);
    }
}