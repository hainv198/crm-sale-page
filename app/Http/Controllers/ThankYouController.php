<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ThankYouController extends Controller
{
    /**
     * Show the thank you page for a completed or pending registration.
     */
    public function showThankYou($order_code)
    {
        $order = Order::with(['customer', 'course', 'landingPage'])->where('order_code', $order_code)->first();

        if (!$order) {
            abort(404, 'Đơn hàng không tồn tại.');
        }

        $course = $order->course;
        $customer = $order->customer;
        $landingPage = $order->landingPage;

        if ($course && $landingPage && is_array($landingPage->settings)) {
            $course->zalo_group_url = $landingPage->settings['zalo_group_url'] ?? $course->zalo_group_url;
            $course->support_phone = $landingPage->settings['support_phone'] ?? $course->support_phone;
            $course->thank_you_title = $landingPage->settings['thank_you_title'] ?? $course->thank_you_title;
            $course->thank_you_pending_message = $landingPage->settings['thank_you_pending_message'] ?? $course->thank_you_pending_message;
            $course->thank_you_success_message = $landingPage->settings['thank_you_success_message'] ?? $course->thank_you_success_message;
        }

        return view('public.thank_you', compact('order', 'customer', 'course', 'landingPage'));
    }
}
