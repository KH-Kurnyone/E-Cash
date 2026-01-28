<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cek = $request->validate([
            'username'   => 'required',
            'password'   => 'required'
        ]);

        if (Auth::attempt($cek)) {
            $request->session()->regenerate();
            $user = auth()->user();
            $level = $user->role;
            if ($level == 'Anak' || $level == 'Ortu') {
                return redirect()->intended('/keuangan')->with('loginSuccess', 'Selamat Datang Di E-Cash');
            } 
        } else {
            return back()->with('loginError', 'Username / Password Salah!');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect('/');
    }
}
