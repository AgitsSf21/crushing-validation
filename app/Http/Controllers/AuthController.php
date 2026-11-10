<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\UserDevice;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username atau NPK wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($request->input('username'));
        $cleanNpk = ltrim($loginInput, '0');
        $paddedNpk = !empty($cleanNpk) && is_numeric($cleanNpk) ? str_pad($cleanNpk, 4, '0', STR_PAD_LEFT) : $loginInput;
        $password = $request->input('password');

        // Cari berdasarkan username, nickname, ATAU npk (fleksibel dengan/tanpa leading zero)
        $user = User::where('username', $loginInput)
            ->orWhere('nickname', $loginInput)
            ->orWhere('npk', $loginInput)
            ->orWhere('npk', $cleanNpk)
            ->orWhere('npk', $paddedNpk)
            ->first();

        if (!$user) {
            return back()->withInput()->with('error', 'Username/NPK atau Password salah.');
        }

        if (!$user->is_active) {
            return back()->withInput()->with('error', 'Akun Anda tidak aktif. Silakan hubungi Administrator.');
        }

        if (!Hash::check($password, $user->password)) {
            return back()->withInput()->with('error', 'Username/NPK atau Password salah.');
        }

        // Login user
        Auth::login($user, true);
        $user->update(['last_login_at' => Carbon::now()]);

        // Simpan device token cookie untuk auto-login perangkat
        $deviceToken = Str::random(64);
        UserDevice::create([
            'user_id' => $user->id,
            'device_token' => $deviceToken,
            'device_name' => substr($request->userAgent() ?? 'Unknown Device', 0, 255),
            'user_agent' => $request->userAgent(),
            'is_active' => true,
            'last_seen_at' => Carbon::now(),
        ]);

        // 1 tahun cookie
        Cookie::queue('crushing_device_token', $deviceToken, 60 * 24 * 365);

        return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali, ' . ($user->nickname ?? $user->full_name) . '!');
    }

    public function logout(Request $request)
    {
        $token = $request->cookie('crushing_device_token');
        if ($token) {
            UserDevice::where('device_token', $token)->update(['is_active' => false]);
            Cookie::queue(Cookie::forget('crushing_device_token'));
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}