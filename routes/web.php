<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\PublicLandingPageController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ThankYouController;
use App\Http\Controllers\SepayWebhookController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

// Authentication routes
Route::get('/signin', function () {
    return redirect()->route('login');
});
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/login/otp/send', [LoginController::class, 'sendOtp'])->middleware('throttle:3,1')->name('login.otp.send');
Route::post('/login/otp/verify', [LoginController::class, 'verifyOtp'])->middleware('throttle:5,1')->name('login.otp.verify');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Forgot password routes
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Admin routes (protected by auth)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('courses', CourseController::class);
    Route::post('courses/{course}/duplicate', [CourseController::class, 'duplicate'])->name('courses.duplicate');
    Route::resource('course-categories', \App\Http\Controllers\Admin\CourseCategoryController::class);

    // Dynamic Course modules & lessons
    Route::post('courses/{course}/modules', [\App\Http\Controllers\Admin\CourseModuleController::class, 'store'])->name('courses.modules.store');
    Route::put('course-modules/{module}', [\App\Http\Controllers\Admin\CourseModuleController::class, 'update'])->name('courses.modules.update');
    Route::post('courses/{course}/modules/reorder', [\App\Http\Controllers\Admin\CourseModuleController::class, 'reorder'])->name('courses.modules.reorder');
    Route::delete('course-modules/{module}', [\App\Http\Controllers\Admin\CourseModuleController::class, 'destroy'])->name('courses.modules.destroy');
    Route::post('course-modules/{module}/lessons', [\App\Http\Controllers\Admin\CourseLessonController::class, 'store'])->name('courses.lessons.store');
    Route::post('courses/{course}/lessons/reorder', [\App\Http\Controllers\Admin\CourseLessonController::class, 'reorder'])->name('courses.lessons.reorder');
    Route::put('course-lessons/{lesson}', [\App\Http\Controllers\Admin\CourseLessonController::class, 'update'])->name('courses.lessons.update');
    Route::delete('course-lessons/{lesson}', [\App\Http\Controllers\Admin\CourseLessonController::class, 'destroy'])->name('courses.lessons.destroy');
    
    // Users CRUD
    Route::resource('users', UserController::class);
    
    // Profile Management
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Landing pages CRUD
    Route::post('landing-pages/{landing_page}/publish', [LandingPageController::class, 'publish'])->name('landing-pages.publish');
    Route::post('landing-pages/{landing_page}/unpublish', [LandingPageController::class, 'unpublish'])->name('landing-pages.unpublish');
    Route::get('landing-pages/{landing_page}/report', [LandingPageController::class, 'report'])->name('landing-pages.report');
    Route::post('landing-pages/{landing_page}/duplicate', [LandingPageController::class, 'duplicate'])->name('landing-pages.duplicate');
    Route::resource('landing-pages', LandingPageController::class);

    // Customers CRUD & Import
    Route::get('customers/search', [CustomerController::class, 'search'])->name('customers.search');
    Route::get('customers/export', [CustomerController::class, 'export'])->name('customers.export');
    Route::get('customers/import', [CustomerController::class, 'showImport'])->name('customers.import.show');
    Route::post('customers/import', [CustomerController::class, 'handleImport'])->name('customers.import.handle');
    Route::post('customers/bulk-delete', [CustomerController::class, 'bulkDelete'])->name('customers.bulk-delete');
    Route::resource('customers', CustomerController::class);

    // Orders CRUD & Approval
    Route::post('orders/{order}/approve', [OrderController::class, 'approvePayment'])->name('orders.approve');
    Route::post('orders/bulk-delete', [OrderController::class, 'bulkDelete'])->name('orders.bulk-delete');
    Route::post('orders/bulk-approve', [OrderController::class, 'bulkApprove'])->name('orders.bulk-approve');
    Route::resource('orders', OrderController::class);

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    // System Settings CRUD
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings/update', [SettingController::class, 'update'])->name('settings.update');

    // Email Marketing Campaigns
    Route::get('email-campaigns/stats', [\App\Http\Controllers\Admin\EmailCampaignController::class, 'generalStats'])->name('email-campaigns.stats');
    Route::post('email-campaigns/{email_campaign}/sync', [\App\Http\Controllers\Admin\EmailCampaignController::class, 'syncStats'])->name('email-campaigns.sync');
    Route::resource('email-campaigns', \App\Http\Controllers\Admin\EmailCampaignController::class);

    // Course Email Triggers
    Route::resource('course-email-triggers', \App\Http\Controllers\Admin\CourseEmailTriggerController::class);

    // Course Enrollments
    Route::get('enrollments/search-customer', [\App\Http\Controllers\Admin\EnrollmentController::class, 'searchCustomer'])->name('enrollments.search-customer');
    Route::resource('enrollments', \App\Http\Controllers\Admin\EnrollmentController::class);

    // Homework Submissions Review
    Route::get('homework-submissions', [\App\Http\Controllers\Admin\HomeworkReviewController::class, 'index'])->name('homework.index');
    Route::get('homework-submissions/{submission}', [\App\Http\Controllers\Admin\HomeworkReviewController::class, 'show'])->name('homework.show');
    Route::post('homework-submissions/{submission}/grade', [\App\Http\Controllers\Admin\HomeworkReviewController::class, 'grade'])->name('homework.grade');

    // Lesson Comments Admin replies and deletion
    Route::post('lessons/{lesson}/comments', [\App\Http\Controllers\Admin\LessonCommentController::class, 'store'])->name('lessons.comments.store');
    Route::delete('lesson-comments/{comment}', [\App\Http\Controllers\Admin\LessonCommentController::class, 'destroy'])->name('lessons.comments.destroy');

});


