<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class SystemNotification extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'title',
        'content',
        'link',
        'link_text',
        'icon',
        'image',
        'target_users',
        'start_date',
        'end_date',
        'is_active',
        'priority',
        'created_by',
    ];

    protected $casts = [
        'target_users' => 'array',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'priority' => 'integer',
    ];

    /**
     * Scope: Lấy thông báo đang active và trong thời gian hiển thị
     */
    public function scopeActive($query)
    {
        $now = Carbon::now();
        return $query->where('is_active', true)
            ->where(function($q) use ($now) {
                $q->whereNull('start_date')
                  ->orWhere('start_date', '<=', $now);
            })
            ->where(function($q) use ($now) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', $now);
            });
    }

    /**
     * Scope: Lấy thông báo cho user cụ thể
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where(function($q) use ($userId) {
            $q->whereNull('target_users')
              ->orWhereJsonContains('target_users', $userId);
        });
    }

    /**
     * Kiểm tra user đã đọc chưa
     */
    public function isReadByUser($userId)
    {
        return $this->reads()->where('user_id', $userId)->exists();
    }

    /**
     * Đánh dấu đã đọc
     */
    public function markAsRead($userId)
    {
        return $this->reads()->firstOrCreate(
            ['user_id' => $userId],
            ['read_at' => Carbon::now()]
        );
    }

    /**
     * Relationship với UserNotificationRead
     */
    public function reads()
    {
        return $this->hasMany(UserNotificationRead::class, 'notification_id');
    }

    /**
     * Lấy thông báo chưa đọc cho user
     */
    public static function getUnreadForUser($userId)
    {
        $readIds = UserNotificationRead::where('user_id', $userId)
            ->pluck('notification_id')
            ->toArray();

        return static::active()
            ->forUser($userId)
            ->whereNotIn('id', $readIds)
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}

