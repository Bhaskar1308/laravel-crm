<?php

namespace Webkul\TaskManagement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class TaskComment extends Model
{
    protected $fillable = [
        'task_id',
        'user_id',
        'type',
        'comment',
        'is_deleted',
    ];

    protected $casts = [
        'is_deleted' => 'boolean',
    ];

    const TYPE_INTERNAL = 'internal';
    const TYPE_GROUP    = 'group';

    const TYPES = [
        self::TYPE_INTERNAL,
        self::TYPE_GROUP,
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isInternal(): bool
    {
        return $this->type === self::TYPE_INTERNAL;
    }

    public function isGroupComment(): bool
    {
        return $this->type === self::TYPE_GROUP;
    }

    public function softDelete(): bool
    {
        return $this->update(['is_deleted' => true]);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_deleted', false);
    }

    public function scopeInternal($query)
    {
        return $query->where('type', self::TYPE_INTERNAL);
    }

    public function scopeGroup($query)
    {
        return $query->where('type', self::TYPE_GROUP);
    }

    public function scopeForTask($query, int $taskId)
    {
        return $query->where('task_id', $taskId);
    }
}