<?php

namespace App\Http\Controllers;

use App\Models\EmailCampaign;
use App\Models\EmailLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BrevoWebhookController extends Controller
{
    /**
     * Handle incoming Brevo webhook events.
     */
    public function handle(Request $request)
    {
        // Verify Brevo webhook secret token if configured
        $configuredToken = env('BREVO_WEBHOOK_TOKEN');
        if (!empty($configuredToken)) {
            $token = $request->query('token') ?? $request->header('X-Webhook-Token');
            if ($token !== $configuredToken) {
                \Illuminate\Support\Facades\Log::warning('Brevo Webhook: Unauthorized access attempt with invalid token');
                return response()->json(['success' => false, 'message' => 'Unauthorized: Invalid token'], 401);
            }
        }

        $payload = $request->all();
        Log::info('Brevo Webhook payload received:', $payload);

        // Brevo sends event data either directly in the payload or inside a JSON array
        $event = $payload['event'] ?? null;
        $email = $payload['email'] ?? null;
        $messageId = $payload['message-id'] ?? $payload['messageId'] ?? null;

        if (!$messageId) {
            return response()->json(['success' => false, 'message' => 'No message-id found'], 400);
        }

        // Find the matching email log
        $logRecord = EmailLog::where('message_id', $messageId)->latest()->first();

        if (!$logRecord) {
            // If not found by message_id, check by email and subject/template if possible, but message_id is primary
            Log::warning("Email log not found for message_id: {$messageId}");
            return response()->json(['success' => false, 'message' => 'Log record not found'], 404);
        }

        // Standardize event name to log status
        $status = $this->mapEventToStatus($event);

        if ($status) {
            // Update log status, only upgrade status in the funnel (e.g. opened shouldn't revert back to delivered)
            $currentStatusRank = $this->getStatusRank($logRecord->status);
            $newStatusRank = $this->getStatusRank($status);

            if ($newStatusRank > $currentStatusRank) {
                $logRecord->update([
                    'status' => $status,
                    'updated_at' => now(),
                ]);
            }
        }

        // Handle unsubscribed customer status
        if (in_array($event, ['unsubscribe', 'unsubscribed'])) {
            $customer = $logRecord->customer;
            if ($customer) {
                $customer->update([
                    'status' => 'unsubscribed',
                    'note' => trim($customer->note . "\n[System] Unsubscribed via Brevo email link.")
                ]);
            }
        }

        // If this log is associated with a campaign, recalculate campaign metrics
        if ($logRecord->campaign_id) {
            $campaign = EmailCampaign::find($logRecord->campaign_id);
            if ($campaign) {
                $this->updateCampaignStats($campaign);
            }
        }

        return response()->json(['success' => true]);
    }

    /**
     * Map Brevo event names to our email log statuses.
     */
    protected function mapEventToStatus(?string $event): ?string
    {
        if (!$event) {
            return null;
        }

        $event = strtolower($event);

        switch ($event) {
            case 'request':
                return 'sent';
            case 'delivered':
                return 'delivered';
            case 'opened':
                return 'opened';
            case 'click':
            case 'clicked':
                return 'clicked';
            case 'unsubscribe':
            case 'unsubscribed':
                return 'unsubscribed';
            case 'hard_bounce':
            case 'soft_bounce':
            case 'blocked':
            case 'invalid_email':
            case 'bounced':
                return 'bounced';
            default:
                return $event; // Fallback to raw event name
        }
    }

    /**
     * Helper to rank statuses to prevent downgrading (e.g. clicking then opening again shouldn't downgrade clicked to opened).
     */
    protected function getStatusRank(string $status): int
    {
        $ranks = [
            'failed' => -1,
            'sent' => 0,
            'delivered' => 1,
            'opened' => 2,
            'clicked' => 3,
            'unsubscribed' => 4,
            'bounced' => 5,
        ];

        return $ranks[$status] ?? 0;
    }

    /**
     * Recalculate campaign statistics based on email logs.
     */
    public function updateCampaignStats(EmailCampaign $campaign): void
    {
        $logs = EmailLog::where('campaign_id', $campaign->id);

        $campaign->update([
            'total_delivered' => (clone $logs)->whereIn('status', ['delivered', 'opened', 'clicked', 'unsubscribed'])->count(),
            'total_opened' => (clone $logs)->whereIn('status', ['opened', 'clicked'])->count(),
            'total_clicked' => (clone $logs)->where('status', 'clicked')->count(),
            'total_unsubscribed' => (clone $logs)->where('status', 'unsubscribed')->count(),
            'total_bounced' => (clone $logs)->where('status', 'bounced')->count(),
        ]);
    }
}
