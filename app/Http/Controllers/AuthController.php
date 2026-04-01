<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('index');
    }

    public function login(Request $request)
    {
        $role = $request->role;
        
        if ($role === 'admin') {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
                'role' => 'required|in:mahasiswa,admin,dosen'
            ]);
            
            if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => $credentials['role']])) {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            }
        } elseif ($role === 'dosen') {
            $credentials = $request->validate([
                'nip' => 'required',
                'fakultas' => 'required|in:IF,SI',
                'password' => 'required',
                'role' => 'required|in:mahasiswa,admin,dosen'
            ]);
            
            if (Auth::attempt(['nip' => $credentials['nip'], 'fakultas' => $credentials['fakultas'], 'password' => $credentials['password'], 'role' => 'dosen'])) {
                $request->session()->regenerate();
                return redirect()->route('dosen.dashboard');
            }
        } else {
            $credentials = $request->validate([
                'nim' => 'required',
                'password' => 'required',
                'role' => 'required|in:mahasiswa,admin,dosen'
            ]);
            
            if (Auth::attempt(['nim' => $credentials['nim'], 'password' => $credentials['password'], 'role' => $credentials['role']])) {
                $request->session()->regenerate();
                return redirect()->route('mahasiswa.dashboard');
            }
        }

        return back()->withErrors([
            'login' => 'Login gagal. Periksa kredensial dan role Anda.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}