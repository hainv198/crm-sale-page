<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class OrderNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $order;
    public $templateKey;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order, string $templateKey)
    {
        $this->order = $order;
        $this->templateKey = $templateKey;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $order = $this->order;
        $course = $order->course;
        $landingPage = $order->landingPage ?? null;

        if ($course && $landingPage && is_array($landingPage->settings)) {
            $course->zalo_group_url = $landingPage->settings['zalo_group_url'] ?? $course->zalo_group_url;
            $course->support_phone = $landingPage->settings['support_phone'] ?? $course->support_phone;
            $course->thank_you_title = $landingPage->settings['thank_you_title'] ?? $course->thank_you_title;
            $course->thank_you_pending_message = $landingPage->settings['thank_you_pending_message'] ?? $course->thank_you_pending_message;
            $course->thank_you_success_message = $landingPage->settings['thank_you_success_message'] ?? $course->thank_you_success_message;
        }

        if ($this->templateKey === 'registration') {
            $subject = "[Đăng ký thành công] Hướng dẫn thanh toán đơn hàng " . $order->order_code;
            
            // Build VietQR Image URL
            $bankId = config('services.payment.bank_id', 'MB');
            $bankAccount = config('services.payment.bank_account', '');
            $bankAccountName = config('services.payment.bank_account_name', '');
            $amount = (int) $order->final_amount;
            $memo = $order->payment_content;
            $qrTemplate = 'compact2';

            $vietQrUrl = "https://img.vietqr.io/image/{$bankId}-{$bankAccount}-{$qrTemplate}.png?amount={$amount}&addInfo=" . urlencode($memo) . "&accountName=" . urlencode($bankAccountName);

            return $this->subject($subject)
                ->view('mail.order_notification')
                ->with([
                    'title' => 'Cảm ơn bạn đã đăng ký!',
                    'courseName' => $course?->name ?? 'Khóa học đã bị xóa',
                    'price' => number_format($order->final_amount, 0, ',', '.') . 'đ',
                    'vietQrUrl' => $vietQrUrl,
                    'bankId' => $bankId,
                    'bankAccount' => $bankAccount,
                    'bankAccountName' => $bankAccountName,
                    'memo' => $memo,
                    'isPending' => true,
                    'customMessage' => $course?->thank_you_pending_message ?? '',
                    'supportPhone' => $course?->support_phone ?? '',
                ]);
        } else {
            $subject = "[Xác nhận thanh toán] Đơn hàng " . $order->order_code . " đã hoàn tất";

            return $this->subject($subject)
                ->view('mail.order_notification')
                ->with([
                    'title' => 'Xác nhận thanh toán thành công!',
                    'courseName' => $course?->name ?? 'Khóa học đã bị xóa',
                    'price' => number_format($order->final_amount, 0, ',', '.') . 'đ',
                    'zaloGroupUrl' => $course?->zalo_group_url ?? '',
                    'supportPhone' => $course?->support_phone ?? '',
                    'isPending' => false,
                    'customMessage' => $course?->thank_you_success_message ?? '',
                ]);
        }
    }
}
