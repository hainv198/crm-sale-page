<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'name',
        'price',
        'sale_price',
        'description',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];

    /**
     * Get the course that owns the option.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the orders that selected this option.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
