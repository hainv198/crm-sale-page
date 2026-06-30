<?php

namespace App\Mail;

use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\MessageConverter;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoTransport extends AbstractTransport
{
    protected $apiKey;
    protected $senderEmail;
    protected $senderName;

    public function __construct($apiKey, $senderEmail, $senderName)
    {
        parent::__construct();
        $this->apiKey = $apiKey;
        $this->senderEmail = $senderEmail;
        $this->senderName = $senderName;
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());
        
        $to = [];
        foreach ($email->getTo() as $address) {
            $to[] = [
                'email' => $address->getAddress(),
                'name' => $address->getName() ?: null,
            ];
        }

        // Get HTML/Text content
        $html = $email->getHtmlBody();
        $text = $email->getTextBody();

        $payload = [
            'sender' => [
                'email' => $this->senderEmail ?: ($email->getFrom()[0]->getAddress() ?? config('mail.from.address')),
                'name' => $this->senderName ?: ($email->getFrom()[0]->getName() ?? config('mail.from.name')),
            ],
            'to' => $to,
            'subject' => $email->getSubject(),
        ];

        if ($html !== null) {
            $payload['htmlContent'] = $html;
        }
        if ($text !== null) {
            $payload['textContent'] = $text;
        }

        // Send via HTTP API
        $response = Http::when(app()->environment('local', 'testing'), function ($h) {
            return $h->withoutVerifying();
        })->withHeaders([
            'api-key' => $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post('https://api.brevo.com/v3/smtp/email', $payload);

        if ($response->failed()) {
            Log::error('Brevo API Mail sending failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'payload' => $payload,
            ]);
            throw new \Exception('Failed to send email via Brevo API: ' . $response->body());
        }
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}
