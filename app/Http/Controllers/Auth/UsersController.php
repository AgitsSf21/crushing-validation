<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    /**
     * Invalidate session, logout and redirect user back to the main AJI portal.
     * Standar PFMEA
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toPortal(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Auth::logout();

        if ($request->hasCookie('crushing_device_token')) {
            \Illuminate\Support\Facades\Cookie::queue(\Illuminate\Support\Facades\Cookie::forget('crushing_device_token'));
        }

        return redirect(config('services.portal_aji.base_url', env('API_BASE_URL', 'http://localhost:8000')));
    }
}

