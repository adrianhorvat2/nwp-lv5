<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\TaskController;
class NastavnikMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isNastavnik()) {
            abort(403, 'Samo nastavnici mogu pristupiti ovoj stranici.');
        }

        return $next($request);
    }
}