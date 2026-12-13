<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Будь ласка, увійдіть у систему.');
        }

        if (!auth()->user()->isAdmin()) {
            abort(403, 'Доступ до панелі адміністратора дозволено лише адміністраторам.');
        }

        return $next($request);
    }
}