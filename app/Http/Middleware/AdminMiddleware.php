<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Admin;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login')->with('error', 'يجب تسجيل الدخول أولاً للوصول للوحة التحكم.');
        }

        $admin = Admin::find(session('admin_id'));
        if (!$admin) {
            session()->forget('admin_id');
            return redirect()->route('admin.login')->with('error', 'يجب تسجيل الدخول أولاً للوصول للوحة التحكم.');
        }

        // Share admin data with views if needed
        view()->share('currentAdmin', $admin);

        return $next($request);
    }
}
