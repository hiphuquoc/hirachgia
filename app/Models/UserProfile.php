<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    protected $table = 'user_profiles';
    
    protected $fillable = [
        'user_id',
        'avatar_file_cloud',
        'position',
        'phone',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function insertItem($params)
    {
        $id = 0;
        if (!empty($params)) {
            $model = new UserProfile();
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
}

