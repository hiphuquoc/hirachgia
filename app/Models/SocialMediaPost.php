<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialMediaPost extends Model
{
    use HasFactory;

    protected $table = 'social_media_posts';
    
    protected $fillable = [
        'blog_id',
        'social_media_account_id',
        'blog_rewrite_workflow_id',
        'platform',
        'original_content',
        'rewritten_content',
        'post_content',
        'image_url',
        'post_id_on_platform',
        'post_url',
        'status',
        'error_message',
        'scheduled_at',
        'published_at',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'scheduled_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    /**
     * Quan hệ với blog
     */
    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class, 'blog_id');
    }

    /**
     * Quan hệ với social media account
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(SocialMediaAccount::class, 'social_media_account_id');
    }

    /**
     * Quan hệ với workflow
     */
    public function workflow(): BelongsTo
    {
        return $this->belongsTo(BlogRewriteWorkflow::class, 'blog_rewrite_workflow_id');
    }

    /**
     * Insert post
     */
    public static function insertItem(array $params): int
    {
        $model = new self();
        foreach ($params as $key => $value) {
            if (in_array($key, $model->fillable)) {
                $model->{$key} = $value;
            }
        }
        $model->save();
        return $model->id;
    }

    /**
     * Update post
     */
    public static function updateItem(int $id, array $params): bool
    {
        $model = self::find($id);
        if (!$model) {
            return false;
        }
        
        foreach ($params as $key => $value) {
            if (in_array($key, $model->fillable)) {
                $model->{$key} = $value;
            }
        }
        
        return $model->save();
    }
}

