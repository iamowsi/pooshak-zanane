<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')
                ->with('error', 'برای ورود به پنل مدیریت، ابتدا وارد حساب کاربری خود شوید.');
        }

        if (! $request->user()->isAdmin()) {
            abort(403, 'شما دسترسی لازم برای ورود به پنل مدیریت «پوشاک راشل» را ندارید.');
        }

        return $next($request);
    }
}
