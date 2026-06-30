<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'messages' => 'required|array|min:1',
            'messages.*.role' => 'required|in:user,model',
            'messages.*.text' => 'required|string',
        ]);

        $inputMessages = $request->input('messages');

        // 1. Fetch active courses dynamically to train the bot
        $courses = Course::where('status', 'active')->get();
        $courseInfo = "";
        foreach ($courses as $course) {
            $priceText = number_format($course->price, 0, ',', '.') . 'đ';
            if ($course->sale_price) {
                $priceText = number_format($course->sale_price, 0, ',', '.') . 'đ (Khuyến mại, giá gốc: ' . number_format($course->price, 0, ',', '.') . 'đ)';
            }
            $courseInfo .= "- Tên khóa học: {$course->name}\n";
            $courseInfo .= "  Mã khóa học: {$course->code}\n";
            $courseInfo .= "  Mô tả: {$course->description}\n";
            $courseInfo .= "  Học phí: {$priceText}\n";
            $courseInfo .= "  Xem chi tiết & Đăng ký tại: " . route('courses.show', $course->slug) . "\n\n";
        }

        // 2. Build system instructions with training profile and dynamic school info
        $customPrompt = \App\Models\Setting::get('gemini_system_instruction');
        if (!empty($customPrompt)) {
            $systemInstruction = $customPrompt;
            if (!str_contains($systemInstruction, 'SẢN PHẨM')) {
                $systemInstruction .= "\n\nDANH SÁCH CÁC KHÓA HỌC ĐANG MỞ:\n" . $courseInfo;
            }
        } else {
            $systemInstruction = "HỆ THỐNG TRỢ LÝ AI TRỢ GIÚP HỌC TẬP & TƯ VẤN KHÓA HỌC — CRM HAINV\n";
            $systemInstruction .= "Bạn đóng vai trò là một trợ lý AI thông minh hỗ trợ khách hàng và học viên trên hệ thống CRM Hainv. Hãy tự động nhận diện nhu cầu của người dùng để trả lời thắc mắc, tư vấn các khóa học và hỗ trợ quá trình học tập một cách hiệu quả.\n\n";
            $systemInstruction .= "A. NGUYÊN TẮC HOẠT ĐỘNG:\n";
            $systemInstruction .= "- Trả lời thân thiện, lịch sự, chuyên nghiệp, sử dụng đại từ xưng hô phù hợp.\n";
            $systemInstruction .= "- Cung cấp thông tin trung thực dựa trên danh sách khóa học thực tế được cung cấp bên dưới.\n";
            $systemInstruction .= "- Hướng dẫn học viên cách thức đăng ký, thanh toán tự động và vào học trực tuyến.\n\n";

            $systemInstruction .= "B. DANH SÁCH KHÓA HỌC ĐANG MỞ:\n";
            if (!empty($courseInfo)) {
                $systemInstruction .= "Dưới đây là danh sách các khóa học hiện đang tuyển sinh của chúng tôi (hãy dùng thông tin này để tư vấn khi có người hỏi mua/học):\n" . $courseInfo;
            } else {
                $systemInstruction .= "Hiện tại hệ thống chưa cập nhật danh sách khóa học cụ thể. Khuyên khách hàng để lại thông tin hoặc liên hệ hotline để nhận tư vấn.\n";
            }

            $systemInstruction .= "\nC. THÔNG TIN LIÊN HỆ & THANH TOÁN:\n";
            $systemInstruction .= "- Hotline / Zalo hỗ trợ chính: 0398590088\n";
            $systemInstruction .= "- Tài khoản ngân hàng: MB Bank, số tài khoản: " . config('services.payment.bank_account', '398590088') . ", tên tài khoản: " . config('services.payment.bank_account_name', 'NGUYEN VAN HAI') . ".\n\n";

            $systemInstruction .= "Hãy trả lời bằng Tiếng Việt, ngắn gọn, trình bày đẹp mắt bằng markdown (dùng bullet points, bôi đậm ý quan trọng). Thêm các emoji vui tươi. Không trả lời sai lệch thông tin khóa học.";
        }

        // 3. Format history for Gemini API
        $formattedContents = [];
        foreach ($inputMessages as $msg) {
            $formattedContents[] = [
                'role' => $msg['role'] === 'user' ? 'user' : 'model',
                'parts' => [
                    ['text' => $msg['text']]
                ]
            ];
        }

        // 4. Call Gemini API
        $apiKey = \App\Models\Setting::get('gemini_api_key', env('GEMINI_API_KEY'));
        if (empty($apiKey)) {
            return response()->json([
                'reply' => '⚠️ Hệ thống AI chưa được cấu hình API Key. Vui lòng vào trang Cấu hình hệ thống để thiết lập.'
            ]);
        }

        $model = \App\Models\Setting::get('gemini_api_model', env('GEMINI_API_MODEL', 'gemini-2.5-flash'));
        $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        try {
            $response = Http::withoutVerifying()->timeout(15)->post($apiUrl, [
                'contents' => $formattedContents,
                'systemInstruction' => [
                    'parts' => [
                        ['text' => $systemInstruction]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.4,
                    'maxOutputTokens' => 1000,
                ]
            ]);

            if ($response->failed()) {
                Log::error('Gemini API Error: ' . $response->body());
                return response()->json([
                    'reply' => '😥 Tôi đang gặp sự cố kết nối với bộ não AI. Vui lòng thử lại sau vài giây!'
                ]);
            }

            $resData = $response->json();
            $reply = $resData['candidates'][0]['content']['parts'][0]['text'] ?? 'Xin lỗi, tôi không thể xử lý câu trả lời lúc này.';

            return response()->json([
                'reply' => $reply
            ]);

        } catch (\Exception $e) {
            Log::error('Call Gemini API Exception: ' . $e->getMessage());
            return response()->json([
                'reply' => '😥 Kết nối AI bị gián đoạn. Vui lòng kiểm tra lại cấu hình API key!'
            ]);
        }
    }
}
