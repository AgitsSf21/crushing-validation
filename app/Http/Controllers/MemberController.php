<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('npk', 'like', "%$s%")
                  ->orWhere('username', 'like', "%$s%")
                  ->orWhere('full_name', 'like', "%$s%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('role')->orderBy('username')->paginate(20);

        return view('members.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'npk' => 'required|string|max:50|unique:users,npk',
            'username' => 'required|string|max:50|unique:users,username',
            'full_name' => 'required|string|max:100',
            'role' => 'required|string|in:admin,operator,pulling,leader,viewer,maris',
            'password' => 'required|string|min:4',
        ]);

        User::create([
            'npk' => $request->npk,
            'username' => $request->username,
            'full_name' => $request->full_name,
            'nickname' => $request->nickname ?? $request->username,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        return back()->with('success', 'Pengguna ' . $request->username . ' (' . $request->npk . ') berhasil ditambahkan.');
    }

    public function toggleActive($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', 'Akun ' . $user->username . ' berhasil ' . $statusText . '.');
    }
}