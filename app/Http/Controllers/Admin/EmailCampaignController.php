<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\EmailCampaign;
use App\Models\EmailLog;
use App\Models\LandingPage;
use App\Http\Controllers\BrevoWebhookController;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Artisan;

class EmailCampaignController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('email_marketing')) {
                    abort(403, 'Bạn không có quyền cấu hình Email Marketing.');
                }
                return $next($request);
            }),
        ];
    }

    /**
     * Display a listing of the campaigns.
     */
    public function index()
    {
        $campaigns = EmailCampaign::orderBy('created_at', 'desc')->get();
        return view('admin.email_campaigns.index', compact('campaigns'));
    }

    /**
     * Show the form for creating a new campaign.
     */
    public function create()
    {
        $courses = Course::where('status', 'active')->orderBy('name')->get();
        $landingPages = LandingPage::where('status', 'published')->orderBy('title')->get();
        return view('admin.email_campaigns.create', compact('courses', 'landingPages'));
    }

    /**
     * Store a newly created campaign in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body_html' => 'required|string',
            'course_ids' => 'nullable|array',
            'landing_page_ids' => 'nullable|array',
            'payment_status' => 'required|string|in:all,paid,unpaid',
            'scheduled_at' => 'nullable|required_if:send_now,0|date',
            'send_now' => 'required|boolean',
        ]);

        $campaign = EmailCampaign::create([
            'name' => $validated['name'],
            'subject' => $validated['subject'],
            'body_html' => $validated['body_html'],
            'target_filters' => [
                'course_ids' => $validated['course_ids'] ?? [],
                'landing_page_ids' => $validated['landing_page_ids'] ?? [],
                'payment_status' => $validated['payment_status'],
            ],
            'scheduled_at' => $validated['send_now'] ? now() : $validated['scheduled_at'],
            'status' => 'scheduled',
        ]);

        if ($validated['send_now']) {
            // Run the Artisan scheduler inline to send immediately
            Artisan::call('email:send-scheduled-campaigns');
            $message = 'Chiến dịch được tạo và bắt đầu gửi đi thành công.';
        } else {
            $message = 'Chiến dịch được tạo và lên lịch gửi thành công.';
        }

        return redirect()->route('admin.email-campaigns.index')->with('success', $message);
    }

    /**
     * Display the campaign report dashboard.
     */
    public function show(string $id)
    {
        $campaign = EmailCampaign::findOrFail($id);
        
        // Update stats locally first to ensure fresh reports
        $webhook = new BrevoWebhookController();
        $webhook->updateCampaignStats($campaign);

        // Fetch logs with details
        $allLogs = EmailLog::where('campaign_id', $campaign->id)
            ->with(['customer', 'order.course'])
            ->orderBy('updated_at', 'desc')
            ->get();

        $openedLogs = $allLogs->filter(fn($log) => in_array($log->status, ['opened', 'clicked']));
        $clickedLogs = $allLogs->filter(fn($log) => $log->status === 'clicked');
        $bouncedLogs = $allLogs->filter(fn($log) => $log->status === 'bounced');

        // Calculate rates
        $deliveredCount = $campaign->total_delivered;
        $openRate = $deliveredCount > 0 ? round(($campaign->total_opened / $deliveredCount) * 100, 1) : 0;
        $clickRate = $deliveredCount > 0 ? round(($campaign->total_clicked / $deliveredCount) * 100, 1) : 0;
        $unsubscribeRate = $deliveredCount > 0 ? round(($campaign->total_unsubscribed / $deliveredCount) * 100, 1) : 0;
        $bounceRate = $campaign->total_sent > 0 ? round(($campaign->total_bounced / $campaign->total_sent) * 100, 1) : 0;

        return view('admin.email_campaigns.show', compact(
            'campaign',
            'allLogs',
            'openedLogs',
            'clickedLogs',
            'bouncedLogs',
            'openRate',
            'clickRate',
            'unsubscribeRate',
            'bounceRate'
        ));
    }

    /**
     * Sync stats manually for the campaign.
     */
    public function syncStats(string $id)
    {
        $campaign = EmailCampaign::findOrFail($id);
        
        $webhook = new BrevoWebhookController();
        $webhook->updateCampaignStats($campaign);

        return redirect()->back()->with('success', 'Đồng bộ chỉ số chiến dịch thành công.');
    }

    /**
     * Remove the campaign.
     */
    public function destroy(string $id)
    {
        $campaign = EmailCampaign::findOrFail($id);
        $campaign->delete();

        return redirect()->route('admin.email-campaigns.index')
            ->with('success', 'Chiến dịch email đã được xóa thành công.');
    }

    /**
     * General dashboard for email statistics.
     */
    public function generalStats()
    {
        // 1. Summary counts across all email logs
        $totalSent = EmailLog::count();
        $totalDelivered = EmailLog::whereIn('status', ['delivered', 'opened', 'clicked', 'unsubscribed'])->count();
        $totalOpened = EmailLog::whereIn('status', ['opened', 'clicked'])->count();
        $totalClicked = EmailLog::where('status', 'clicked')->count();
        $totalUnsubscribed = EmailLog::where('status', 'unsubscribed')->count();
        $totalBounced = EmailLog::where('status', 'bounced')->count();

        // Rates calculations
        $openRate = $totalDelivered > 0 ? round(($totalOpened / $totalDelivered) * 100, 1) : 0;
        $clickRate = $totalDelivered > 0 ? round(($totalClicked / $totalDelivered) * 100, 1) : 0;
        $unsubscribeRate = $totalDelivered > 0 ? round(($totalUnsubscribed / $totalDelivered) * 100, 1) : 0;
        $bounceRate = $totalSent > 0 ? round(($totalBounced / $totalSent) * 100, 1) : 0;

        // 2. Trend for last 30 days (SQLite and MySQL safe date format)
        $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            $dateFormat = "strftime('%d/%m', sent_at)";
        } else {
            $dateFormat = "DATE_FORMAT(sent_at, '%d/%m')";
        }

        $dailyStats = EmailLog::select(
                \Illuminate\Support\Facades\DB::raw("$dateFormat as date"),
                \Illuminate\Support\Facades\DB::raw("count(*) as sent"),
                \Illuminate\Support\Facades\DB::raw("sum(case when status in ('opened', 'clicked') then 1 else 0 end) as opened"),
                \Illuminate\Support\Facades\DB::raw("sum(case when status = 'clicked' then 1 else 0 end) as clicked")
            )
            ->whereNotNull('sent_at')
            ->where('sent_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('sent_at', 'asc')
            ->get();

        // 3. Campaign list
        $campaigns = EmailCampaign::orderBy('created_at', 'desc')->get();

        // 4. Custom auto-responder triggers statistics
        $triggerStats = EmailLog::join('orders', 'email_logs.order_id', '=', 'orders.id')
            ->join('courses', 'orders.course_id', '=', 'courses.id')
            ->select(
                'courses.name as course_name',
                'email_logs.template_key',
                \Illuminate\Support\Facades\DB::raw('count(email_logs.id) as sent'),
                \Illuminate\Support\Facades\DB::raw("sum(case when email_logs.status in ('delivered', 'opened', 'clicked', 'unsubscribed') then 1 else 0 end) as delivered"),
                \Illuminate\Support\Facades\DB::raw("sum(case when email_logs.status in ('opened', 'clicked') then 1 else 0 end) as opened"),
                \Illuminate\Support\Facades\DB::raw("sum(case when email_logs.status = 'clicked' then 1 else 0 end) as clicked"),
                \Illuminate\Support\Facades\DB::raw("sum(case when email_logs.status = 'bounced' then 1 else 0 end) as bounced")
            )
            ->whereNull('email_logs.campaign_id')
            ->groupBy('courses.id', 'courses.name', 'email_logs.template_key')
            ->get();

        $simpleTriggerStats = EmailLog::select(
                'template_key',
                \Illuminate\Support\Facades\DB::raw('count(*) as sent'),
                \Illuminate\Support\Facades\DB::raw("sum(case when status in ('delivered', 'opened', 'clicked', 'unsubscribed') then 1 else 0 end) as delivered"),
                \Illuminate\Support\Facades\DB::raw("sum(case when status in ('opened', 'clicked') then 1 else 0 end) as opened"),
                \Illuminate\Support\Facades\DB::raw("sum(case when status = 'clicked' then 1 else 0 end) as clicked"),
                \Illuminate\Support\Facades\DB::raw("sum(case when status = 'bounced' then 1 else 0 end) as bounced")
            )
            ->whereNull('campaign_id')
            ->whereNull('order_id')
            ->whereNotNull('template_key')
            ->groupBy('template_key')
            ->get();

        return view('admin.email_campaigns.general_stats', compact(
            'totalSent', 'totalDelivered', 'totalOpened', 'totalClicked', 'totalUnsubscribed', 'totalBounced',
            'openRate', 'clickRate', 'unsubscribeRate', 'bounceRate',
            'dailyStats', 'campaigns', 'triggerStats', 'simpleTriggerStats'
        ));
    }
}
