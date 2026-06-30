<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f6f9fc;
            margin: 0;
            padding: 0;
            color: #333333;
        }
        .wrapper {
            width: 100%;
            background-color: #f6f9fc;
            padding: 40px 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px border #e6ebf1;
        }
        .header {
            background-color: #465FFF;
            padding: 30px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            margin-top: 0;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .details-box {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }
        .details-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .details-row:last-child {
            margin-bottom: 0;
            padding-top: 10px;
            border-top: 1px dashed #e2e8f0;
            font-weight: bold;
            color: #465FFF;
        }
        .qr-section {
            text-align: center;
            margin: 30px 0;
            background-color: #f1f5f9;
            padding: 20px;
            border-radius: 8px;
        }
        .qr-image {
            max-width: 220px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 5px;
            background: #ffffff;
            margin-bottom: 15px;
        }
        .bank-info {
            font-size: 14px;
            text-align: left;
            margin: 0 auto;
            max-width: 350px;
            line-height: 1.6;
        }
        .bank-info strong {
            color: #1e293b;
        }
        .btn {
            display: inline-block;
            background-color: #465FFF;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 30px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 6px;
            margin-top: 10px;
            text-align: center;
        }
        .btn-success {
            background-color: #10b981;
        }
        .custom-message {
            line-height: 1.6;
            font-size: 15px;
            margin-bottom: 25px;
            color: #475569;
        }
        .footer {
            background-color: #f8fafc;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }
        .highlight {
            background-color: #fffbeb;
            border: 1px solid #fef3c7;
            color: #b45309;
            padding: 10px;
            border-radius: 6px;
            font-size: 13px;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <h1>{{ $title }}</h1>
            </div>
            
            <div class="content">
                <p class="greeting">Xin chào,</p>
                
                <p class="custom-message">
                    {!! nl2br(e($customMessage ?: 'Cảm ơn bạn đã lựa chọn sản phẩm và dịch vụ của chúng tôi.')) !!}
                </p>

                <div class="details-box">
                    <div style="font-size: 14px; font-weight: bold; margin-bottom: 15px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Thông tin đơn hàng</div>
                    <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 14px; line-height: 1.8;">
                        <tr>
                            <td style="color: #64748b; padding: 5px 0;">Mã đơn hàng:</td>
                            <td align="right" style="font-weight: bold; font-family: monospace;">{{ $order->order_code }}</td>
                        </tr>
                        <tr>
                            <td style="color: #64748b; padding: 5px 0;">Sản phẩm:</td>
                            <td align="right" style="font-weight: bold;">{{ $courseName }}</td>
                        </tr>
                        <tr style="border-top: 1px solid #f1f5f9;">
                            <td style="padding: 10px 0 0 0; font-weight: bold; color: #465FFF;">Thành tiền:</td>
                            <td align="right" style="padding: 10px 0 0 0; font-weight: bold; font-size: 16px; color: #465FFF;">{{ $price }}</td>
                        </tr>
                    </table>
                </div>

                @if($isPending)
                    <!-- Registration Pending Payment Info -->
                    <h3 style="color: #1e293b; margin-top: 30px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">Thông tin chuyển khoản thanh toán</h3>
                    
                    <div class="qr-section">
                        @if(!empty($vietQrUrl))
                            <img class="qr-image" src="{{ $vietQrUrl }}" alt="VietQR Code">
                        @endif
                        
                        <div class="bank-info">
                            <div>Ngân hàng: <strong>{{ $bankId }}</strong></div>
                            <div>Số tài khoản: <strong>{{ $bankAccount }}</strong></div>
                            <div>Chủ tài khoản: <strong>{{ $bankAccountName }}</strong></div>
                            <div>Số tiền chuyển: <strong style="color: #465FFF;">{{ $price }}</strong></div>
                            <div class="highlight" style="display: block; font-family: monospace; font-size: 14px; font-weight: bold;">
                                Nội dung chuyển khoản: {{ $memo }}
                            </div>
                        </div>
                    </div>
                    
                    <div style="text-align: center;">
                        <a class="btn" href="{{ route('checkout.payment', $order->order_code) }}" target="_blank">Xem trang thanh toán trực tiếp</a>
                    </div>
                @else
                    <!-- Payment Success Info -->
                    <h3 style="color: #1e293b; margin-top: 30px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">Hướng dẫn đăng nhập học tập</h3>
                    
                    <p style="font-size: 14px; line-height: 1.6; color: #475569;">
                        Hệ thống đã tự động kích hoạt tài khoản học viên của bạn. Bạn hãy đăng nhập để bắt đầu học ngay theo thông tin bên dưới:
                    </p>
                    <div style="background-color: #f8fafc; border-radius: 8px; padding: 15px; margin: 15px 0; border: 1px solid #e2e8f0; font-size: 14px; line-height: 1.6; color: #334155;">
                        <div style="margin-bottom: 8px;">• Trang học tập: <a href="{{ route('student.login') }}" target="_blank" style="color: #465FFF; font-weight: bold; text-decoration: underline;">{{ route('student.login') }}</a></div>
                        <div style="margin-bottom: 8px;">• Tên đăng nhập (Email): <strong>{{ $order->customer->email }}</strong></div>
                        <div style="margin-bottom: 8px; border-top: 1px dashed #e2e8f0; padding-top: 8px; font-weight: bold; color: #1e293b;">Bạn có thể đăng nhập bằng 1 trong 2 cách sau:</div>
                        <div style="margin-bottom: 6px; padding-left: 10px; font-size: 13px;">
                            <strong>Cách 1 (Nhận mã OTP):</strong> Nhập Email <strong style="color: #465FFF;">{{ $order->customer->email }}</strong>, hệ thống sẽ gửi một mã OTP 6 số qua email này để xác thực đăng nhập nhanh (không cần mật khẩu).
                        </div>
                        <div style="padding-left: 10px; font-size: 13px;">
                            <strong>Cách 2 (Mật khẩu):</strong> Nhập Email và Mật khẩu mặc định là <strong>Số điện thoại đăng ký</strong> của bạn (ví dụ: <strong style="color: #465FFF;">{{ $order->customer->phone }}</strong>).
                        </div>
                    </div>
                    <div style="text-align: center; margin: 20px 0;">
                        <a class="btn" href="{{ route('student.login') }}" target="_blank" style="background-color: #465FFF; color: #ffffff;">Đăng nhập vào Lớp học</a>
                    </div>

                    @if(!empty($zaloGroupUrl))
                        <h3 style="color: #1e293b; margin-top: 30px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">Tham gia nhóm hỗ trợ</h3>
                        <p style="font-size: 14px; line-height: 1.6; color: #475569;">
                            Đồng thời, bạn vui lòng nhấn vào nút dưới đây để tham gia Nhóm Zalo Học Tập để nhận tài liệu hướng dẫn và lịch học trực tiếp từ ban tổ chức:
                        </p>
                        <div style="text-align: center; margin: 20px 0;">
                            <a class="btn btn-success" href="{{ $zaloGroupUrl }}" target="_blank">Tham gia Nhóm Zalo Học Tập</a>
                        </div>
                    @endif
                    
                    @if(!empty($supportPhone))
                        <p style="font-size: 14px; line-height: 1.6; color: #475569;">
                            Nếu bạn cần bất kỳ sự hỗ trợ nào khác, vui lòng liên hệ hotline: <strong>{{ $supportPhone }}</strong>.
                        </p>
                    @endif
                @endif
            </div>
            
            <div class="footer">
                <p>Đây là email tự động từ hệ thống CRM.</p>
                <p>&copy; {{ date('Y') }} {{ config('app.name', 'CRM System') }}. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
