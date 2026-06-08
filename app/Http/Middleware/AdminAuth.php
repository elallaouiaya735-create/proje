<?php

// app/Http/Middleware/AdminAuth.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    public function handle($request, Closure $next)
{
    if (!Auth::guard('admin')->check()) {
        return redirect()->route('login');
    }

    return $next($request);
}
}
