<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = auth()->user();

        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Staff trying to access restricted pages → redirect to their own dashboard
        $staffRoles = ['admin', 'kasir', 'dapur'];
        if (in_array($user->role, $staffRoles)) {
            return redirect('/' . $user->role . '/dashboard')
                ->with('info', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
    }
}
