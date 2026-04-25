<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('user_id') || session('role') !== 'admin') {
            return redirect('/auth')->with('flash_message', 'Anda harus login sebagai admin.')->with('flash_type', 'danger');
        }
        return $next($request);
    }
}
