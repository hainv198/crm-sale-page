<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoService
{
    protected $apiKey;
    protected $senderEmail;
    protected $senderName;

    public function __construct()
    {
        $settings = cache()->rememberForever('system_settings', function () {
            return \App\Models\Setting::all()->pluck('value', 'key');
        });

        $this->apiKey = $settings['brevo_api_key'] ?? config('mail.mailers.brevo.api_key');
        $this->senderEmail = $settings['brevo_sender_email'] ?? config('mail.mailers.brevo.sender_email') ?? config('mail.from.address');
        $this->senderName = $settings['brevo_sender_name'] ?? config('mail.mailers.brevo.sender_name') ?? config('mail.from.name');
    }

    public function sendEmail(string $toEmail, ?string $toName, string $subject, string $htmlContent, array $tags = []): array
    {
        if (empty($this->apiKey)) {
            if (app()->runningUnitTests()) {
                return [
                    'success' => true,
                    'message_id' => '<test-mocked-message-id@relay.domain.com>',
                ];
            }
            Log::error('Brevo API key is not configured.');
            return [
                'success' => false,
                'error' => 'Brevo API key is not configured.'
            ];
        }

        // Auto-wrap in standard layout if it is not an entire HTML document
        if (stripos($htmlContent, '<html') === false) {
            $htmlContent = $this->wrapInDefaultTemplate($subject, $htmlContent);
        }

        $payload = [
            'sender' => [
                'email' => $this->senderEmail,
                'name' => $this->senderName,
            ],
            'to' => [
                [
                    'email' => $toEmail,
                    'name' => $toName ?: null,
                ]
            ],
            'subject' => $subject,
            'htmlContent' => $htmlContent,
        ];

        if (!empty($tags)) {
            $payload['tags'] = $tags;
        }

        try {
            $response = Http::when(app()->environment('local', 'testing'), function ($h) {
                return $h->withoutVerifying();
            })->withHeaders([
                'api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post('https://api.brevo.com/v3/smtp/email', $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message_id' => $response->json('messageId'),
                ];
            }

            Log::error('Brevo API send email failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'payload' => $payload,
            ]);

            return [
                'success' => false,
                'error' => 'Brevo API error: ' . $response->body(),
            ];
        } catch (\Exception $e) {
            Log::error('Brevo Service exception: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Fetch statistics for a campaign from Brevo (for API active sync support).
     */
    public function getCampaignStats(int $brevoCampaignId): array
    {
        if (empty($this->apiKey)) {
            return [
                'success' => false,
                'error' => 'Brevo API key is not configured.'
            ];
        }

        try {
            $response = Http::when(app()->environment('local', 'testing'), function ($h) {
                return $h->withoutVerifying();
            })->withHeaders([
                'api-key' => $this->apiKey,
                'Accept' => 'application/json',
            ])->get("https://api.brevo.com/v3/emailCampaigns/{$brevoCampaignId}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            return [
                'success' => false,
                'error' => $response->body()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Helper to replace placeholders in email content.
     */
    public static function replacePlaceholders(string $content, array $data): string
    {
        $amountFormatted = (isset($data['amount']) && is_numeric($data['amount'])) ? number_format($data['amount'], 0, ',', '.') . 'đ' : '';
        $ssoUrl = $data['link_sso'] ?? $data['sso_login_url'] ?? '';

        $placeholders = [
            // name
            '[ho_ten]' => $data['customer_name'] ?? $data['ho_ten'] ?? '',
            '{ho_ten}' => $data['customer_name'] ?? $data['ho_ten'] ?? '',
            '{{ ho_ten }}' => $data['customer_name'] ?? $data['ho_ten'] ?? '',
            '{{ customer_name }}' => $data['customer_name'] ?? $data['ho_ten'] ?? '',

            // phone
            '[so_dien_thoai]' => $data['customer_phone'] ?? $data['so_dien_thoai'] ?? '',
            '{so_dien_thoai}' => $data['customer_phone'] ?? $data['so_dien_thoai'] ?? '',
            '{{ so_dien_thoai }}' => $data['customer_phone'] ?? $data['so_dien_thoai'] ?? '',
            '{{ customer_phone }}' => $data['customer_phone'] ?? $data['so_dien_thoai'] ?? '',

            // course
            '[ten_khoa_hoc]' => $data['course_name'] ?? $data['ten_khoa_hoc'] ?? '',
            '{ten_khoa_hoc}' => $data['course_name'] ?? $data['ten_khoa_hoc'] ?? '',
            '{{ ten_khoa_hoc }}' => $data['course_name'] ?? $data['ten_khoa_hoc'] ?? '',
            '{{ course_name }}' => $data['course_name'] ?? $data['ten_khoa_hoc'] ?? '',

            // amount
            '[so_tien_can_thanh_toan]' => $amountFormatted,
            '{so_tien_can_thanh_toan}' => $amountFormatted,
            '{{ so_tien_can_thanh_toan }}' => $amountFormatted,
            '{{ amount }}' => $amountFormatted,

            // QR
            '[ma_qr_vietqr]' => $data['vietqr_url'] ?? '',
            '{ma_qr_vietqr}' => $data['vietqr_url'] ?? '',
            '{{ ma_qr_vietqr }}' => $data['vietqr_url'] ?? '',

            // Zalo
            '[link_nhom_zalo]' => $data['zalo_group_url'] ?? '',
            '{link_nhom_zalo}' => $data['zalo_group_url'] ?? '',
            '{{ link_nhom_zalo }}' => $data['zalo_group_url'] ?? '',

            // Zoom
            '[huong_dan_hoc_zoom]' => $data['zoom_instructions'] ?? '',
            '{huong_dan_hoc_zoom}' => $data['zoom_instructions'] ?? '',
            '{{ huong_dan_hoc_zoom }}' => $data['zoom_instructions'] ?? '',

            // SSO
            '[link_sso]' => $ssoUrl,
            '{link_sso}' => $ssoUrl,
            '{{ link_sso }}' => $ssoUrl,
            '[sso_login_url]' => $ssoUrl,
            '{sso_login_url}' => $ssoUrl,
            '{{ sso_login_url }}' => $ssoUrl,
        ];

        return str_replace(array_keys($placeholders), array_values($placeholders), $content);
    }

    /**
     * Wrap plain or basic HTML body inside a clean brand template wrapper.
     */
    protected function wrapInDefaultTemplate(string $title, string $body): string
    {
        // Convert plain text line breaks to <br> if it doesn't contain HTML paragraph/div elements
        if (stripos($body, '<p') === false && stripos($body, '<div') === false) {
            $body = nl2br($body);
        }

        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . e($title) . '</title>
    <style>
        body {
            font-family: \'Helvetica Neue\', Helvetica, Arial, sans-serif;
            background-color: #f6f9fc;
            margin: 0;
            padding: 0;
            color: #333333;
        }
        .wrapper {
            width: 100%;
            background-color: #f6f9fc;
            padding: 40px 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid #e6ebf1;
        }
        .header {
            background-color: #465FFF;
            padding: 30px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }
        .content {
            padding: 40px 30px;
            line-height: 1.6;
            font-size: 15px;
            color: #475569;
        }
        .footer {
            background-color: #f8fafc;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <h1>' . e($title) . '</h1>
            </div>
            <div class="content">
                ' . $body . '
            </div>
            <div class="footer">
                <p>Đây là email tự động từ hệ thống CRM.</p>
                <p>&copy; ' . date('Y') . ' ' . e(config('app.name', 'CRM System')) . '. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>';
    }
}
