<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SettingController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('settings')) {
                    abort(403, 'Bạn không có quyền truy cập chức năng này.');
                }
                return $next($request);
            }),
        ];
    }
    public function index()
    {
        $settings = [
            // General
            'monthly_revenue_target' => Setting::get('monthly_revenue_target', 50000000),
            'brand_name' => Setting::get('brand_name', 'CRM Hainv'),
            'support_phone' => Setting::get('support_phone', '0398590088'),

            // Brevo
            'brevo_api_key' => Setting::get('brevo_api_key', env('BREVO_API_KEY')),
            'brevo_sender_email' => Setting::get('brevo_sender_email', env('BREVO_SENDER_EMAIL', env('MAIL_FROM_ADDRESS'))),
            'brevo_sender_name' => Setting::get('brevo_sender_name', env('BREVO_SENDER_NAME', env('MAIL_FROM_NAME'))),
            
            // SePay & Payment Gateway Alert / Automation
            'sepay_webhook_secret' => Setting::get('sepay_webhook_secret', env('SEPAY_HMAC_SECRET')),
            'telegram_bot_token' => Setting::get('telegram_bot_token'),
            'telegram_chat_id' => Setting::get('telegram_chat_id'),
            'auto_approve_orders' => Setting::get('auto_approve_orders', '1'),
            'abandoned_cart_timeout' => Setting::get('abandoned_cart_timeout', '30'),
            
            // Bank
            'bank_id' => Setting::get('bank_id', env('BANK_ID', 'MB')),
            'bank_account' => Setting::get('bank_account', env('BANK_ACCOUNT')),
            'bank_account_name' => Setting::get('bank_account_name', env('BANK_ACCOUNT_NAME')),

            // Tracking & Pixels
            'facebook_pixel_id' => Setting::get('facebook_pixel_id'),
            'facebook_capi_token' => Setting::get('facebook_capi_token'),
            'tiktok_pixel_id' => Setting::get('tiktok_pixel_id'),
            'tiktok_capi_token' => Setting::get('tiktok_capi_token'),
            'gtm_id' => Setting::get('gtm_id'),

            // Zalo OA & ZNS
            'zalo_app_id' => Setting::get('zalo_app_id'),
            'zalo_secret_key' => Setting::get('zalo_secret_key'),
            'zalo_access_token' => Setting::get('zalo_access_token'),
            'zalo_refresh_token' => Setting::get('zalo_refresh_token'),
            'zalo_oa_id' => Setting::get('zalo_oa_id'),
            'enable_zalo_zns' => Setting::get('enable_zalo_zns', '0'),

            // Chatbot AI
            'gemini_api_key' => Setting::get('gemini_api_key', env('GEMINI_API_KEY')),
            'gemini_api_model' => Setting::get('gemini_api_model', env('GEMINI_API_MODEL', 'gemini-2.5-flash')),
            'gemini_system_instruction' => Setting::get('gemini_system_instruction', ''),
            'custom_chatbot_enabled' => Setting::get('custom_chatbot_enabled', '0'),
            'dify_chatbot_enabled' => Setting::get('dify_chatbot_enabled', '0'),
            'dify_chatbot_token' => Setting::get('dify_chatbot_token'),
            'dify_chatbot_id' => Setting::get('dify_chatbot_id'),
            'dify_chatbot_base_url' => Setting::get('dify_chatbot_base_url', 'https://api.dify.ai'),

            // Instructor CMS Info
            'instructor_name' => Setting::get('instructor_name', 'Đội ngũ chuyên gia & giảng viên'),
            'instructor_title' => Setting::get('instructor_title', 'Chuyên gia đào tạo thực chiến'),
            'instructor_bio' => Setting::get('instructor_bio', 'Đội ngũ giảng viên giàu kinh nghiệm thực chiến trong các lĩnh vực thiết kế, marketing, phát triển web và xây dựng hệ thống tự động hóa doanh nghiệp.'),
            'instructor_avatar_text' => Setting::get('instructor_avatar_text', 'GV'),
        ];

        $user = Auth::user();

        return view('admin.settings', compact('settings', 'user'));
    }

    public function update(Request $request)
    {
        $tab = $request->input('tab', 'general');

        if ($tab === 'general') {
            $request->validate([
                'monthly_revenue_target' => 'required|numeric|min:0',
                'brand_name' => 'required|string|max:255',
                'support_phone' => 'nullable|string|max:50',
            ]);

            Setting::set('monthly_revenue_target', $request->input('monthly_revenue_target'));
            Setting::set('brand_name', $request->input('brand_name'));
            Setting::set('support_phone', $request->input('support_phone'));

            cache()->forget('system_settings');

            return redirect()->route('admin.settings.index', ['tab' => 'general'])
                ->with('success', 'Cấu hình chung hệ thống đã được lưu thành công.');
        }

        if ($tab === 'email') {
            $request->validate([
                'brevo_api_key' => 'required|string',
                'brevo_sender_email' => 'required|email',
                'brevo_sender_name' => 'required|string',
            ]);

            Setting::set('brevo_api_key', $request->input('brevo_api_key'));
            Setting::set('brevo_sender_email', $request->input('brevo_sender_email'));
            Setting::set('brevo_sender_name', $request->input('brevo_sender_name'));

            cache()->forget('system_settings');

            return redirect()->route('admin.settings.index', ['tab' => 'email'])
                ->with('success', 'Cấu hình email Brevo đã được lưu thành công.');
        }

        if ($tab === 'payment') {
            $request->validate([
                'sepay_webhook_secret' => 'required|string',
                'telegram_bot_token' => 'nullable|string',
                'telegram_chat_id' => 'nullable|string',
                'auto_approve_orders' => 'required|in:0,1',
                'abandoned_cart_timeout' => 'required|integer|min:5',
            ]);

            Setting::set('sepay_webhook_secret', $request->input('sepay_webhook_secret'));
            Setting::set('telegram_bot_token', $request->input('telegram_bot_token'));
            Setting::set('telegram_chat_id', $request->input('telegram_chat_id'));
            Setting::set('auto_approve_orders', $request->input('auto_approve_orders'));
            Setting::set('abandoned_cart_timeout', $request->input('abandoned_cart_timeout'));

            cache()->forget('system_settings');

            return redirect()->route('admin.settings.index', ['tab' => 'payment'])
                ->with('success', 'Cấu hình cổng thanh toán và tự động hóa đã được lưu thành công.');
        }

        if ($tab === 'bank') {
            $request->validate([
                'bank_id' => 'required|string',
                'bank_account' => 'required|string',
                'bank_account_name' => 'required|string',
            ]);

            Setting::set('bank_id', $request->input('bank_id'));
            Setting::set('bank_account', $request->input('bank_account'));
            Setting::set('bank_account_name', $request->input('bank_account_name'));

            cache()->forget('system_settings');

            return redirect()->route('admin.settings.index', ['tab' => 'bank'])
                ->with('success', 'Cấu hình tài khoản ngân hàng đã được lưu thành công.');
        }

        if ($tab === 'tracking') {
            $request->validate([
                'facebook_pixel_id' => 'nullable|string',
                'facebook_capi_token' => 'nullable|string',
                'tiktok_pixel_id' => 'nullable|string',
                'tiktok_capi_token' => 'nullable|string',
                'gtm_id' => 'nullable|string',
            ]);

            Setting::set('facebook_pixel_id', $request->input('facebook_pixel_id'));
            Setting::set('facebook_capi_token', $request->input('facebook_capi_token'));
            Setting::set('tiktok_pixel_id', $request->input('tiktok_pixel_id'));
            Setting::set('tiktok_capi_token', $request->input('tiktok_capi_token'));
            Setting::set('gtm_id', $request->input('gtm_id'));

            cache()->forget('system_settings');

            return redirect()->route('admin.settings.index', ['tab' => 'tracking'])
                ->with('success', 'Cấu hình tracking và tối ưu chuyển đổi đã được lưu thành công.');
        }

        if ($tab === 'zalo') {
            $request->validate([
                'zalo_app_id' => 'nullable|string',
                'zalo_secret_key' => 'nullable|string',
                'zalo_access_token' => 'nullable|string',
                'zalo_refresh_token' => 'nullable|string',
                'zalo_oa_id' => 'nullable|string',
                'enable_zalo_zns' => 'required|in:0,1',
            ]);

            Setting::set('zalo_app_id', $request->input('zalo_app_id'));
            Setting::set('zalo_secret_key', $request->input('zalo_secret_key'));
            Setting::set('zalo_access_token', $request->input('zalo_access_token'));
            Setting::set('zalo_refresh_token', $request->input('zalo_refresh_token'));
            Setting::set('zalo_oa_id', $request->input('zalo_oa_id'));
            Setting::set('enable_zalo_zns', $request->input('enable_zalo_zns'));

            cache()->forget('system_settings');

            return redirect()->route('admin.settings.index', ['tab' => 'zalo'])
                ->with('success', 'Cấu hình Zalo OA và thông báo ZNS đã được lưu thành công.');
        }

        if ($tab === 'chatbot') {
            $request->validate([
                'gemini_api_key' => 'nullable|string',
                'gemini_api_model' => 'nullable|string',
                'gemini_system_instruction' => 'nullable|string',
                'custom_chatbot_enabled' => 'required|in:0,1',
                'dify_chatbot_enabled' => 'required|in:0,1',
                'dify_chatbot_token' => 'nullable|string',
                'dify_chatbot_id' => 'nullable|string',
                'dify_chatbot_base_url' => 'nullable|url',
            ]);

            Setting::set('gemini_api_key', $request->input('gemini_api_key'));
            Setting::set('gemini_api_model', $request->input('gemini_api_model'));
            Setting::set('gemini_system_instruction', $request->input('gemini_system_instruction'));
            Setting::set('custom_chatbot_enabled', $request->input('custom_chatbot_enabled'));
            Setting::set('dify_chatbot_enabled', $request->input('dify_chatbot_enabled'));
            Setting::set('dify_chatbot_token', $request->input('dify_chatbot_token'));
            Setting::set('dify_chatbot_id', $request->input('dify_chatbot_id'));
            Setting::set('dify_chatbot_base_url', $request->input('dify_chatbot_base_url'));

            cache()->forget('system_settings');

            return redirect()->route('admin.settings.index', ['tab' => 'chatbot'])
                ->with('success', 'Cấu hình trợ lý Chatbot AI đã được lưu thành công.');
        }

        if ($tab === 'instructor') {
            $request->validate([
                'instructor_name' => 'required|string|max:255',
                'instructor_title' => 'required|string|max:255',
                'instructor_bio' => 'required|string',
                'instructor_avatar_text' => 'required|string|max:3',
            ]);

            Setting::set('instructor_name', $request->input('instructor_name'));
            Setting::set('instructor_title', $request->input('instructor_title'));
            Setting::set('instructor_bio', $request->input('instructor_bio'));
            Setting::set('instructor_avatar_text', $request->input('instructor_avatar_text'));

            cache()->forget('system_settings');

            return redirect()->route('admin.settings.index', ['tab' => 'instructor'])
                ->with('success', 'Cấu hình thông tin giảng viên đã được lưu thành công.');
        }

        if ($tab === 'account') {
            $user = Auth::user();
            
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . ($user ? $user->id : ''),
                'current_password' => 'nullable|required_with:new_password',
                'new_password' => 'nullable|min:6|confirmed',
            ]);

            // If updating password
            if ($request->filled('new_password') && $user) {
                if (!Hash::check($request->input('current_password'), $user->password)) {
                    return redirect()->route('admin.settings.index', ['tab' => 'account'])
                        ->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.']);
                }
                $user->password = Hash::make($request->input('new_password'));
            }

            if ($user) {
                $user->name = $request->input('name');
                $user->email = $request->input('email');
                $user->save();
            }

            return redirect()->route('admin.settings.index', ['tab' => 'account'])
                ->with('success', 'Thông tin tài khoản admin đã được cập nhật thành công.');
        }

        return redirect()->route('admin.settings.index');
    }
}
