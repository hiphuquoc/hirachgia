<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'color_code',
        'icon_svg',
        'description',
        'features',
        'price',
        'duration_days',
        'is_highlighted',
        'priority',
        'requires_approval',
        'is_active',
        'ordering',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'features' => 'array',
        'is_highlighted' => 'boolean',
        'requires_approval' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function posts() {
        return $this->hasMany(Post::class, 'post_package_id', 'id');
    }

    public static function getActivePackages() {
        return self::where('is_active', true)
            ->orderBy('priority', 'DESC')
            ->orderBy('ordering', 'ASC')
            ->get();
    }

    /**
     * Lấy gói miễn phí (price = 0)
     * Nếu không có, tạo mới gói miễn phí mặc định
     * 
     * @return PostPackage|null
     */
    public static function getFreePackage() {
        $freePackage = self::where('price', 0)
            ->where('is_active', true)
            ->orderBy('priority', 'ASC')
            ->orderBy('id', 'ASC')
            ->first();

        // Nếu không có gói miễn phí, tạo mới
        if (!$freePackage) {
            $freePackage = self::create([
                'name' => 'Tin thường',
                'color_code' => '#6c757d',
                'description' => 'Gói tin đăng miễn phí',
                'price' => 0,
                'duration_days' => 30, // Mặc định 30 ngày
                'is_highlighted' => false,
                'priority' => 0,
                'requires_approval' => false,
                'is_active' => true,
                'ordering' => 999,
            ]);
        }

        return $freePackage;
    }

    public static function insertItem($params) {
        $id = 0;
        if (!empty($params)) {
            $model = new self();
            foreach ($params as $key => $value) {
                $model->{$key} = $value;
            }
            $model->save();
            $id = $model->id;
        }
        return $id;
    }

    public static function updateItem($id, $params) {
        $flag = false;
        if (!empty($id) && !empty($params)) {
            $model = self::find($id);
            if ($model) {
                foreach ($params as $key => $value) {
                    $model->{$key} = $value;
                }
                $flag = $model->update();
            }
        }
        return $flag;
    }
}

