<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminWeb
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin || ! $admin->isAdmin()) {
            return redirect()->route('admin.login');
        }

        // Selama request ini, auth() dan $request->user() membaca guard admin
        Auth::shouldUse('admin');

        return $next($request);
    }
}