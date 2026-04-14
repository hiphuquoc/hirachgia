<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogRewriteExecution extends Model
{
    use HasFactory;

    protected $table = 'blog_rewrite_executions';
    
    protected $fillable = [
        'blog_rewrite_workflow_id',
        'status',
        'blogs_processed',
        'blogs_rewritten',
        'images_generated',
        'posts_created',
        'posts_published',
        'posts_failed',
        'logs',
        'error_message',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'logs' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Quan hệ với workflow
     */
    public function workflow(): BelongsTo
    {
        return $this->belongsTo(BlogRewriteWorkflow::class, 'blog_rewrite_workflow_id');
    }

    /**
     * Tạo execution mới
     */
    public static function createExecution(int $workflowId): self
    {
        return self::create([
            'blog_rewrite_workflow_id' => $workflowId,
            'status' => 'pending',
            'started_at' => now(),
        ]);
    }

    /**
     * Cập nhật status
     */
    public function updateStatus(string $status, ?string $errorMessage = null): void
    {
        $this->status = $status;
        if ($errorMessage) {
            $this->error_message = $errorMessage;
        }
        if ($status === 'completed' || $status === 'failed') {
            $this->completed_at = now();
        }
        $this->save();
    }

    /**
     * Thêm log
     */
    public function addLog(string $message, string $level = 'info'): void
    {
        $logs = $this->logs ?? [];
        $logs[] = [
            'timestamp' => now()->toDateTimeString(),
            'level' => $level,
            'message' => $message,
        ];
        $this->logs = $logs;
        $this->save();
    }
}

