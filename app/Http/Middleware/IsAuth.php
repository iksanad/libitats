<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('user_id')) {
            return redirect('/auth')->with('flash_message', 'Silakan login terlebih dahulu.')->with('flash_type', 'warning');
        }
        return $next($request);
    }
}
