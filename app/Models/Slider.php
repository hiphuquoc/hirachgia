<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;
    
    protected $table = 'slider_info';
    
    protected $fillable = [
        'seo_id',
        'tag',
        'image',
        'image_mobile',
        'title',
        'description',
        'position',
        'button_text',
        'button_link',
        'button_icon',
        'button2_text',
        'button2_link',
        'ordering',
        'flag_show',
        'notes',
    ];
    
    public $timestamps = true;
    
    public static function getActiveSliders()
    {
        return self::where('flag_show', 1)
            ->orderBy('ordering', 'ASC')
            ->orderBy('id', 'ASC')
            ->get();
    }
    
    public static function getById($id)
    {
        return self::where('id', $id)->first();
    }
    
    public static function insertItem($params)
    {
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
    
    public static function updateItem($id, $params)
    {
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
    
    public static function deleteItem($id)
    {
        $flag = false;
        if (!empty($id)) {
            $model = self::find($id);
            if ($model) {
                $flag = $model->delete();
            }
        }
        return $flag;
    }
}
