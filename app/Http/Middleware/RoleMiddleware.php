<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            return redirect()->route('login')->with('error', 'Akun Anda dinonaktifkan. Hubungi Admin.');
        }

        if (!empty($roles)) {
            $hasAccess = false;
            if (in_array('above_member', $roles, true) && $user->isAboveMember()) {
                $hasAccess = true;
            } elseif ($user->hasAnyRole($roles)) {
                $hasAccess = true;
            }

            if (!$hasAccess) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['error' => 'Wewenang ini memerlukan hak akses Leader, Foreman, atau Admin.'], 403);
                }
                return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki hak akses untuk aksi tersebut.');
            }
        }

        return $next($request);
    }
}