<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->status !== 'Active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Your account is inactive. Please contact an administrator.',
                    'account_inactive' => true,
                ], 401);
            }

            return redirect()
                ->route('login')
                ->with('error', 'Your account is inactive. Please contact an administrator.');
        }

        return $next($request);
    }
}
