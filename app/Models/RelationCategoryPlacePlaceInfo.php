<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RelationCategoryPlacePlaceInfo extends Model {
    use HasFactory;
    protected $table        = 'relation_category_place_place_info';
    protected $fillable     = [
        'category_place_id', 
        'place_info_id'
    ];
    public $timestamps      = false;

    public static function insertItem($params){
        $id             = 0;
        if(!empty($params)){
            $model      = new RelationCategoryPlacePlaceInfo();
            foreach($params as $key => $value) $model->{$key}  = $value;
            $model->save();
            $id         = $model->id;
        }
        return $id;
    }

    public function infoCategory(){
        return $this->hasOne(\App\Models\CategoryPlace::class, 'id', 'category_place_id');
    }

    public function infoPlace(){
        return $this->hasOne(\App\Models\Place::class, 'id', 'place_info_id');
    }
}
