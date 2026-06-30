<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Mail;
use App\Mail\BrevoTransport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Dynamic configurations override from DB settings table
        try {
            if (Schema::hasTable('settings')) {
                $dbSettings = cache()->rememberForever('system_settings', function () {
                    return \App\Models\Setting::all()->pluck('value', 'key');
                });
                
                // Mail override
                if (!empty($dbSettings['brevo_api_key'])) {
                    config([
                        'mail.mailers.brevo' => [
                            'transport' => 'brevo',
                            'api_key' => $dbSettings['brevo_api_key'],
                            'sender_email' => $dbSettings['brevo_sender_email'] ?? null,
                            'sender_name' => $dbSettings['brevo_sender_name'] ?? null,
                        ],
                        'mail.default' => 'brevo',
                    ]);

                    if (!empty($dbSettings['brevo_sender_email'])) {
                        config(['mail.from.address' => $dbSettings['brevo_sender_email']]);
                    }
                    if (!empty($dbSettings['brevo_sender_name'])) {
                        config(['mail.from.name' => $dbSettings['brevo_sender_name']]);
                    }
                }

                // Bank details override
                if (!empty($dbSettings['bank_id'])) {
                    config(['services.payment.bank_id' => $dbSettings['bank_id']]);
                }
                if (!empty($dbSettings['bank_account'])) {
                    config(['services.payment.bank_account' => $dbSettings['bank_account']]);
                }
                if (!empty($dbSettings['bank_account_name'])) {
                    config(['services.payment.bank_account_name' => $dbSettings['bank_account_name']]);
                }

                // SePay HMAC override
                if (!empty($dbSettings['sepay_webhook_secret'])) {
                    config(['services.payment.sepay_webhook_secret' => $dbSettings['sepay_webhook_secret']]);
                }

                // Chatbots configuration override
                if (isset($dbSettings['custom_chatbot_enabled'])) {
                    config(['services.custom_chatbot.enabled' => $dbSettings['custom_chatbot_enabled'] === '1']);
                }
                if (isset($dbSettings['dify_chatbot_enabled'])) {
                    config(['services.dify.enabled' => $dbSettings['dify_chatbot_enabled'] === '1']);
                }
                if (!empty($dbSettings['dify_chatbot_token'])) {
                    config(['services.dify.token' => $dbSettings['dify_chatbot_token']]);
                }
                if (!empty($dbSettings['dify_chatbot_id'])) {
                    config(['services.dify.id' => $dbSettings['dify_chatbot_id']]);
                }
            }
        } catch (\Exception $e) {
            // Fail silently during initial setup/migration if db is not ready
        }

        // 2. Register custom Brevo Mail driver
        Mail::extend('brevo', function (array $config) {
            return new BrevoTransport(
                $config['api_key'] ?? env('BREVO_API_KEY'),
                $config['sender_email'] ?? env('BREVO_SENDER_EMAIL'),
                $config['sender_name'] ?? env('BREVO_SENDER_NAME')
            );
        });
    }
}
