<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\BrevoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudentAuthController extends Controller
{
    protected $brevoService;

    public function __construct(BrevoService $brevoService)
    {
        $this->brevoService = $brevoService;
    }

    /**
     * Show the student login form.
     */
    public function showLogin()
    {
        if (session()->has('customer_id')) {
            return redirect()->route('student.dashboard');
        }

        return view('student.auth.login');
    }

    /**
     * Send OTP to the student's email.
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $email = trim(strtolower($request->input('email')));
        $customer = Customer::where('email', $email)->first();

        if (!$customer) {
            return back()->withErrors(['email' => 'Email này chưa được đăng ký trong hệ thống học tập.']);
        }

        // Check if student has active enrollments
        if ($customer->enrollments()->where('status', 'active')->count() === 0) {
            return back()->withErrors(['email' => 'Tài khoản của bạn chưa được kích hoạt khóa học nào. Vui lòng liên hệ hỗ trợ.']);
        }

        // Generate 6 digit OTP
        $otp = rand(100000, 999999);

        // Store OTP in session
        session([
            'student_login_email' => $email,
            'student_login_otp' => $otp,
            'student_login_otp_expires_at' => now()->addMinutes(10),
        ]);

        // Send OTP email
        $subject = '[Classroom] Mã OTP đăng nhập học tập của bạn';
        $htmlContent = "<p>Chào <strong>{$customer->name}</strong>,</p>"
            . "<p>Mã xác thực OTP để đăng nhập vào hệ thống học tập trực tuyến của bạn là:</p>"
            . "<div style='text-align:center; padding: 15px; margin: 15px 0; background: #f1f5f9; border-radius: 8px; font-size: 24px; font-weight: bold; color: #465fff; letter-spacing: 4px;'>{$otp}</div>"
            . "<p>Mã này có hiệu lực trong vòng 10 phút. Vui lòng không chia sẻ mã này với bất kỳ ai.</p>";

        $result = $this->brevoService->sendEmail($email, $customer->name, $subject, $htmlContent);
        if (!$result['success']) {
            Log::error('Failed to send student OTP email: ' . ($result['error'] ?? 'Unknown error'));
            return back()->withErrors(['email' => 'Không thể gửi email OTP lúc này (Lỗi: ' . ($result['error'] ?? 'Lỗi API') . '). Vui lòng thử lại sau.']);
        }

        return redirect()->route('student.login.otp')->with('success', 'Mã OTP đã được gửi đến email của bạn.');
    }

    /**
     * Show the OTP verification form.
     */
    public function showOtpForm()
    {
        if (!session()->has('student_login_email')) {
            return redirect()->route('student.login');
        }

        return view('student.auth.otp');
    }

    /**
     * Verify the OTP and login.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        if (!session()->has('student_login_email') || !session()->has('student_login_otp')) {
            return redirect()->route('student.login')->with('error', 'Phiên đăng nhập đã hết hạn. Vui lòng gửi lại OTP.');
        }

        $sessionEmail = session('student_login_email');
        $sessionOtp = session('student_login_otp');
        $sessionExpiry = session('student_login_otp_expires_at');

        if (now()->greaterThan($sessionExpiry)) {
            session()->forget(['student_login_otp', 'student_login_otp_expires_at']);
            return back()->withErrors(['otp' => 'Mã OTP đã hết hạn. Vui lòng gửi lại OTP mới.']);
        }

        if ($request->input('otp') !== (string)$sessionOtp) {
            return back()->withErrors(['otp' => 'Mã OTP không chính xác.']);
        }

        $customer = Customer::where('email', $sessionEmail)->first();
        if (!$customer) {
            return redirect()->route('student.login')->with('error', 'Tài khoản không tồn tại.');
        }

        // Login student
        session(['customer_id' => $customer->id]);

        // Clean up session
        session()->forget(['student_login_email', 'student_login_otp', 'student_login_otp_expires_at']);

        return redirect()->route('student.dashboard')->with('success', 'Đăng nhập thành công!');
    }

    /**
     * Handle student login with email and password.
     */
    public function loginWithPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string',
        ]);

        $email = trim(strtolower($request->input('email')));
        $password = $request->input('password');

        $customer = Customer::where('email', $email)->first();

        if (!$customer) {
            return back()->withErrors(['email' => 'Email này chưa được đăng ký trong hệ thống học tập.'])->withInput();
        }

        // Check if student has active enrollments
        if ($customer->enrollments()->where('status', 'active')->count() === 0) {
            return back()->withErrors(['email' => 'Tài khoản của bạn chưa được kích hoạt khóa học nào. Vui lòng liên hệ hỗ trợ.'])->withInput();
        }

        // Verify password
        $isPasswordCorrect = false;

        if ($customer->password) {
            if (\Illuminate\Support\Facades\Hash::check($password, $customer->password)) {
                $isPasswordCorrect = true;
            }
        } else {
            // If password is NULL, fallback to phone number (cleaned) as the default password
            $cleanPhone = preg_replace('/[^0-9]/', '', $customer->phone);
            if ($password === $customer->phone || $password === $cleanPhone) {
                // Correct default password, let's set/hash it automatically
                $customer->update([
                    'password' => \Illuminate\Support\Facades\Hash::make($password)
                ]);
                $isPasswordCorrect = true;
            }
        }

        if (!$isPasswordCorrect) {
            return back()->withErrors(['password' => 'Mật khẩu không chính xác. Mật khẩu mặc định là Số điện thoại của bạn.'])->withInput();
        }

        // Login student
        session(['customer_id' => $customer->id]);

        return redirect()->route('student.dashboard')->with('success', 'Đăng nhập thành công!');
    }

    /**
     * Logout the student.
     */
    public function logout()
    {
        session()->forget('customer_id');
        return redirect()->route('student.login')->with('success', 'Đăng xuất thành công.');
    }
}
