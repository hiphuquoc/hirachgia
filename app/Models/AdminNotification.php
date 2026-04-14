<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminNotification extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'title',
        'content',
        'status',
        'reference_id',
        'reference_type',
        'user_id',
        'admin_id',
        'admin_notes',
        'processed_at',
        'priority',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'priority' => 'integer',
    ];

    // Notification types
    const TYPE_COMPANY_OWNERSHIP_VERIFICATION = 'company_ownership_verification';
    const TYPE_POST_APPROVAL = 'post_approval';
    const TYPE_POST_REJECTION = 'post_rejection';
    const TYPE_OTHER = 'other';

    // Statuses
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_READ = 'read';

    /**
     * Relationship với User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship với Admin
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Scope: Lấy thông báo pending
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope: Lấy thông báo theo type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Tạo thông báo mới
     */
    public static function createNotification($type, $title, $content = null, $referenceType = null, $referenceId = null, $userId = null, $priority = 0)
    {
        return self::create([
            'type' => $type,
            'title' => $title,
            'content' => $content,
            'status' => self::STATUS_PENDING,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'user_id' => $userId,
            'priority' => $priority,
        ]);
    }

    /**
     * Đánh dấu đã đọc
     */
    public function markAsRead($adminId = null)
    {
        $this->update([
            'status' => self::STATUS_READ,
            'admin_id' => $adminId ?? auth()->id(),
            'processed_at' => now(),
        ]);
    }

    /**
     * Duyệt thông báo
     */
    public function approve($adminId, $notes = null)
    {
        $this->update([
            'status' => self::STATUS_APPROVED,
            'admin_id' => $adminId,
            'admin_notes' => $notes,
            'processed_at' => now(),
        ]);
    }

    /**
     * Từ chối thông báo
     */
    public function reject($adminId, $notes = null)
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'admin_id' => $adminId,
            'admin_notes' => $notes,
            'processed_at' => now(),
        ]);
    }
}
