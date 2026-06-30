<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'course_id',
        'course_code',
        'crm_order_id',
        'access_starts_at',
        'access_ends_at',
        'status',
    ];

    protected $casts = [
        'access_starts_at' => 'datetime',
        'access_ends_at' => 'datetime',
    ];

    /**
     * Get the customer that is enrolled.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the course.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
