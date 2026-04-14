<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('system_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('info'); // info, promotion, warning, success, announcement
            $table->string('title');
            $table->text('content')->nullable();
            $table->string('link')->nullable(); // Link khi click vào thông báo
            $table->string('link_text')->nullable(); // Text của link button
            $table->string('icon')->nullable(); // Icon name hoặc SVG path
            $table->string('image')->nullable(); // Hình ảnh đại diện
            $table->json('target_users')->nullable(); // null = tất cả, hoặc array user_ids
            $table->timestamp('start_date')->nullable(); // Ngày bắt đầu hiển thị
            $table->timestamp('end_date')->nullable(); // Ngày kết thúc hiển thị
            $table->boolean('is_active')->default(true);
            $table->integer('priority')->default(0); // Độ ưu tiên (cao hơn = hiển thị trước)
            $table->integer('created_by')->nullable(); // Admin tạo thông báo
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['type', 'is_active']);
            $table->index(['start_date', 'end_date']);
            $table->index('priority');
        });
        
        // Bảng lưu trạng thái đã đọc của user
        Schema::create('user_notification_reads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('notification_id');
            $table->timestamp('read_at');
            $table->timestamps();
            
            $table->unique(['user_id', 'notification_id']);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('notification_id')->references('id')->on('system_notifications')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_notification_reads');
        Schema::dropIfExists('system_notifications');
    }
};

