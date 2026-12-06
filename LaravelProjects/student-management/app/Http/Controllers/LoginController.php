<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $credentials=$request->validate([
            'email'=>['required','email'],
            'password'=>['required'],
        ]);

        if(Auth::attempt($credentials))
            {
                $request->session()->regenerate();

                return redirect()->route('dashboard');
            }

            //return error if credentials are incorrect
            return back()->withErrors([
                'email'=>'Invalid email or password.',
            ])->onlyInput('email');

    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();      //invalidate the current session

        $request->session()->regenerateToken();     //Rgenerate the CSRF token

        return redirect()->route('login');          //redirect to login page
    }
}
