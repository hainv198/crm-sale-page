<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseEmailTrigger extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'trigger_type',
        'email_subject',
        'email_body_html',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the course that owns the trigger.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
