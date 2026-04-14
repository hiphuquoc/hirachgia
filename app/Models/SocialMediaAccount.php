<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class SocialMediaAccount extends Model
{
    use HasFactory;

    protected $table = 'social_media_accounts';
    
    protected $fillable = [
        'name',
        'platform',
        'account_id',
        'account_name',
        'access_token',
        'refresh_token',
        'credentials',
        'token_expires_at',
        'is_active',
        'settings',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'credentials' => 'array',
        'settings' => 'array',
        'token_expires_at' => 'datetime',
    ];

    protected $hidden = [
        'access_token',
        'refresh_token',
    ];

    /**
     * Quan hệ với posts
     */
    public function posts(): HasMany
    {
        return $this->hasMany(SocialMediaPost::class, 'social_media_account_id');
    }

    /**
     * Quan hệ với workflow accounts
     */
    public function workflowAccounts(): HasMany
    {
        return $this->hasMany(BlogRewriteWorkflowAccount::class, 'social_media_account_id');
    }

    /**
     * Lấy access token (decrypted)
     */
    public function getAccessTokenAttribute($value)
    {
        return $value ? Crypt::decryptString($value) : null;
    }

    /**
     * Set access token (encrypted)
     */
    public function setAccessTokenAttribute($value)
    {
        $this->attributes['access_token'] = $value ? Crypt::encryptString($value) : null;
    }

    /**
     * Lấy refresh token (decrypted)
     */
    public function getRefreshTokenAttribute($value)
    {
        return $value ? Crypt::decryptString($value) : null;
    }

    /**
     * Set refresh token (encrypted)
     */
    public function setRefreshTokenAttribute($value)
    {
        $this->attributes['refresh_token'] = $value ? Crypt::encryptString($value) : null;
    }

    /**
     * Kiểm tra token có hết hạn không
     */
    public function isTokenExpired(): bool
    {
        if (!$this->token_expires_at) {
            return false; // Không có thời gian hết hạn
        }
        return $this->token_expires_at->isPast();
    }

    /**
     * Lấy accounts đang active theo platform
     */
    public static function getActiveByPlatform(string $platform)
    {
        return self::where('platform', $platform)
            ->where('is_active', true)
            ->get();
    }

    /**
     * Insert account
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
     * Update account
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

