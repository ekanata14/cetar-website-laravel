<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Cek Role (Opsional): Redirect ke dashboard sesuai role
                $user = Auth::user();
                if ($user->role === UserRole::SuperAdmin) {
                    return redirect('/admin/dashboard');
                } elseif ($user->role === UserRole::User) {
                    return redirect('/user/dashboard');
                }

                return redirect('/dashboard'); // Dashboard Default
            }
        }

        return $next($request);
    }
}
