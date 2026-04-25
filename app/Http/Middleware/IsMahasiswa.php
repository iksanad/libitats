<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsMahasiswa
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('user_id') || session('role') !== 'mahasiswa') {
            return redirect('/auth')->with('flash_message', 'Anda harus login sebagai mahasiswa.')->with('flash_type', 'danger');
        }
        return $next($request);
    }
}
