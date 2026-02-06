<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // Show login page
    public function showLogin()
    {
        return view('login');
    }

    // Handle login form submission
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = DB::table('users')->where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('user_id', $user->id);
            return redirect()->route('welcome');
        } else {
            return back()->with('error', 'Invalid Email or Password');
        }
    }

    // Show welcome page
    public function welcome()
    {
        if (!Session::has('user_id')) {
            return redirect()->route('login');
        }
        return view('welcome');
    }

    // Logout
    public function logout()
    {
        Session::forget('user_id');
        return redirect()->route('login');
    }
}
