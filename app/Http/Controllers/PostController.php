<?php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Comment;
use App\Helpers\TocHelper;

class PostController extends Controller
{
	public function show(Post $post)
    {
        $settings = \App\Models\Setting::first();
        $relatedPosts = $post->getRelatedPosts();
        
        $postWithRelations = Post::with('comments')
        ->where('id', $post->id)
        ->where('active', 1)
        ->firstOrFail();
        
        $latestPosts = Post::where('active', 1)->latest()->take(10)->get();
        $comments = Comment::where('post_id', $post->id)->where('active', true)->get();
        
        try {
            $result = TocHelper::generateTocWithAutop($postWithRelations->content);
            $content = $result['content'];
            $toc = $result['toc'];
        } catch (\Throwable $e) {
            \Log::error('TOC Error: '.$e->getMessage());
            $content = $postWithRelations->content;
            $toc = null;
        }
        
        return view('posts', [
            'post' => $postWithRelations,
            'content' => $content,
            'toc' => $toc,
            'relatedPosts' => $relatedPosts,
            'comments' => $comments,
            'latestPosts' => $latestPosts,
            'settings' => $settings,
        ]);
    }
    public function storeCommentAndRating(Request $request, $postId)
    {
        // Xác thực dữ liệu từ form
        $request->validate([
            'name' => 'required|string|max:255',  // Tên người đánh giá là bắt buộc
            'email' => 'required|email',
            'content' => 'required|string|max:1000',
            'rating' => 'required|integer|between:1,5',  // Đảm bảo rating từ 1 đến 5
        ]);
        
        // Tạo bình luận và đánh giá
        $comment = new Comment();
        $comment->post_id = $postId;
        $comment->name = $request->name;  // Lưu tên người đánh giá
        $comment->email = $request->email;
        $comment->content = $request->content;
        $comment->rating = $request->rating;
        $comment->active = FALSE;  // Mặc định đánh giá và bình luận là active
        $comment->save();
        
        return redirect()->back()->with('success', 'Bình luận và đánh giá của bạn đã được thêm!');
    }
    public function test()
    {
        $wpPosts = DB::select("
            SELECT
                p.ID,
                p.post_title,
                p.post_content,
                p.post_excerpt,
                p.post_name,
                p.post_status,
                p.post_date,
                p.post_modified,
                p.post_author,
                t.name AS category_name,
                img.guid AS thumbnail_url,
                    
               -- Ưu tiên Rank Math, fallback Yoast, và fallback thêm tên bài viết hoặc post_excerpt
                COALESCE(rm_title.meta_value, yoast_title.meta_value, p.post_title) AS meta_title,
                COALESCE(rm_desc.meta_value, yoast_desc.meta_value, p.post_excerpt) AS meta_description,
                COALESCE(rm_kw.meta_value, yoast_kw.meta_value) AS meta_keyword
                    
            FROM copyright_posts p
                    
            JOIN copyright_term_relationships tr ON p.ID = tr.object_id
            JOIN copyright_term_taxonomy tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
            JOIN copyright_terms t ON tt.term_id = t.term_id
                    
            LEFT JOIN copyright_postmeta pm ON p.ID = pm.post_id AND pm.meta_key = '_thumbnail_id'
            LEFT JOIN copyright_posts img ON pm.meta_value = img.ID
                    
            -- Rank Math
            LEFT JOIN copyright_postmeta rm_title ON p.ID = rm_title.post_id AND rm_title.meta_key = 'rank_math_title'
            LEFT JOIN copyright_postmeta rm_desc ON p.ID = rm_desc.post_id AND rm_desc.meta_key = 'rank_math_description'
            LEFT JOIN copyright_postmeta rm_kw ON p.ID = rm_kw.post_id AND rm_kw.meta_key = 'rank_math_focus_keyword'
                    
            -- Yoast SEO
            LEFT JOIN copyright_postmeta yoast_title ON p.ID = yoast_title.post_id AND yoast_title.meta_key = '_yoast_wpseo_title'
            LEFT JOIN copyright_postmeta yoast_desc ON p.ID = yoast_desc.post_id AND yoast_desc.meta_key = '_yoast_wpseo_metadesc'
            LEFT JOIN copyright_postmeta yoast_kw ON p.ID = yoast_kw.post_id AND yoast_kw.meta_key = '_yoast_wpseo_focuskw'
                    
            WHERE
                p.post_type = 'post'
                AND tt.taxonomy = 'category';
        ");
        
        foreach ($wpPosts as $post) {
            // Kiểm tra xem danh mục đã tồn tại chưa
            $category = DB::table('categories')->where('name', $post->category_name)->first();
            if (!$category) {
                // Nếu chưa tồn tại, tạo mới danh mục
                $categoryId = DB::table('categories')->insertGetId([
                    'name' => $post->category_name,
                    'slug' => Str::slug($post->category_name),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $categoryId = $category->id;
            }
            
             echo $post->post_content; echo "<br>";
            
            $cleanContent = preg_replace_callback('/\[caption.*?align="(.*?)".*?\](.*?)\[\/caption\]/s', function ($matches) {
                $class = $matches[1];      // lấy align class
                $inner = $matches[2];      // nội dung trong caption
                return '<p class="' . $class . '">' . $inner . '</p>';
            }, $post->post_content);
          //  echo $cleanContent; echo "<br>";
                
            // Chèn bài viết vào bảng posts
          
                
            $postId = DB::table('posts')->insertGetId([
                'title' => $post->post_title,
                'image' => $post->thumbnail_url,
                'category_id' => $categoryId,
                'slug' => $post->post_name ?: Str::slug($post->post_title),
                'excerpt' => $post->post_excerpt,
                'content' => $cleanContent,
                'meta_title' => $post->meta_title,
                'meta_keyword' => $post->meta_keyword,
                'meta_description' => $post->meta_description,
                'userid' => 1,
                'created_at' => $post->post_date,
                'updated_at' => $post->post_modified,
            ]);
           
        }
    }
}