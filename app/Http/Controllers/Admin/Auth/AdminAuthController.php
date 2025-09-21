<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
            return view('auth.admin_auth');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        

        // Retrieve the admin user based on the provided email
        $adminUser = Admin::where('email', $credentials['email'])->first();
        // dd($adminUser);
        // If the user exists and the password matches
        if ($adminUser && Hash::check($credentials['password'], $adminUser->password)) {
            // Manually log in the admin user
            Auth::guard('admin')->login($adminUser);

            // Redirect the admin to the intended dashboard
            return redirect()->intended(route('admin.home'));
        }

        // If the authentication fails, redirect back to the login page with an error message
        return redirect()->route('admin.login')->with('error', 'Invalid credentials');
    }


    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}
