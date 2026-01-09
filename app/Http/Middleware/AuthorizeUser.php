<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthorizeUser
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(401, 'Belum login');
        }

        if (!in_array($user->level->level_kode, $roles)) {
            abort(403, 'Kamu tidak punya akses');
        }

        return $next($request);
    }
}
