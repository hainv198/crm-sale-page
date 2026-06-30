<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class LoginController extends Controller
{
    /**
     * Show the application login form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->intended('/admin');
        }
        return view('pages.auth.signin', ['title' => 'Sign In']);
    }

    /**
     * Handle a password login request to the application.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email là bắt buộc.',
            'email.email' => 'Email không đúng định dạng.',
            'password.required' => 'Mật khẩu là bắt buộc.',
        ]);

        $remember = $request->filled('keep_logged_in');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended('/admin');
        }

        throw ValidationException::withMessages([
            'email' => 'Thông tin đăng nhập (email hoặc mật khẩu) không chính xác.',
        ]);
    }

    /**
     * Send OTP code to user's email.
     */
    public function sendOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => ['required', 'email'],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Email không hợp lệ.'], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Email này không tồn tại trong hệ thống.'], 404);
        }

        // Generate 6-digit OTP code
        $otp = (string) rand(100000, 999999);
        $user->otp_code = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(10);
        $user->save();

        // Reset OTP attempts cache
        cache()->forget('otp_attempts:' . $request->email);

        try {
            Mail::raw("Mã xác thực (OTP) đăng nhập vào hệ thống CRM của bạn là: {$otp}\n\nMã này có hiệu lực trong vòng 10 phút. Nếu bạn không yêu cầu đăng nhập, vui lòng bỏ qua email này.", function ($message) use ($user) {
                $message->to($user->email)->subject("Mã xác thực OTP đăng nhập CRM");
            });
        } catch (\Exception $e) {
            Log::error('Send OTP via Brevo failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Không thể gửi OTP. Vui lòng liên hệ quản trị viên để kiểm tra cấu hình Brevo API.'], 500);
        }

        return response()->json(['success' => true, 'message' => 'Mã OTP đã được gửi thành công qua email của bạn.']);
    }

    /**
     * Verify OTP code and log user in.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'email.required' => 'Email là bắt buộc.',
            'otp.required' => 'Mã OTP là bắt buộc.',
            'otp.size' => 'Mã OTP phải có đúng 6 chữ số.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()->withInput()->withErrors(['otp' => 'Email không tồn tại trong hệ thống.']);
        }

        $cacheKey = 'otp_attempts:' . $request->email;
        $attempts = cache()->get($cacheKey, 0);

        if ($attempts >= 5) {
            // Clear the OTP to force a new send
            $user->otp_code = null;
            $user->otp_expires_at = null;
            $user->save();
            cache()->forget($cacheKey);
            return redirect()->back()->withInput()->withErrors(['otp' => 'Bạn đã nhập sai OTP quá 5 lần. Mã OTP này đã bị hủy, vui lòng yêu cầu mã mới.']);
        }

        if ($user->otp_expires_at && Carbon::parse($user->otp_expires_at)->isPast()) {
            return redirect()->back()->withInput()->withErrors(['otp' => 'Mã OTP đã hết hạn. Vui lòng yêu cầu mã mới.']);
        }

        if (!$user->otp_code || $user->otp_code !== $request->otp) {
            $attempts++;
            cache()->put($cacheKey, $attempts, now()->addMinutes(10));
            
            $remaining = 5 - $attempts;
            if ($remaining <= 0) {
                $user->otp_code = null;
                $user->otp_expires_at = null;
                $user->save();
                cache()->forget($cacheKey);
                return redirect()->back()->withInput()->withErrors(['otp' => 'Bạn đã nhập sai OTP quá 5 lần. Mã OTP này đã bị hủy, vui lòng yêu cầu mã mới.']);
            }
            
            return redirect()->back()->withInput()->withErrors(['otp' => "Mã OTP không chính xác. Bạn còn {$remaining} lần thử."]);
        }

        // Clear OTP
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();
        cache()->forget($cacheKey);

        Auth::login($user, $request->filled('keep_logged_in'));
        $request->session()->regenerate();

        return redirect()->intended('/admin');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
