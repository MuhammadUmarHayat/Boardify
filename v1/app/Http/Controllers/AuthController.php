<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show signup form
    public function showSignup()
    {
        return view('signup');
    }

    // Handle signup
    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:200',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'Account created successfully. Please login.');
    }

    // Show login form
    public function showLogin()
    {
        return view('login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) 
        {
            //dd($user);
            session(['user_id' => $user->id, 'user_name' => $user->name]);
            return redirect('/dashboard');
        } else {
            return back()->with('error', 'Invalid email or password.');
        }
    }

    // Dashboard
    public function dashboard()
    {
        if (!session('user_id')) {
            return redirect('/login');
        }
        return view('dashboard', ['name' => session('user_name')]);
    }

    // Logout
    public function logout()
    {
        session()->flush();
        return redirect('/login')->with('success', 'Logged out successfully.');
    }
}
