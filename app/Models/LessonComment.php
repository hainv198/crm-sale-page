<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LessonComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'customer_id',
        'user_id',
        'parent_id',
        'content',
    ];

    /**
     * Get the lesson that the comment belongs to.
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(CourseLesson::class, 'lesson_id');
    }

    /**
     * Get the student who wrote the comment.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the admin/instructor who wrote the comment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the parent comment (if it is a reply).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(LessonComment::class, 'parent_id');
    }

    /**
     * Get the child replies to this comment.
     */
    public function replies(): HasMany
    {
        return $this->hasMany(LessonComment::class, 'parent_id')->orderBy('created_at', 'asc');
    }

    /**
     * Check if the comment was written by an instructor/admin.
     */
    public function isInstructor(): bool
    {
        return !is_null($this->user_id);
    }

    /**
     * Get the author's display name.
     */
    public function getAuthorNameAttribute(): string
    {
        if ($this->isInstructor()) {
            return $this->user->name ?? 'Giảng viên';
        }
        return $this->customer->name ?? 'Học viên';
    }
}
