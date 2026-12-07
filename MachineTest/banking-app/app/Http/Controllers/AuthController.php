<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Account;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
   
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated=$request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email:rfc,dns|unique:users,email',
            'password'=>'required|min:8|confirmed',
            'terms'=>'accepted',
        ]);

        DB::transaction(function () use ($validated){
            $user=User::create([
                'name'=>$validated['name'],
                'email'=>$validated['email'],
                'password'=>Hash::make($validated['password']),
            ]);

        Account::create([
            'user_id'=>$user->id,
            'account_number'=>$this->generateAccountNumber(),
            'balance'=>0,
        ]);
        });
        return redirect()->route('login')->with('success', 'Registration successful! Please Login.');

    }

    private function generateAccountNumber()
    {
        do{
            $number='1000'.random_int(10000000, 99999999);
        }while(Account::where('account_number',$number)->exists());

        return $number;
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
         $credentials = $request->validate([
            'email'=>'required|email:rfc,dns',
            'password'=>'required',
         ]);

         if(Auth::attempt($credentials))
            {
                $request->session()->regenerate();
                return redirect()->intended(route('home'));
            }
            return back()->withErrors([
                'email'=> 'Invalid email or password.',
            ])->onlyInput('email');

    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
      
