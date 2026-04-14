<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeaderTop extends Model
{
    use HasFactory;
    
    protected $table = 'header_top';
    
    protected $fillable = [
        'badge_text',
        'message',
        'link',
        'link_text',
        'language',
        'is_active',
        'display_location',
        'duration',
        'ordering',
        'start_date',
        'end_date',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];
    
    /**
     * Insert new header top item
     */
    public static function insertItem($params)
    {
        $id = 0;
        if (!empty($params)) {
            $model = new HeaderTop();
            foreach ($params as $key => $value) {
                $model->{$key} = $value;
            }
            $model->save();
            $id = $model->id;
        }
        return $id;
    }
    
    /**
     * Update header top item
     */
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
    
    /**
     * Get active header top for language
     * @deprecated Use getActiveForRoute instead
     */
    public static function getActive($language = 'vi')
    {
        return self::getActiveForRoute($language);
    }
    
    /**
     * Get active header top items for language and route
     * Returns collection if multiple items, single item if one, null if none
     */
    public static function getActiveForRoute($language = 'vi', $route = null)
    {
        $now = now();
        $route = $route ?? request()->path();
        // Normalize route: remove leading slash and check
        $route = ltrim($route, '/');
        $isUserRoute = str_starts_with($route, 'user');
        
        $query = self::where('language', $language)
            ->where('is_active', true)
            ->where(function($query) use ($now) {
                $query->whereNull('start_date')
                      ->orWhere('start_date', '<=', $now);
            })
            ->where(function($query) use ($now) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', $now);
            });
        
        // Filter by display_location
        if ($isUserRoute) {
            // Chỉ lấy các item có display_location = 'all' hoặc 'user'
            $query->whereIn('display_location', ['all', 'user']);
        } else {
            // Chỉ lấy các item có display_location = 'all' hoặc 'main'
            $query->whereIn('display_location', ['all', 'main']);
        }
        
        $items = $query->orderBy('ordering', 'asc')
            ->orderBy('id', 'desc')
            ->get();
        
        // Return single item if only one, collection if multiple
        if ($items->count() === 0) {
            return null;
        } elseif ($items->count() === 1) {
            return $items->first();
        } else {
            return $items;
        }
    }
}

