<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLoginDemo
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            config('app.demo_auto_login')
            && ! Auth::check()
            && in_array($request->method(), ['GET', 'HEAD'], true)
            && ! $request->routeIs([
                'login',
                'logout',
                'register',
                'password.request',
                'password.email',
                'password.reset',
                'password.store',
                'verification.notice',
                'verification.verify',
                'verification.send',
                'password.confirm',
            ])
        ) {
            $demo = User::where('email', 'demo@example.com')->first();

            if ($demo) {
                Auth::login($demo);

                if ($request->hasSession()) {
                    $request->session()->regenerate();
                }
            }
        }

        return $next($request);
    }
}
