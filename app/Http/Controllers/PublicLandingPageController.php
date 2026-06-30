<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use App\Models\LandingPageVisit;
use Illuminate\Http\Request;

class PublicLandingPageController extends Controller
{
    /**
     * Display public index / home page.
     */
    public function index()
    {
        $courses = \App\Models\Course::where('status', 'active')
            ->withCount(['lessons', 'enrollments'])
            ->orderBy('created_at', 'desc')
            ->get();
        $categories = \App\Models\CourseCategory::orderBy('name', 'asc')->get();
        return view('public.home', compact('courses', 'categories'));
    }

    /**
     * Display the public course listing page (with filters & pagination).
     */
    public function courses(Request $request)
    {
        $query = \App\Models\Course::where('status', 'active')
            ->withCount(['lessons', 'enrollments']);

        // Search by name
        if ($search = trim((string) $request->input('q'))) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Price filter: free / premium
        $price = $request->input('price');
        if ($price === 'free') {
            $query->where(function ($q) {
                $q->where('price', 0)->orWhere('sale_price', 0);
            });
        } elseif ($price === 'premium') {
            $query->where('price', '>', 0)->where(function ($q) {
                $q->whereNull('sale_price')->orWhere('sale_price', '>', 0);
            });
        }

        // Difficulty filter
        if ($level = $request->input('level')) {
            $query->where('difficulty_level', $level);
        }

        // Sort
        switch ($request->input('sort')) {
            case 'price_asc':
                $query->orderByRaw('COALESCE(NULLIF(sale_price, 0), price) asc');
                break;
            case 'price_desc':
                $query->orderByRaw('COALESCE(NULLIF(sale_price, 0), price) desc');
                break;
            case 'popular':
                $query->orderBy('enrollments_count', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $courses = $query->paginate(8)->withQueryString();

        return view('public.courses', compact('courses'));
    }

    /**
     * Display the public course detail page.
     */
    public function courseDetail($slug)
    {
        $course = \App\Models\Course::where('slug', $slug)
            ->where('status', 'active')
            ->with(['modules.lessons', 'landingPage', 'landingPages'])
            ->withCount(['lessons', 'enrollments'])
            ->firstOrFail();

        // Resolve the landing page slug to send buyers to the existing checkout flow.
        $checkoutSlug = optional($course->landingPage)->slug
            ?? optional($course->landingPages->firstWhere('status', 'published'))->slug
            ?? optional($course->landingPages->first())->slug;

        // Check if student is logged in and enrolled in this course
        $student = session()->has('customer_id') ? \App\Models\Customer::find(session('customer_id')) : null;
        $isEnrolled = $student ? $student->enrollments()->where('course_id', $course->id)->where('status', 'active')->exists() : false;

        // A few related courses (same difficulty, excluding current).
        $related = \App\Models\Course::where('status', 'active')
            ->where('id', '!=', $course->id)
            ->when($course->difficulty_level, fn ($q) => $q->where('difficulty_level', $course->difficulty_level))
            ->withCount(['lessons', 'enrollments'])
            ->latest()
            ->take(3)
            ->get();

        return view('public.course_detail', compact('course', 'checkoutSlug', 'related', 'isEnrolled'));
    }

    /**
     * Resolve and render a public landing page.
     */
    public function show(Request $request, $slug)
    {
        // Find published landing page
        $landingPage = LandingPage::where('slug', $slug)
            ->where('status', 'published')
            ->first();

        // 404 if not found
        if (!$landingPage) {
            abort(404, 'Trang Landing Page không tồn tại hoặc chưa được xuất bản.');
        }

        // Track visitor
        $ref = $request->query('ref') ?? $request->query('affiliate_ref');

        LandingPageVisit::create([
            'landing_page_id' => $landingPage->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referrer' => $request->headers->get('referer'),
            'utm_source' => $request->query('utm_source'),
            'utm_medium' => $request->query('utm_medium'),
            'utm_campaign' => $request->query('utm_campaign'),
            'utm_content' => $request->query('utm_content'),
            'utm_term' => $request->query('utm_term'),
            'affiliate_ref' => $ref,
            'visited_at' => now(),
        ]);

        return view('public.landing_page_render', compact('landingPage'));
    }
}
