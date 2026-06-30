<?php

namespace App\Console\Commands;

use App\Jobs\SendCampaignEmailJob;
use App\Models\Customer;
use App\Models\EmailCampaign;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendScheduledCampaigns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-scheduled-campaigns';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Finds scheduled email campaigns that are due and dispatches their emails';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for scheduled email campaigns...');

        $campaigns = EmailCampaign::where('status', 'scheduled')
            ->where('scheduled_at', '<=', now())
            ->get();

        if ($campaigns->isEmpty()) {
            $this->info('No due campaigns found.');
            return;
        }

        foreach ($campaigns as $campaign) {
            $this->info("Processing campaign: {$campaign->name} (ID: {$campaign->id})");
            
            // 1. Prevent double sending by setting status to sending
            $campaign->update(['status' => 'sending']);

            try {
                $filters = $campaign->target_filters ?? [];
                
                // 2. Query target customers
                $query = Customer::query();

                // If filters are specified, filter customers
                if (!empty($filters['course_ids']) || !empty($filters['landing_page_ids']) || (!empty($filters['payment_status']) && $filters['payment_status'] !== 'all')) {
                    $query->where(function ($primaryQuery) use ($filters) {
                        $primaryQuery->whereHas('orders', function ($q) use ($filters) {
                            if (!empty($filters['course_ids'])) {
                                $q->whereIn('course_id', $filters['course_ids']);
                            }
                            if (!empty($filters['landing_page_ids'])) {
                                $q->whereIn('landing_page_id', $filters['landing_page_ids']);
                            }
                            if (!empty($filters['payment_status']) && $filters['payment_status'] !== 'all') {
                                $status = $filters['payment_status'] === 'unpaid' ? 'pending' : $filters['payment_status'];
                                $q->where('payment_status', $status);
                            }
                        });

                        // Fallback: also match via enrollments if no landing page and no payment filters are specified,
                        // so manually enrolled students are successfully targeted!
                        if (empty($filters['landing_page_ids']) && (!isset($filters['payment_status']) || $filters['payment_status'] === 'all')) {
                            if (!empty($filters['course_ids'])) {
                                $primaryQuery->orWhereHas('enrollments', function ($q) use ($filters) {
                                    $q->whereIn('course_id', $filters['course_ids']);
                                });
                            }
                        }
                    });
                }

                $customers = $query->get();
                $totalSent = 0;

                foreach ($customers as $customer) {
                    if (empty($customer->email)) {
                        continue;
                    }

                    // 3. Find matching order for placeholder personalization
                    $order = $customer->orders()
                        ->when(!empty($filters['course_ids']), function ($q) use ($filters) {
                            $q->whereIn('course_id', $filters['course_ids']);
                        })
                        ->when(!empty($filters['landing_page_ids']), function ($q) use ($filters) {
                            $q->whereIn('landing_page_id', $filters['landing_page_ids']);
                        })
                        ->when(!empty($filters['payment_status']) && $filters['payment_status'] !== 'all', function ($q) use ($filters) {
                            $status = $filters['payment_status'] === 'unpaid' ? 'pending' : $filters['payment_status'];
                            $q->where('payment_status', $status);
                        })
                        ->latest()
                        ->first();

                    // 4. Dispatch sending job
                    SendCampaignEmailJob::dispatch(
                        $customer->email,
                        $customer->name,
                        $campaign->subject,
                        $campaign->body_html,
                        ["Campaign-ID-{$campaign->id}"],
                        $customer->id,
                        $order ? $order->id : null,
                        $campaign->id
                    );

                    $totalSent++;
                }

                // 5. Update campaign status to sent
                $campaign->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                    'total_sent' => $totalSent,
                ]);

                $this->info("Campaign ID {$campaign->id} processed. Dispatched {$totalSent} emails.");

            } catch (\Exception $e) {
                Log::error("Failed to send scheduled campaign ID {$campaign->id}: " . $e->getMessage());
                $campaign->update(['status' => 'failed']);
                $this->error("Campaign ID {$campaign->id} failed: " . $e->getMessage());
            }
        }
    }
}
