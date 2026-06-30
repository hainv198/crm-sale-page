<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\EmailLog;
use App\Jobs\SendCampaignEmailJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendStudentStudyReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:student-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily study reminder emails to students who have been inactive for more than 3 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to scan inactive students...');

        // Query customers who have active enrollments and have been inactive for > 3 days
        $inactiveStudents = Customer::whereHas('enrollments', function ($query) {
            $query->where('status', 'active');
        })
        ->where(function ($query) {
            $query->where('last_active_at', '<', now()->subDays(3))
                  ->orWhere(function ($subQuery) {
                      $subQuery->whereNull('last_active_at')
                               ->where('created_at', '<', now()->subDays(3));
                  });
        })
        ->get();

        $this->info("Found {$inactiveStudents->count()} inactive students.");

        $sentCount = 0;

        foreach ($inactiveStudents as $student) {
            if (empty($student->email)) {
                continue;
            }

            // Check if already sent a study reminder in the last 7 days to prevent spam
            $alreadyReminded = EmailLog::where('customer_id', $student->id)
                ->where('template_key', 'study_reminder')
                ->where('sent_at', '>=', now()->subDays(7))
                ->exists();

            if ($alreadyReminded) {
                $this->line("Student {$student->name} ({$student->email}) was already reminded in the last 7 days. Skipping.");
                continue;
            }

            try {
                $subject = '[Nhắc Nhở Học Tập] Lớp học đang chờ bạn - Hãy tiếp tục hành trình nhé!';
                
                // We pass placeholders directly, SendCampaignEmailJob will resolve the SSO URL
                $htmlContent = "
                    <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px;'>
                        <h2 style='color: #4f46e5; margin-top: 0;'>Chào <strong>{{ customer_name }}</strong>,</h2>
                        <p>Đã hơn 3 ngày trôi qua kể từ lần gần nhất bạn tham gia học tập trên hệ thống của chúng tôi. Chúng tôi nhận thấy bạn đang tạm dừng hành trình nâng cấp bản thân.</p>
                        
                        <p style='background-color: #f8fafc; border-left: 4px solid #6366f1; padding: 16px; margin: 20px 0; border-radius: 8px; color: #475569; font-style: italic;'>
                            \"Kiên trì mỗi ngày một chút sẽ tạo nên sự thay đổi lớn lao.\" Hãy dành 15-20 phút hôm nay để tiếp tục bài học tiếp theo nhé!
                        </p>
                        
                        <p>Để giúp bạn học tập tiện lợi nhất, bạn có thể truy cập nhanh vào lớp học bằng cách nhấn vào liên kết bên dưới (đăng nhập một chạm không cần mật khẩu):</p>
                        
                        <div style='margin-top: 28px; text-align: center;'>
                            <a href='{{ link_sso }}' style='background-color: #4f46e5; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);'>Vào Học Ngay</a>
                        </div>
                        
                        <p style='font-size: 11px; color: #94a3b8; margin-top: 32px; border-t: 1px solid #f1f5f9; pt: 16px;'>Đường dẫn đăng nhập nhanh này có hiệu lực trong vòng 7 ngày.</p>
                    </div>
                ";

                SendCampaignEmailJob::dispatch(
                    $student->email,
                    $student->name,
                    $subject,
                    $htmlContent,
                    ['study_reminder'],
                    $student->id,
                    null,
                    null,
                    'study_reminder'
                );

                $sentCount++;
                $this->info("Dispatched study reminder email to {$student->name} ({$student->email})");
            } catch (\Exception $e) {
                Log::error("Failed to dispatch study reminder email for student {$student->id}: " . $e->getMessage());
            }
        }

        $this->info("Completed scanning. Dispatched reminders to {$sentCount} students.");
    }
}
