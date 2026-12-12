<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BackOffice
{
    public function handle(Request $request, Closure $next, string $level = 'staff'): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->guest(route('login'));
        }

        $isStaff = in_array($user->role, ['Personnel', 'Administrateur'], true);

        if (!$isStaff) {
            abort(403, 'Accès non autorisé.');
        }

        if ($level === 'admin' && !$user->isAdmin()) {
            abort(403, 'Accès non autorisé.');
        }

        return $next($request);
    }
}