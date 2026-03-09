<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // CEK APAKAH USER LOGIN
        if (!Auth::check()) {
            Log::warning('CheckRole: User not authenticated');
            return redirect()->route('login');
        }

        $user = Auth::user();

        // CEK APAKAH ROLE SESUAI
        if (!in_array($user->role, $roles)) {
            Log::warning('CheckRole: Unauthorized access', [
                'user_role' => $user->role,
                'required_roles' => $roles,
                'url' => $request->url()
            ]);
            abort(403, 'Anda tidak memiliki akses ke halaman ini. Role Anda: ' . $user->role);
        }

        return $next($request);
    }
}
