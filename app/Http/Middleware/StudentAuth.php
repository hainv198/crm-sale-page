<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Customer;

class StudentAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('customer_id')) {
            return redirect()->route('student.login')->with('error', 'Vui lòng đăng nhập để tiếp tục học tập!');
        }

        $customer = Customer::find(session('customer_id'));
        if (!$customer) {
            session()->forget('customer_id');
            return redirect()->route('student.login')->with('error', 'Tài khoản không tồn tại.');
        }

        // Update student activity timestamp (throttled to once every 5 minutes to reduce database write overhead)
        if (!$customer->last_active_at || $customer->last_active_at->diffInMinutes(now()) >= 5) {
            $customer->update(['last_active_at' => now()]);
        }

        // Share student data with all views in student portal
        view()->share('currentStudent', $customer);

        return $next($request);
    }
}
