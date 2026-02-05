<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Post;

class WordPressToLaravelSeeder extends Seeder
{
    public function run()
    {
        $wpPosts = select("SELECT p.ID, p.post_title, p.post_content, p.post_excerpt, p.post_name, p.post_status, p.post_date, p.post_modified, p.post_author, t.name as category_name
FROM copyright_posts p
JOIN copyright_term_relationships tr ON p.ID = tr.object_id
JOIN copyright_term_taxonomy tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
JOIN copyright_terms t ON tt.term_id = t.term_id
WHERE p.post_type = 'post' AND tt.taxonomy = 'category';
        ");
        
        echo "<pre>";
        var_dump($wpPosts);die;
        foreach ($wpPosts as $wpPost) {
            Post::create([
                'title' => $wpPost->post_title,
                'slug' => Str::slug($wpPost->post_name),
                'content' => $wpPost->post_content,
                'excerpt' => $wpPost->post_excerpt,
                'status' => $wpPost->post_status == 'publish' ? 'published' : 'draft',
                'created_at' => $wpPost->post_date,
                'updated_at' => $wpPost->post_modified,
                'userid' => $wpPost->post_author,
                'category_id' => 1, // Bạn cần ánh xạ category_id từ WordPress sang Laravel
            ]);
            
        }
    }
}

