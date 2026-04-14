<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Thêm các index tối ưu cho bảng seo (10tr rows):
     * - parent: Query thường dùng trong updateSlugChilds
     * - language: Query thường dùng trong join và whereHas
     * - type: Query filter theo type
     * - Composite (type, language): Tối ưu query filter theo cả 2
     * 
     * Lưu ý: Index được tạo cẩn thận để không làm chậm INSERT/UPDATE
     */
    public function up()
    {
        // Kiểm tra index đã tồn tại chưa trước khi tạo
        $indexes = $this->getExistingIndexes();
        
        // Index trên parent - QUAN TRỌNG NHẤT: dùng trong updateSlugChilds
        if (!in_array('seo_parent_index', $indexes)) {
            DB::statement('CREATE INDEX seo_parent_index ON seo (parent)');
        }
        
        // Index trên language - QUAN TRỌNG: dùng trong nhiều join và whereHas
        if (!in_array('seo_language_index', $indexes)) {
            DB::statement('CREATE INDEX seo_language_index ON seo (language)');
        }
        
        // Index trên type - Hữu ích cho query filter theo type
        if (!in_array('seo_type_index', $indexes)) {
            DB::statement('CREATE INDEX seo_type_index ON seo (type)');
        }
        
        // Composite index (type, language) - Tối ưu query filter theo cả 2
        // Rất hữu ích cho các query: WHERE type = ? AND language = ?
        if (!in_array('seo_type_language_index', $indexes)) {
            DB::statement('CREATE INDEX seo_type_language_index ON seo (type, language)');
        }
        
        // Composite index (parent, language) - Tối ưu query children theo language
        // Hữu ích cho: WHERE parent = ? AND language = ?
        if (!in_array('seo_parent_language_index', $indexes)) {
            DB::statement('CREATE INDEX seo_parent_language_index ON seo (parent, language)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        $indexes = $this->getExistingIndexes();
        
        if (in_array('seo_parent_language_index', $indexes)) {
            DB::statement('DROP INDEX seo_parent_language_index ON seo');
        }
        
        if (in_array('seo_type_language_index', $indexes)) {
            DB::statement('DROP INDEX seo_type_language_index ON seo');
        }
        
        if (in_array('seo_type_index', $indexes)) {
            DB::statement('DROP INDEX seo_type_index ON seo');
        }
        
        if (in_array('seo_language_index', $indexes)) {
            DB::statement('DROP INDEX seo_language_index ON seo');
        }
        
        if (in_array('seo_parent_index', $indexes)) {
            DB::statement('DROP INDEX seo_parent_index ON seo');
        }
    }
    
    /**
     * Lấy danh sách index hiện có trong bảng seo
     */
    private function getExistingIndexes()
    {
        $indexes = [];
        $results = DB::select("SHOW INDEX FROM seo WHERE Key_name != 'PRIMARY'");
        foreach ($results as $result) {
            $indexes[] = $result->Key_name;
        }
        return array_unique($indexes);
    }
};

