<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class DashboardController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('dashboard')) {
                    abort(403, 'Bạn không có quyền truy cập Dashboard.');
                }
                return $next($request);
            }),
        ];
    }
    public function index()
    {
        // 1. General Metrics
        $totalCustomers = Customer::count();
        $totalOrders = Order::count();
        
        $paidOrdersCount = Order::whereIn('status', ['paid', 'success'])->count();
        $totalRevenue = (float) Order::whereIn('status', ['paid', 'success'])->sum('final_amount');
        
        $successRate = $totalOrders > 0 ? round(($paidOrdersCount / $totalOrders) * 100, 1) : 0;

        // 2. Recent orders (last 5)
        $recentOrders = Order::with(['customer', 'course'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 3. Monthly Trends for the last 12 months (ApexCharts)
        $monthLabels = [];
        $salesData = [];
        $revenueData = []; 

        $startDate = Carbon::now()->subMonths(11)->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
        $format = $driver === 'sqlite' ? "strftime('%Y-%m', created_at)" : "DATE_FORMAT(created_at, '%Y-%m')";

        $salesMetrics = Order::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw("$format as month_str, count(*) as count")
            ->groupBy('month_str')
            ->pluck('count', 'month_str')
            ->toArray();

        $revenueMetrics = Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['paid', 'success'])
            ->selectRaw("$format as month_str, sum(final_amount) as revenue")
            ->groupBy('month_str')
            ->pluck('revenue', 'month_str')
            ->toArray();

        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthKey = $month->format('Y-m');
            
            $monthLabels[] = $month->format('M Y');
            $salesData[] = $salesMetrics[$monthKey] ?? 0;
            $revenueData[] = (float) ($revenueMetrics[$monthKey] ?? 0); 
        }

        // Calculate simple trend comparisons (this month vs last month)
        $thisMonthStart = Carbon::now()->startOfMonth();
        $thisMonthEnd = Carbon::now()->endOfMonth();
        $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        $thisMonthRevenue = (float) Order::whereBetween('created_at', [$thisMonthStart, $thisMonthEnd])
            ->whereIn('status', ['paid', 'success'])->sum('final_amount');
        $lastMonthRevenue = (float) Order::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->whereIn('status', ['paid', 'success'])->sum('final_amount');

        $revenueChangePercentage = 0.0;
        if ($lastMonthRevenue > 0) {
            $revenueChangePercentage = round((($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1);
        } elseif ($thisMonthRevenue > 0) {
            $revenueChangePercentage = 100.0;
        }

        // 4. Monthly Target calculations
        $monthlyTarget = (float) Setting::get('monthly_revenue_target', 50000000); // 50,000,000đ default
        $todayRevenue = (float) Order::whereDate('paid_at', Carbon::today())
            ->whereIn('status', ['paid', 'success'])->sum('final_amount');
        $targetPercentage = $monthlyTarget > 0 ? round(($thisMonthRevenue / $monthlyTarget) * 100, 2) : 0;

        // 5. Customer Traffic Sources breakdown
        $totalCustomersCount = Customer::count();
        $sourcesList = Customer::selectRaw('source, count(*) as count')
            ->groupBy('source')
            ->orderBy('count', 'desc')
            ->get()
            ->map(function ($item) use ($totalCustomersCount) {
                $sourceName = $item->source ?: 'direct';
                $percentage = $totalCustomersCount > 0 ? round(($item->count / $totalCustomersCount) * 100, 1) : 0;
                
                $sourceLabels = [
                    'facebook' => ['name' => 'Facebook Ads', 'flag' => '/images/sources/facebook.svg'],
                    'youtube' => ['name' => 'YouTube Channel', 'flag' => '/images/sources/youtube.svg'],
                    'tiktok' => ['name' => 'TikTok', 'flag' => '/images/sources/tiktok.svg'],
                    'google' => ['name' => 'Google Ads/Search', 'flag' => '/images/sources/google.svg'],
                    'zalo' => ['name' => 'Zalo Group/Direct', 'flag' => '/images/sources/zalo.svg'],
                    'direct' => ['name' => 'Trực tiếp', 'flag' => '/images/sources/direct.svg'],
                    'excel_import' => ['name' => 'Nhập thủ công', 'flag' => '/images/sources/excel.svg'],
                ];
                
                $meta = $sourceLabels[strtolower($sourceName)] ?? ['name' => ucfirst($sourceName), 'flag' => '/images/sources/direct.svg'];
                
                return [
                    'name' => $meta['name'],
                    'customers' => number_format($item->count),
                    'percentage' => $percentage,
                    'flag' => $meta['flag'],
                ];
            })->toArray();

        if (empty($sourcesList)) {
            $sourcesList = [
                ['name' => 'Facebook Ads', 'customers' => 0, 'percentage' => 0, 'flag' => '/images/sources/facebook.svg'],
                ['name' => 'Trực tiếp', 'customers' => 0, 'percentage' => 0, 'flag' => '/images/sources/direct.svg'],
            ];
        }

        return view('pages.dashboard.ecommerce', compact(
            'totalCustomers',
            'totalOrders',
            'totalRevenue',
            'successRate',
            'recentOrders',
            'monthLabels',
            'salesData',
            'revenueData',
            'revenueChangePercentage',
            'monthlyTarget',
            'thisMonthRevenue',
            'todayRevenue',
            'targetPercentage',
            'sourcesList'
        ));
    }
}
