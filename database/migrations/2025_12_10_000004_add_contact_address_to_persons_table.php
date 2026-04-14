<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('persons', function (Blueprint $table) {
            // Kiểm tra xem cột address có tồn tại không (nếu đã chạy migration cũ)
            if (Schema::hasColumn('persons', 'address') && !Schema::hasColumn('persons', 'permanent_address')) {
                // Đổi tên cột address thành permanent_address (địa chỉ thường trú)
                // Sử dụng DB::statement để đổi tên cột an toàn hơn
                DB::statement('ALTER TABLE persons CHANGE address permanent_address VARCHAR(255) NULL');
            }
            
            // Thêm cột contact_address (địa chỉ liên lạc) nếu chưa có
            if (!Schema::hasColumn('persons', 'contact_address')) {
                $table->string('contact_address')->nullable()->after('permanent_address');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('persons', function (Blueprint $table) {
            // Đổi lại tên cột về address
            $table->renameColumn('permanent_address', 'address');
            
            // Xóa cột contact_address
            $table->dropColumn('contact_address');
        });
    }
};

