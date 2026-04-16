<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function signin(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if(!auth()->attempt($data)) {
            return back()->withErrors(['email' => 'Invalid credentials!']);
        }

        session()->regenerate();
        session()->flash('status', 'Login successful');
        return redirect('/admin/dashboard');
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function logout()
    {
        session()->invalidate();
        session()->regenerateToken();
        session()->flash('status', 'Logout successful');
        return redirect('admin/login');
    }
}
