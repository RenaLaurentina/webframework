<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\UserModel;              // ✅ WAJIB
use App\Models\LevelModel;             // ✅ WAJIB

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect('/');
        }
        return view('auth.login');
    }

    public function postlogin(Request $request)
    {
        if ($request->ajax()) {
            $credentials = $request->only('username', 'password');

            if (Auth::attempt($credentials)) {
                return response()->json([
                    'status' => true,
                    'message' => 'Login Berhasil',
                    'redirect' => url('/')
                ]);
            }

            return response()->json([
                'status' => false,
                'message' => 'Login Gagal'
            ]);
        }

        return redirect('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('login');
    }

    // ================= REGISTER =================

    public function register()
    {
        $level = LevelModel::all();
        return view('auth.register', compact('level'));
    }

    public function postregister(Request $request)
    {
        try {
            // ⚠️ SEMENTARA JANGAN PAKAI exists DULU
            $validated = $request->validate([
                'level_id' => 'required',
                'username' => 'required|min:4|unique:m_user,username',
                'nama' => 'required|max:100',
                'password' => 'required|confirmed|min:5',
            ]);

            UserModel::create([
                'level_id' => $validated['level_id'],
                'username' => $validated['username'],
                'nama' => $validated['nama'],
                'password' => bcrypt($validated['password']),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Registrasi berhasil',
                'redirect' => url('login')
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}