<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // ✅ Add this
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    // public function showRegister()
    // {
    //     return view('auth.register');
    // }

    // // Show Login Form
    // public function showLogin()
    // {
    //     return view('auth.login');
    // }

    // // Handle Register
    // public function register(Request $request)
    // {
    //     $request->validate([
    //         'name'     => 'required',
    //         'email'    => 'required|email|unique:users',
    //         'password' => 'required|min:6',
    //         // 'role'     => 'required|in:admin,instructor,student,parent',
    //     ]);

    //     User::create([
    //         'name'     => $request->name,
    //         'email'    => $request->email,
    //         'password' => Hash::make($request->password),
    //         // 'role'     => $request->role,
    //     ]);

    //     return redirect('/login')->with('success', 'Registration successful. Please login.');
    // }

    // // Handle Login
    // public function login(Request $request)
    // {
    //     $credentials = $request->only('email', 'password');

    //     // if (Auth::attempt($credentials)) {
    //     //     return redirect()->route('courses.index')->with('success', 'Login successful!');
    //     // }

    //     if (Auth::attempt($credentials)) {
    //         return redirect('/dashboard');
    //     }

    //     return back()->with('error', 'Invalid credentials');
    // }

    // // Handle Logout
    // public function logout()
    // {
    //     Auth::logout();
    //     return redirect('/login');
    // }
     public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Handle Registration
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password)
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    // Show Login Form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle Login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Invalid credentials');
    }

    // Handle Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form');
    }
}
