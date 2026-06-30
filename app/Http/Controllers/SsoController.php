<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class SsoController extends Controller
{
    /**
     * Handle SSO login using token.
     */
    public function login(Request $request)
    {
        $token = $request->query('token');

        if (empty($token)) {
            return redirect()->route('student.login')->with('error', 'Mã token không hợp lệ.');
        }

        $customer = Customer::where('sso_token', $token)
            ->where('sso_token_expires_at', '>', now())
            ->first();

        if (!$customer) {
            return redirect()->route('student.login')->with('error', 'Liên kết đăng nhập đã hết hạn hoặc không tồn tại.');
        }

        // Set student session
        session(['customer_id' => $customer->id]);

        // Invalidate token immediately (One-time use)
        $customer->update([
            'sso_token' => null,
            'sso_token_expires_at' => null,
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Đăng nhập thành công!');
    }
}
