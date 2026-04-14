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
        Schema::table('header_top', function (Blueprint $table) {
            $table->string('display_location')->default('all')->after('is_active');
            // all: hiển thị ở tất cả trang
            // user: chỉ hiển thị ở /user và /user/*
            // main: chỉ hiển thị ở trang chính (không phải /user)
            $table->integer('duration')->default(5000)->after('display_location');
            // Thời gian hiển thị mỗi slide (milliseconds), mặc định 5 giây
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('header_top', function (Blueprint $table) {
            $table->dropColumn(['display_location', 'duration']);
        });
    }
};

