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
        Schema::create('admin_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // company_ownership_verification, post_approval, etc.
            $table->string('title');
            $table->text('content')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected, read
            $table->unsignedBigInteger('reference_id')->nullable(); // ID của đối tượng liên quan (company_id, post_id, etc.)
            $table->string('reference_type')->nullable(); // company, post, etc.
            $table->unsignedBigInteger('user_id')->nullable(); // User tạo yêu cầu
            $table->unsignedBigInteger('admin_id')->nullable(); // Admin xử lý
            $table->text('admin_notes')->nullable(); // Ghi chú của admin
            $table->timestamp('processed_at')->nullable(); // Thời gian xử lý
            $table->integer('priority')->default(0); // Độ ưu tiên
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['type', 'status']);
            $table->index(['reference_type', 'reference_id']);
            $table->index('user_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_notifications');
    }
};
