<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\LandingPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class LandingPageController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!auth()->check() || !auth()->user()->hasPermission('landing_pages')) {
                    abort(403, 'Bạn không có quyền truy cập Landing Pages.');
                }
                return $next($request);
            }),
        ];
    }
    /**
     * Reserved slugs that cannot be used for landing pages.
     */
    protected $reservedSlugs = [
        'admin', 'api', 'login', 'dashboard', 'checkout', 'thank-you', 
        'orders', 'customers', 'payment', 'webhook', 'storage', 'calendar',
        'profile', 'form-elements', 'basic-tables', 'blank', 'error-404',
        'line-chart', 'bar-chart', 'signin', 'signup', 'alerts', 'avatars',
        'badge', 'buttons', 'image', 'videos'
    ];

    /**
     * Display a listing of the landing pages.
     */
    public function index()
    {
        $landingPages = LandingPage::with('course')->orderBy('created_at', 'desc')->get();
        return view('admin.landing_pages.index', compact('landingPages'));
    }

    /**
     * Show the form for creating a new landing page.
     */
    public function create()
    {
        $courses = Course::where('status', 'active')->get();
        return view('admin.landing_pages.create', compact('courses'));
    }

    /**
     * Store a newly created landing page in storage.
     */
    public function store(Request $request)
    {
        $slug = Str::slug($request->input('slug'));

        // Validate reserved slugs
        if (in_array($slug, $this->reservedSlugs)) {
            return back()->withErrors(['slug' => 'Đường dẫn này trùng với hệ thống hệ thống và không thể sử dụng.'])->withInput();
        }

        $validated = $request->validate([
            'course_id' => 'nullable|exists:courses,id',
            'offer_id' => 'nullable|string|max:100',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:landing_pages,slug|max:255',
            'status' => 'required|string|in:draft,published',
            'render_type' => 'required|string|in:custom_code,template',
            'head_code' => 'nullable|string',
            'html_content' => 'nullable|string',
            'custom_css' => 'nullable|string',
            'custom_js' => 'nullable|string',
            'body_end_code' => 'nullable|string',
            'cta_label' => 'nullable|string|max:100',
            'cta_action_type' => 'required|string|in:checkout,custom_url',
            'product_type' => 'required|string|max:100',
            'checkout_type' => 'required|string|max:100',
            'is_course_checkout' => 'required|boolean',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'thumbnail' => 'nullable|string|max:255',
            'tracking_codes' => 'nullable|string',
            'settings' => 'nullable|array',
        ]);

        $validated['slug'] = $slug;

        // Populate published_at if published
        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        LandingPage::create($validated);

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing Page được tạo thành công.');
    }

    /**
     * Show the form for editing the specified landing page.
     */
    public function edit(LandingPage $landingPage)
    {
        $courses = Course::where('status', 'active')->get();
        return view('admin.landing_pages.edit', compact('landingPage', 'courses'));
    }

    /**
     * Update the specified landing page in storage.
     */
    public function update(Request $request, LandingPage $landingPage)
    {
        $slug = Str::slug($request->input('slug'));

        // Validate reserved slugs
        if (in_array($slug, $this->reservedSlugs)) {
            return back()->withErrors(['slug' => 'Đường dẫn này trùng với hệ thống hệ thống và không thể sử dụng.'])->withInput();
        }

        $validated = $request->validate([
            'course_id' => 'nullable|exists:courses,id',
            'offer_id' => 'nullable|string|max:100',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:landing_pages,slug,' . $landingPage->id . '|max:255',
            'status' => 'required|string|in:draft,published',
            'render_type' => 'required|string|in:custom_code,template',
            'head_code' => 'nullable|string',
            'html_content' => 'nullable|string',
            'custom_css' => 'nullable|string',
            'custom_js' => 'nullable|string',
            'body_end_code' => 'nullable|string',
            'cta_label' => 'nullable|string|max:100',
            'cta_action_type' => 'required|string|in:checkout,custom_url',
            'product_type' => 'required|string|max:100',
            'checkout_type' => 'required|string|max:100',
            'is_course_checkout' => 'required|boolean',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'thumbnail' => 'nullable|string|max:255',
            'tracking_codes' => 'nullable|string',
            'settings' => 'nullable|array',
        ]);

        $validated['slug'] = $slug;

        // Manage published_at timestamp
        if ($validated['status'] === 'published' && !$landingPage->published_at) {
            $validated['published_at'] = now();
        } elseif ($validated['status'] === 'draft') {
            $validated['published_at'] = null;
        }

        $landingPage->update($validated);

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing Page cập nhật thành công.');
    }

    /**
     * Remove the specified landing page from storage.
     */
    public function destroy(LandingPage $landingPage)
    {
        $landingPage->delete();

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing Page được xóa thành công.');
    }

    /**
     * Publish the specified landing page.
     */
    public function publish(LandingPage $landingPage)
    {
        $landingPage->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing Page đã được xuất bản công khai.');
    }

    /**
     * Unpublish the specified landing page.
     */
    public function unpublish(LandingPage $landingPage)
    {
        $landingPage->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Landing Page đã được chuyển về bản nháp.');
    }

    /**
     * Show the detailed performance report for a specific landing page.
     */
    public function report(LandingPage $landingPage)
    {
        $landingPage->load('course');

        // Stats calculations
        $views = \App\Models\LandingPageVisit::where('landing_page_id', $landingPage->id)->count();
        
        $clicks = \App\Models\CheckoutSession::where('landing_page_id', $landingPage->id)->count();
        
        $ctr = $views > 0 ? round(($clicks / $views) * 100, 1) : 0.0;

        $ordersQuery = \App\Models\Order::where('landing_page_id', $landingPage->id);
        $pendingOrdersCount = (clone $ordersQuery)->where('status', 'pending')->count();
        $paidOrdersCount = (clone $ordersQuery)->whereIn('status', ['paid', 'success'])->count();
        
        $totalRevenue = (float) (clone $ordersQuery)->whereIn('status', ['paid', 'success'])->sum('final_amount');

        // UTM Source breakdown (Views grouped by utm_source)
        $utmSources = \App\Models\LandingPageVisit::where('landing_page_id', $landingPage->id)
            ->selectRaw('utm_source, count(*) as count')
            ->groupBy('utm_source')
            ->orderBy('count', 'desc')
            ->get()
            ->map(function ($visit) {
                return [
                    'source' => $visit->utm_source ?: 'Truy cập trực tiếp (Direct)',
                    'count' => $visit->count
                ];
            });

        // Recent orders (last 10)
        $recentOrders = \App\Models\Order::with('customer')
            ->where('landing_page_id', $landingPage->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Recent visits (last 50)
        $recentVisits = \App\Models\LandingPageVisit::where('landing_page_id', $landingPage->id)
            ->orderBy('visited_at', 'desc')
            ->limit(50)
            ->get();

        return view('admin.landing_pages.report', compact(
            'landingPage',
            'views',
            'clicks',
            'ctr',
            'pendingOrdersCount',
            'paidOrdersCount',
            'totalRevenue',
            'utmSources',
            'recentOrders',
            'recentVisits'
        ));
    }

    /**
     * Duplicate the specified landing page.
     */
    public function duplicate(LandingPage $landingPage)
    {
        $newName = 'Bản sao của ' . $landingPage->title;

        $baseSlug = $landingPage->slug;
        $newSlug = $baseSlug . '-copy';
        $slugCount = 1;
        while (LandingPage::where('slug', $newSlug)->exists()) {
            $newSlug = $baseSlug . '-copy' . $slugCount;
            $slugCount++;
        }

        $newLandingPage = $landingPage->replicate();
        $newLandingPage->title = $newName;
        $newLandingPage->slug = $newSlug;
        $newLandingPage->status = 'draft';
        $newLandingPage->published_at = null;
        $newLandingPage->save();

        return redirect()->route('admin.landing-pages.index')
            ->with('success', 'Nhân bản Landing Page thành công.');
    }
}
