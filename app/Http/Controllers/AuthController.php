<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (session('authenticated')) {
            return redirect()->route('dashboard');
        }
        
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Hardcoded credentials for demo
        if ($request->email === 'demo@example.com' && $request->password === 'demo123') {
            session(['authenticated' => true, 'user_email' => $request->email]);
            return redirect()->route('dashboard')->with('success', 'Login successful!');
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    public function logout(): RedirectResponse
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }
}
