<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAuthController extends Controller
{
    //
    public function showLogin()
    {
        return view('customer.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $credentials = [
            'e_mail'   => $request->email,   // 🔥 map email → e_mail
            'password' => $request->password
        ];

        if (Auth::guard('customer')->attempt($credentials, $request->filled('remember'))) {
            return redirect()->route('customer.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid customer credentials'
        ]);
    }


    public function logout()
    {
        Auth::guard('customer')->logout();
        return redirect()->route('customer.login');
    }

    public function customerDashboard()
    {
        return view('customer.dashboard.customer_dashboard');
    }
}
