<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lets a request through only when the signed-in user's role may open the given admin page.
 * Use as "access:<key>" with a key from App\Support\AdminAccess.
 */
class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next, string $page): Response
    {
        if ($request->user()?->canAccess($page)) {
            return $next($request);
        }

        return Inertia::render('Admin/Forbidden')
            ->toResponse($request)
            ->setStatusCode(Response::HTTP_FORBIDDEN);
    }
}
