<?php

namespace App\Jobs;

use App\Models\EmailLog;
use App\Services\BrevoService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendCampaignEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $toEmail;
    public $toName;
    public $subject;
    public $htmlContent;
    public $tags;
    public $customerId;
    public $orderId;
    public $campaignId;
    public $templateKey;

    /**
     * Create a new job instance.
     */
    public function __construct(
        string $toEmail,
        ?string $toName,
        string $subject,
        string $htmlContent,
        array $tags = [],
        ?int $customerId = null,
        ?int $orderId = null,
        ?int $campaignId = null,
        ?string $templateKey = null
    ) {
        $this->toEmail = $toEmail;
        $this->toName = $toName;
        $this->subject = $subject;
        $this->htmlContent = $htmlContent;
        $this->tags = $tags;
        $this->customerId = $customerId;
        $this->orderId = $orderId;
        $this->campaignId = $campaignId;
        $this->templateKey = $templateKey;
    }

    /**
     * Execute the job.
     */
    public function handle(BrevoService $brevoService): void
    {
        $customer = $this->customerId ? \App\Models\Customer::find($this->customerId) : null;
        $order = $this->orderId ? \App\Models\Order::with(['course', 'landingPage'])->find($this->orderId) : null;

        $placeholderData = [
            'ho_ten' => $this->toName ?: '',
            'customer_name' => $this->toName ?: '',
            'so_dien_thoai' => $customer ? $customer->phone : '',
            'customer_phone' => $customer ? $customer->phone : '',
            'zalo_group_url' => '',
            'zoom_instructions' => '',
            'vietqr_url' => '',
            'ma_qr_vietqr' => '',
            'course_name' => '',
            'ten_khoa_hoc' => '',
            'amount' => '',
            'link_sso' => '',
            'sso_login_url' => '',
        ];

        if ($customer) {
            $ssoToken = \Illuminate\Support\Str::random(40);
            $customer->update([
                'sso_token' => $ssoToken,
                'sso_token_expires_at' => now()->addDays(7),
            ]);
            $ssoUrl = route('sso.login', ['token' => $ssoToken]);
            $placeholderData['link_sso'] = $ssoUrl;
            $placeholderData['sso_login_url'] = $ssoUrl;
        }

        if ($order) {
            $placeholderData['course_name'] = $order->course?->name ?? '';
            $placeholderData['ten_khoa_hoc'] = $order->course?->name ?? '';
            $placeholderData['amount'] = $order->final_amount;
            
            $zaloUrl = $order->course?->zalo_group_url ?? '';
            $supportPhone = $order->course?->support_phone ?? '';
            if ($order->landingPage && is_array($order->landingPage->settings)) {
                $zaloUrl = $order->landingPage->settings['zalo_group_url'] ?? $zaloUrl;
                $supportPhone = $order->landingPage->settings['support_phone'] ?? $supportPhone;
            }
            $placeholderData['zalo_group_url'] = $zaloUrl;
            $placeholderData['support_phone'] = $supportPhone;

            // Generate VietQR URL
            $bankId = config('services.payment.bank_id', 'MB');
            $bankAccount = config('services.payment.bank_account', '');
            $bankAccountName = config('services.payment.bank_account_name', '');
            $amount = (int) $order->final_amount;
            $memo = $order->payment_content;
            $qrTemplate = 'compact2';
            $vietQrUrl = "https://img.vietqr.io/image/{$bankId}-{$bankAccount}-{$qrTemplate}.png?amount={$amount}&addInfo=" . urlencode($memo) . "&accountName=" . urlencode($bankAccountName);
            
            $placeholderData['vietqr_url'] = $vietQrUrl;
            $placeholderData['ma_qr_vietqr'] = $vietQrUrl;
        } elseif ($customer) {
            // Find the most recent active enrollment for this customer to populate course details
            $enrollment = \App\Models\Enrollment::where('customer_id', $customer->id)
                ->where('status', 'active')
                ->with('course')
                ->latest()
                ->first();
            if ($enrollment && $enrollment->course) {
                $placeholderData['course_name'] = $enrollment->course->name;
                $placeholderData['ten_khoa_hoc'] = $enrollment->course->name;
                $placeholderData['zalo_group_url'] = $enrollment->course->zalo_group_url ?? '';
                $placeholderData['support_phone'] = $enrollment->course->support_phone ?? '';
            }
        }

        // Replace in Subject and HTML Body
        $subjectResolved = BrevoService::replacePlaceholders($this->subject, $placeholderData);
        $htmlResolved = BrevoService::replacePlaceholders($this->htmlContent, $placeholderData);

        // Call Brevo Service
        $result = $brevoService->sendEmail(
            $this->toEmail,
            $this->toName,
            $subjectResolved,
            $htmlResolved,
            $this->tags
        );

        if ($result['success']) {
            EmailLog::create([
                'campaign_id' => $this->campaignId,
                'message_id' => $result['message_id'],
                'customer_id' => $this->customerId,
                'order_id' => $this->orderId,
                'email' => $this->toEmail,
                'subject' => $subjectResolved,
                'template_key' => $this->templateKey,
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } else {
            EmailLog::create([
                'campaign_id' => $this->campaignId,
                'customer_id' => $this->customerId,
                'order_id' => $this->orderId,
                'email' => $this->toEmail,
                'subject' => $subjectResolved,
                'template_key' => $this->templateKey,
                'status' => 'failed',
                'error_message' => $result['error'] ?? 'Unknown error',
                'sent_at' => now(),
            ]);
        }
    }
}
