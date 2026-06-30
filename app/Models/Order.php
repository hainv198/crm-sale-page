<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'customer_id',
        'course_id',
        'course_option_id',
        'landing_page_id',
        'offer_id',
        'product_type',
        'checkout_type',
        'amount',
        'discount_amount',
        'final_amount',
        'status',
        'payment_status',
        'payment_method',
        'payment_content',
        'transaction_id',
        'source',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'affiliate_id',
        'metadata',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'metadata' => 'array',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($order) {
            if (in_array($order->status, ['paid', 'success'])) {
                \App\Services\EnrollmentService::enroll($order->customer_id, $order->course_id, $order->order_code, $order->id);
            }
        });
    }

    /**
     * Get the customer that placed the order.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the course purchased in the order.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the selected course option.
     */
    public function courseOption(): BelongsTo
    {
        return $this->belongsTo(CourseOption::class);
    }

    /**
     * Get the landing page where the order was placed.
     */
    public function landingPage(): BelongsTo
    {
        return $this->belongsTo(LandingPage::class);
    }

    /**
     * Get the transactions for the order.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }
}
