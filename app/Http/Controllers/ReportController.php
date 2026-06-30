<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\LandingPage;
use App\Models\Order;
use App\Models\Customer;
use App\Models\LandingPageVisit;
use App\Models\CheckoutSession;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ReportController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('reports')) {
                    abort(403, 'Bạn không có quyền truy cập Báo cáo doanh thu.');
                }
                return $next($request);
            }),
        ];
    }
    /**
     * Display a listing of the performance reports.
     */
    public function index()
    {
        // 1. General Metrics
        $totalCustomers = Customer::count();
        $totalOrders = Order::count();
        $paidOrdersCount = Order::whereIn('status', ['paid', 'success'])->count();
        $totalRevenue = Order::whereIn('status', ['paid', 'success'])->sum('final_amount');
        
        $totalViews = LandingPageVisit::count();
        $totalClicks = CheckoutSession::count();
        $overallCtr = $totalViews > 0 ? round(($totalClicks / $totalViews) * 100, 1) : 0.0;
        $overallConversionRate = $totalViews > 0 ? round(($paidOrdersCount / $totalViews) * 100, 1) : 0.0;

        // 2. Course Performance Report
        $coursesReport = Course::orderBy('name', 'asc')->get()->map(function ($course) {
            $ordersQuery = Order::where('course_id', $course->id);
            $totalOrders = (clone $ordersQuery)->count();
            $paidOrders = (clone $ordersQuery)->whereIn('status', ['paid', 'success'])->count();
            $revenue = (clone $ordersQuery)->whereIn('status', ['paid', 'success'])->sum('final_amount');
            $conversionRate = $totalOrders > 0 ? round(($paidOrders / $totalOrders) * 100, 1) : 0;

            return [
                'course' => $course,
                'total_orders' => $totalOrders,
                'paid_orders' => $paidOrders,
                'revenue' => $revenue,
                'conversion_rate' => $conversionRate,
            ];
        });

        // 3. Landing Page Performance Report
        $landingPagesReport = LandingPage::with('course')->get()->map(function ($lp) {
            $views = LandingPageVisit::where('landing_page_id', $lp->id)->count();
            $clicks = CheckoutSession::where('landing_page_id', $lp->id)->count();
            $ctr = $views > 0 ? round(($clicks / $views) * 100, 1) : 0.0;

            $ordersQuery = Order::where('landing_page_id', $lp->id);
            $totalOrders = (clone $ordersQuery)->count();
            $paidOrders = (clone $ordersQuery)->whereIn('status', ['paid', 'success'])->count();
            $revenue = (clone $ordersQuery)->whereIn('status', ['paid', 'success'])->sum('final_amount');
            $conversion = $views > 0 ? round(($paidOrders / $views) * 100, 1) : 0.0;

            return [
                'landingPage' => $lp,
                'views' => $views,
                'clicks' => $clicks,
                'ctr' => $ctr,
                'total_orders' => $totalOrders,
                'paid_orders' => $paidOrders,
                'revenue' => $revenue,
                'conversion' => $conversion,
            ];
        })->sortByDesc('revenue');

        // 4. UTM Source Performance Report
        $utmReport = LandingPageVisit::selectRaw('utm_source, count(*) as views_count')
            ->groupBy('utm_source')
            ->get()
            ->map(function ($visit) {
                $source = $visit->utm_source ?: 'direct';
                
                // Clicks
                $clicks = CheckoutSession::where(function ($q) use ($source) {
                    if ($source === 'direct') {
                        $q->whereNull('utm_source')->orWhere('utm_source', '');
                    } else {
                        $q->where('utm_source', $source);
                    }
                })->count();

                // Orders
                $ordersQuery = Order::where(function ($q) use ($source) {
                    if ($source === 'direct') {
                        $q->whereNull('utm_source')->orWhere('utm_source', '');
                    } else {
                        $q->where('utm_source', $source);
                    }
                });
                
                $totalOrders = (clone $ordersQuery)->count();
                $paidOrders = (clone $ordersQuery)->whereIn('status', ['paid', 'success'])->count();
                $revenue = (clone $ordersQuery)->whereIn('status', ['paid', 'success'])->sum('final_amount');

                return [
                    'source' => $source === 'direct' ? 'Truy cập trực tiếp (Direct)' : ucfirst($source),
                    'views' => $visit->views_count,
                    'clicks' => $clicks,
                    'ctr' => $visit->views_count > 0 ? round(($clicks / $visit->views_count) * 100, 1) : 0,
                    'total_orders' => $totalOrders,
                    'paid_orders' => $paidOrders,
                    'revenue' => $revenue,
                ];
            })->sortByDesc('revenue');

        return view('admin.reports.index', compact(
            'totalCustomers', 'totalOrders', 'paidOrdersCount', 'totalRevenue', 
            'totalViews', 'totalClicks', 'overallCtr', 'overallConversionRate',
            'coursesReport', 'landingPagesReport', 'utmReport'
        ));
    }
}
