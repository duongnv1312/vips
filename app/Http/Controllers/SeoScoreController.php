<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SeoScoreController extends Controller
{
    public function calculate(Request $request)
    {
        $title = $request->input('title', '');
        $contentRaw = $request->input('content', '');
        $content = strip_tags($contentRaw);
        $meta_title = $request->input('meta_title', '');
        $meta_description = $request->input('meta_description', '');
        $meta_keyword = $request->input('keyword', '');
        
        $score = 0;
        $notes = [];
        $keywords = array_filter(array_map('trim', explode(',', $meta_keyword)));
        $titleLower = strtolower($title);
        $metaTitleLower = strtolower($meta_title);
        $contentLower = strtolower($content);
        $contentHtmlLower = strtolower($contentRaw);
        $wordCount = str_word_count($content);
        
        // Tiêu đề
        if (!empty($title)) {
            $titleLength = mb_strlen($title);
            if ($titleLength < 50 || $titleLength > 70) {
                $score += 7;
                $notes[] = "⚠️ Tiêu đề có độ dài không chuẩn (nên từ 50-70 ký tự).";
            } else {
                $score += 10;
                $notes[] = "✅ Tiêu đề có độ dài đạt chuẩn từ 50-70 ký tự (10)";
                
            }
        } else {
            $notes[] = "❌ Chưa nhập tiêu đề.";
        }
        
        // Tiêu đề chứa từ khóa
        $foundKeywordInTitle = false;
        foreach ($keywords as $key) {
            if ($key !== '' && strpos($titleLower, strtolower($key)) !== false) {
                $foundKeywordInTitle = true;
                break;
            }
        }
        if ($foundKeywordInTitle) {
            $score += 5;
            $notes[] = "✅ Tiêu đề đã có từ khóa(5)";
        } else {
            $notes[] = '⚠️ Tiêu đề không chứa từ khóa.';
        }
        
        // Meta Title chứa từ khóa
        $foundKeywordInMetaTitle = false;
        foreach ($keywords as $key) {
            if ($key !== '' && strpos($metaTitleLower, strtolower($key)) !== false) {
                $foundKeywordInMetaTitle = true;
                break;
            }
        }
        if ($foundKeywordInMetaTitle) {
            $score += 5;
            $notes[] = "✅ Meta title đã có từ khóa (5)";
        } else {
            $notes[] = '⚠️ Meta title không chứa từ khóa.';
        }
        
        // Meta Description
        if (!empty($meta_description)) {
            $metaLength = mb_strlen($meta_description);
            if ($metaLength < 150 || $metaLength > 160) {
                $score += 10;
                $notes[] = "⚠️ Meta description nên dài từ 150–160 ký tự.";
            } else {
                $score += 15;
                $notes[] = "✅  Meta description độ dài đạt chuẩn 150–160 ký tự (15)";
            }
        } else {
            $notes[] = "❌ Chưa nhập meta description.";
        }
        
        // Từ khóa trong nội dung (mật độ >= 2)
        $keywords = explode(',', $request->input('keyword', ''));
        $contentRaw = $request->input('content', '');
        $contentText = strtolower(strip_tags($contentRaw));
        $totalKeywordCount = 0;
        
        foreach ($keywords as $key) {
            $key = strtolower(trim($key));
            if ($key === '') continue;
            
            // Tách từ nếu người dùng nhập cụm
            $words = explode(' ', $key);
            foreach ($words as $word) {
                $word = trim($word);
                if ($word !== '') {
                    $totalKeywordCount += substr_count($contentText, $word);
                }
            }
        }
        
        if ($totalKeywordCount >= 2) {
            $score += 10;
            $notes[] = "✅  Bài viết đã có từ khóa (10)";
        } else {
            $notes[] = '⚠️ Nội dung ít nhắc đến từ khóa (ít nhất 2 lần).';
        }
        
        // Nội dung - điểm phân theo độ dài
        if ($wordCount < 1) {
            $notes[] = '❌ Chưa nhập nội dung.';
        }elseif($wordCount < 100) {
            $notes[] = '❌ Nội dung quá ngắn (dưới 100 từ).';
        }elseif ($wordCount >= 200 && $wordCount <= 300) {
            $score += 10;
            $notes[] = '⚠️ Nội dung tạm ổn (200-300 từ).';
        } elseif ($wordCount > 400) {
            $score += 20;
            $notes[] = "✅ Nội dung trên 400 chữ (15)";
        }
        
        // Nội dung có thẻ h2/h3
        if (preg_match('/<h2[^>]*>.*?<\/h2>/i', $contentRaw) || preg_match('/<h3[^>]*>.*?<\/h3>/i', $contentRaw)) {
            $score += 10;
            $notes[] = "✅ đã có thẻ h2/h3 (10)";
        } else {
            $notes[] = '⚠️ Nội dung không có thẻ H2/H3.';
        }
        
        // Nội dung có liên kết nội bộ
        if (preg_match('/<a[^>]+href="(?!http)/i', $contentRaw)) {
            $score += 5;
            $notes[] = "✅ đã có thẻ đã có liên kết nội bộ (5)";
        } else {
            $notes[] = '⚠️ Không có liên kết nội bộ.';
        }
        
        // Ảnh có alt
        if (preg_match_all('/<img[^>]*>/i', $contentRaw, $images)) {
            $totalImages = count($images[0]);
            $imagesWithAlt = 0;
            
            foreach ($images[0] as $img) {
                if (preg_match('/alt\s*=\s*["\'][^"\']+["\']/', $img)) {
                    $imagesWithAlt++;
                }
            }
            
            if ($imagesWithAlt === $totalImages) {
                $score += 20;
                $notes[] = '✅ Tất cả ảnh đều có thuộc tính alt.';
            } elseif ($imagesWithAlt > 0) {
                $score += 15;
                $notes[] = '⚠️ Có ảnh chưa có thuộc tính alt.';
            } else {
                $score += 10;
                $notes[] = '⚠️ Tất cả ảnh đều không có thuộc tính alt.';
            }
        } else {
            $notes[] = '⚠️ Không có ảnh trong nội dung.';
            // $score += 0; // không cần ghi rõ vì mặc định là không cộng điểm
        }
        
        
        // Giới hạn điểm tối đa 100
        $score = min($score, 100);
        
        return response()->json([
            'score' => $score,
            'notes' => $notes,
        ]);
    }
}