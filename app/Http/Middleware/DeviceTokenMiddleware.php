<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserDevice;
use Carbon\Carbon;

class DeviceTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            $token = $request->cookie('crushing_device_token');
            if ($token) {
                $device = UserDevice::with('user')
                    ->where('device_token', $token)
                    ->where('is_active', true)
                    ->first();

                if ($device && $device->user && $device->user->is_active) {
                    Auth::login($device->user, true);
                    $device->update(['last_seen_at' => Carbon::now()]);
                    $device->user->update(['last_login_at' => Carbon::now()]);
                }
            }
        }

        return $next($request);
    }
}