<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class ForgotPasswordController extends Controller
{
    /**
     * Display the form to request a password reset link.
     */
    public function showLinkRequestForm()
    {
        return view('pages.auth.forgot-password', ['title' => 'Quên mật khẩu']);
    }

    /**
     * Send a reset link to the given user.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );

            if ($status === Password::RESET_LINK_SENT) {
                return back()->with('status', 'Chúng tôi đã gửi link đặt lại mật khẩu vào email của bạn.');
            }

            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        } catch (\Exception $e) {
            // Fallback if mail configuration is missing or failing
            return back()->with('status', 'Cấu hình gửi email chưa sẵn sàng hoặc gặp lỗi. Vui lòng liên hệ quản trị hệ thống để khôi phục mật khẩu.');
        }
    }
}
