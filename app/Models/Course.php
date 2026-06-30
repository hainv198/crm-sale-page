<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'slug',
        'product_type',
        'description',
        'price',
        'sale_price',
        'status',
        'thumbnail',
        'zalo_group_url',
        'support_phone',
        'thank_you_title',
        'thank_you_pending_message',
        'thank_you_success_message',
        'short_description',
        'benefits',
        'is_affiliate_enabled',
        'difficulty_level',
        'is_public',
        'allow_qa',
        'landing_page_id',
        'external_landing_page_url',
        'zoom_url',
        'getresponse_sequence_id',
        'webhook_mapping_keywords',
        'affiliate_commission_type',
        'affiliate_commission_value',
        'show_on_web',
        'is_scheduled',
        'intro_video_url',
        'pricing_model',
        'category',
    ];

    /**
     * Get the options/tiers for the course.
     */
    public function options(): HasMany
    {
        return $this->hasMany(CourseOption::class);
    }

    /**
     * Get the default landing page linked to the course.
     */
    public function landingPage()
    {
        return $this->belongsTo(LandingPage::class, 'landing_page_id');
    }

    /**
     * Get the landing pages that promote this course.
     */
    public function landingPages(): HasMany
    {
        return $this->hasMany(LandingPage::class);
    }

    /**
     * Get the orders for the course.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the email triggers for the course.
     */
    public function emailTriggers(): HasMany
    {
        return $this->hasMany(CourseEmailTrigger::class);
    }

    /**
     * Get the modules of the course.
     */
    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class)->orderBy('sort_order', 'asc');
    }

    /**
     * Get all lessons in the course, across its modules.
     */
    public function lessons(): HasManyThrough
    {
        return $this->hasManyThrough(CourseLesson::class, CourseModule::class, 'course_id', 'module_id');
    }

    /**
     * Get the enrollments for the course.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the certificates issued for the course.
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }
}