// Root route for public learning homepage
Route::get('/', [\App\Http\Controllers\PublicLandingPageController::class, 'index'])->name('home');

// Public course listing page
Route::get('/courses', [\App\Http\Controllers\PublicLandingPageController::class, 'courses'])->name('courses.index');

// Public course detail page
Route::get('/courses/{slug}', [\App\Http\Controllers\PublicLandingPageController::class, 'courseDetail'])->name('courses.show');

// Only load test and template UI routes in non-production environments
if (config('app.env') !== 'production') {
    // calender pages
    Route::get('/calendar', function () {
        return view('pages.calender', ['title' => 'Calendar']);
    })->name('calendar')->middleware('auth');

    // profile pages
    Route::get('/profile', function () {
        return view('pages.profile', ['title' => 'Profile']);
    })->name('profile')->middleware('auth');

    // form pages
    Route::get('/form-elements', function () {
        return view('pages.form.form-elements', ['title' => 'Form Elements']);
    })->name('form-elements')->middleware('auth');

    // tables pages
    Route::get('/basic-tables', function () {
        return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
    })->name('basic-tables')->middleware('auth');

    // pages

    Route::get('/blank', function () {
        return view('pages.blank', ['title' => 'Blank']);
    })->name('blank')->middleware('auth');

    // error pages
    Route::get('/error-404', function () {
        return view('pages.errors.error-404', ['title' => 'Error 404']);
    })->name('error-404');

    // chart pages
    Route::get('/line-chart', function () {
        return view('pages.chart.line-chart', ['title' => 'Line Chart']);
    })->name('line-chart')->middleware('auth');

    Route::get('/bar-chart', function () {
        return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
    })->name('bar-chart')->middleware('auth');


    // authentication pages templates fallback
    Route::get('/signup', function () {
        return view('pages.auth.signup', ['title' => 'Sign Up']);
    })->name('signup');

    // ui elements pages
    Route::get('/alerts', function () {
        return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
    })->name('alerts')->middleware('auth');

    Route::get('/avatars', function () {
        return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
    })->name('avatars')->middleware('auth');

    Route::get('/badge', function () {
        return view('pages.ui-elements.badges', ['title' => 'Badges']);
    })->name('badges')->middleware('auth');

    Route::get('/buttons', function () {
        return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
    })->name('buttons')->middleware('auth');

    Route::get('/image', function () {
        return view('pages.ui-elements.images', ['title' => 'Images']);
    })->name('images')->middleware('auth');

    Route::get('/videos', function () {
        return view('pages.ui-elements.videos', ['title' => 'Videos']);
    })->name('videos')->middleware('auth');
}

// Public Checkout & Order routes
Route::get('/checkout/{landing_slug}', [CheckoutController::class, 'showCheckout'])->name('checkout.show');
Route::post('/checkout/{landing_slug}/submit', [CheckoutController::class, 'submitCheckout'])->middleware('throttle:10,1')->name('checkout.submit');
Route::get('/checkout/order/{order_code}', [CheckoutController::class, 'showOrderPayment'])->name('checkout.payment');
Route::get('/checkout/order/{order_code}/status', [CheckoutController::class, 'checkOrderStatus'])->name('checkout.status');

// Public Thank You route
Route::get('/thank-you/{order_code}', [ThankYouController::class, 'showThankYou'])->name('thank-you');

// Custom AI Chat widget route
Route::post('/api/ai/chat', [\App\Http\Controllers\AIChatController::class, 'sendMessage'])->name('api.ai.chat');


// Webhook for SePay
Route::post('/api/webhooks/sepay', [SepayWebhookController::class, 'handleWebhook'])->name('webhooks.sepay');

// Webhook for Brevo
Route::post('/api/webhooks/brevo', [\App\Http\Controllers\BrevoWebhookController::class, 'handle'])->name('webhooks.brevo');

// Student SSO Login route
Route::get('/sso/login', [\App\Http\Controllers\SsoController::class, 'login'])->name('sso.login');

// Public Certificate Verification route
Route::get('/certificate/verify/{id}', [\App\Http\Controllers\CertificateController::class, 'verify'])->name('certificate.verify');

// Student Authentication routes
Route::get('/student/login', [\App\Http\Controllers\StudentAuthController::class, 'showLogin'])->name('student.login');
Route::post('/student/login', [\App\Http\Controllers\StudentAuthController::class, 'sendOtp'])->name('student.login.send_otp');
Route::post('/student/login/password', [\App\Http\Controllers\StudentAuthController::class, 'loginWithPassword'])->name('student.login.password');
Route::get('/student/login/otp', [\App\Http\Controllers\StudentAuthController::class, 'showOtpForm'])->name('student.login.otp');
Route::post('/student/login/otp', [\App\Http\Controllers\StudentAuthController::class, 'verifyOtp'])->name('student.login.verify_otp');

