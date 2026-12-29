<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureIamAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check() || Auth::user()->role !== 'administrateur') {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Acces reserve aux administrateurs IAM.']);
        }

        return $next($request);
    }
}
