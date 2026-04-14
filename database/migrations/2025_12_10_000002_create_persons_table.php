<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('persons', function (Blueprint $table) {
            $table->id();
            $table->string('full_name'); // Họ và tên đầy đủ
            $table->string('id_number')->nullable()->index(); // Số CMND/CCCD/Passport
            $table->date('date_of_birth')->nullable(); // Ngày sinh
            $table->string('nationality')->nullable(); // Quốc tịch
            $table->string('permanent_address')->nullable(); // Địa chỉ thường trú
            $table->string('contact_address')->nullable(); // Địa chỉ liên lạc
            $table->string('phone')->nullable(); // Số điện thoại
            $table->string('email')->nullable(); // Email
            $table->text('notes')->nullable(); // Ghi chú thêm
            $table->timestamps();

            // Indexes
            $table->index('full_name');
            $table->index(['full_name', 'id_number']); // Composite index để tìm kiếm nhanh
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('persons');
    }
};

