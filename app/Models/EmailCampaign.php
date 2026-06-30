<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmailCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'subject',
        'body_html',
        'target_filters',
        'scheduled_at',
        'status',
        'sent_at',
        'total_sent',
        'total_delivered',
        'total_opened',
        'total_clicked',
        'total_unsubscribed',
        'total_bounced',
    ];

    protected $casts = [
        'target_filters' => 'array',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    /**
     * Get the logs for the campaign.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(EmailLog::class, 'campaign_id');
    }
}
