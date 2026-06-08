<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 📄 show login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // 📄 show register page
    public function showRegister()
    {
        return view('auth.register');
    }

    // 🟢 REGISTER
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'employe', // default role
        ]);

        return redirect('/login');
    }

    // 🔵 LOGIN
   public function login(Request $request)
{
    $credentials = $request->only('email','password');

    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        $user = Auth::user(); // 👈 هنا كتاخذ user

        if ($user && $user->role === 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/documents');
    }

    return back()->with('error', 'Login failed');
}

    // 🔴 LOGOUT
    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');
    }


    
}
















































































