// Student informational auth pages (OTP-based, no password)
Route::view('/student/register', 'student.auth.register')->name('student.register');
Route::view('/student/forgot-password', 'student.auth.forgot')->name('student.password.request');

// Student Authenticated routes
Route::middleware('student.auth')->group(function () {
    Route::post('/student/logout', [\App\Http\Controllers\StudentAuthController::class, 'logout'])->name('student.logout');
    Route::get('/student/dashboard', [\App\Http\Controllers\StudentDashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/student/courses/{course}', [\App\Http\Controllers\StudentDashboardController::class, 'classroomCourse'])->name('student.courses.classroom');
    Route::get('/student/lessons/{lesson}', [\App\Http\Controllers\StudentDashboardController::class, 'classroomLesson'])->name('student.lessons.classroom');
    Route::post('/student/lessons/{lesson}/complete', [\App\Http\Controllers\StudentDashboardController::class, 'completeLesson'])->name('student.lessons.complete');
    Route::post('/student/lessons/{lesson}/homework', [\App\Http\Controllers\StudentDashboardController::class, 'submitHomework'])->name('student.lessons.homework');
    Route::post('/student/lessons/{lesson}/comments', [\App\Http\Controllers\StudentDashboardController::class, 'storeComment'])->name('student.lessons.comments');
    Route::get('/student/courses/{course}/certificate', [\App\Http\Controllers\StudentDashboardController::class, 'downloadCertificate'])->name('student.courses.certificate');
    Route::get('/student/profile', [\App\Http\Controllers\StudentDashboardController::class, 'showProfile'])->name('student.profile');
    Route::post('/student/profile', [\App\Http\Controllers\StudentDashboardController::class, 'updateProfile'])->name('student.profile.update');
});

// Weiboo Template Static Demo Routes
Route::prefix('home')->group(function () {
    Route::controller(\App\Http\Controllers\HomeController::class)->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::get('/index-two','indexTwo')->name('indexTwo');
        Route::get('/index-three','indexThree')->name('indexThree');
        Route::get('/index-four','indexFour')->name('indexFour');
        Route::get('/index-five','indexFive')->name('indexFive');
        Route::get('/index-six','indexSix')->name('indexSix');
        Route::get('/index-seven','indexSeven')->name('indexSeven');
        Route::get('/index-eight','indexEight')->name('indexEight');
        Route::get('/index-nine','indexNine')->name('indexNine');
        Route::get('/index-ten','indexTen')->name('indexTen');
        Route::get('/all-category','allCategory')->name('allCategory');
        Route::get('/category','category')->name('category');
        Route::get('/external-products','externalProducts')->name('externalProducts');
        Route::get('/out-of-stock-products','outOfStockProducts')->name('outOfStockProducts');
        Route::get('/shop-five-column','shopFiveColumn')->name('shopFiveColumn');
        Route::get('/simple-products','simpleProducts')->name('simpleProducts');
        Route::get('/thank-you','thankYou')->name('thankYou');
        Route::get('/wishlist','wishlist')->name('wishlist');
        Route::get('/login','login')->name('template.login');
    });
});

Route::prefix('pages')->group(function () {
    Route::controller(\App\Http\Controllers\PagesController::class)->group(function () {
        Route::get('/about', 'about')->name('about');
        Route::get('/error-page','errorPage')->name('errorPage');
        Route::get('/faq','faq')->name('faq');
    });
});

Route::prefix('shop')->group(function () {
    Route::controller(\App\Http\Controllers\ShopController::class)->group(function () {
        Route::get('/account', 'account')->name('account');
        Route::get('/cart','cart')->name('cart');
        Route::get('/check-out','checkOut')->name('checkOut');
        Route::get('/full-width-Shop','fullWidthShop')->name('fullWidthShop');
        Route::get('/grouped-products','groupedProducts')->name('groupedProducts');
        Route::get('/product-details','productDetails')->name('productDetails');
        Route::get('/product-details2','productDetails2')->name('productDetails2');
        Route::get('/shop','shop')->name('shop');
        Route::get('/sidebar-left','sidebarLeft')->name('sidebarLeft');
        Route::get('/sidebar-right','sidebarRight')->name('sidebarRight');
        Route::get('/variable-products','variableProducts')->name('variableProducts');
    });
});

Route::prefix('blog')->group(function () {
    Route::controller(\App\Http\Controllers\BlogController::class)->group(function () {
        Route::get('/contact', 'contact')->name('contact');
        Route::get('/news','news')->name('news');
        Route::get('/newsDetails','newsDetails')->name('newsDetails');
        Route::get('/newsGrid','newsGrid')->name('newsGrid');
    });
});

// Public Dynamic Landing Pages Route (must be at the very end to avoid capturing system routes)
Route::get('/{slug}', [PublicLandingPageController::class, 'show'])->name('landing-pages.public');






















