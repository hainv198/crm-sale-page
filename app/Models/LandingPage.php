<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LandingPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'offer_id',
        'title',
        'slug',
        'status',
        'render_type',
        'head_code',
        'html_content',
        'custom_css',
        'custom_js',
        'body_end_code',
        'cta_label',
        'cta_action_type',
        'product_type',
        'checkout_type',
        'is_course_checkout',
        'seo_title',
        'seo_description',
        'thumbnail',
        'tracking_codes',
        'settings',
        'published_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_course_checkout' => 'boolean',
        'published_at' => 'datetime',
        'settings' => 'array', // automatically casts settings json/text to array
    ];

    /**
     * Get the course that owns the landing page.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the visits for the landing page.
     */
    public function visits(): HasMany
    {
        return $this->hasMany(LandingPageVisit::class);
    }

    /**
     * Get the orders for the landing page.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
