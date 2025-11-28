<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index() {
        return view('auth.register');
    }


    public function indexLogin() {
        return view('auth.login');
    }


    public function register(Request $request) {
        $data = $request->validate([
            'username' => 'required',
            'email' =>'required',
            'password' => 'required'
        ]);


        User::create($data);
        return redirect('/login');

    }
    public function login(Request $request) {
        $data = $request->only('email', 'password');


        if (!Auth::attempt($data)) {
             return back()->withErrors([
            'login_error' => 'Email atau password salah!'
             ]);
        }

          $request->session()->regenerate();
if (Auth::user()->role === 'admin') {
    return redirect()->route('trains.index')->with('success', 'Login berhasil sebagai Admin!');
}

if (Auth::user()->role === 'member') {
    return redirect()->route('trains.search')->with('success', 'Login berhasil sebagai Member!');
}

// fallback kalau role tidak dikenali
return redirect()->route('login')->with('error', 'Role tidak dikenali!');

    }



    public function logout(Request $request) {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('login');
    }
}
