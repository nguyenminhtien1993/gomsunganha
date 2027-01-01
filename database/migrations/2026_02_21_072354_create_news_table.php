<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->string('image')->nullable();
            $table->enum('category', ['events', 'promotions', 'community']);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->integer('views')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();//thêm cột deleted_at vào bảng, giúp Laravel hỗ trợ "xóa mềm" (soft delete). Khi xóa bản ghi, nó không bị xóa khỏi database mà chỉ gán thời gian vào cột deleted_at. Bản ghi này sẽ bị ẩn khỏi các truy vấn mặc định, nhưng vẫn có thể khôi phục hoặc truy xuất nếu cần.
            
            $table->index(['status', 'published_at']);
            $table->index(['category', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('news');
    }
};