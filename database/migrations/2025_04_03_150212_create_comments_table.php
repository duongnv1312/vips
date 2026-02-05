<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->onDelete('cascade');  // Liên kết với bảng posts
            $table->string('email');  // Lưu email người bình luận
            $table->string('name');  
            $table->text('content');  // Nội dung bình luận
            $table->tinyInteger('rating');  // Đánh giá từ 1 đến 5
            $table->boolean('active')->default(true);  // Trạng thái active, mặc định là true
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};