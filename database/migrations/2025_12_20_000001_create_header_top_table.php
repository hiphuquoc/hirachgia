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
        Schema::create('header_top', function (Blueprint $table) {
            $table->id();
            $table->string('badge_text')->default('KHUYẾN MÃI'); // Text hiển thị trên badge
            $table->text('message')->nullable(); // Nội dung thông báo/khuyến mãi
            $table->string('link')->nullable(); // Link khi click vào thông báo (optional)
            $table->string('link_text')->nullable(); // Text của link button (optional)
            $table->string('language')->default('vi'); // Ngôn ngữ
            $table->boolean('is_active')->default(true); // Bật/tắt hiển thị
            $table->integer('ordering')->default(0); // Thứ tự hiển thị
            $table->timestamp('start_date')->nullable(); // Ngày bắt đầu hiển thị
            $table->timestamp('end_date')->nullable(); // Ngày kết thúc hiển thị
            $table->timestamps();
            
            $table->index(['language', 'is_active']);
            $table->index(['start_date', 'end_date']);
            $table->index('ordering');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('header_top');
    }
};

