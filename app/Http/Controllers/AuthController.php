<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function loginForm(){
        return view('login');
    }

    public function authenticate(Request $request){
        $credentials = $request->validate([
            'email'=>'required|email',
            'password' => 'required',
        ], [],[]);

        if (Auth::attempt($request->only('email', 'password'))){
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

        return back()->withErrors([
            'email' => "Email atau Password salah",
        ], 'login');
    }


    public function registerForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
       $request->validateWithBag('register', [ 
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.min'      => 'Password minimal 8 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
            'email.unique'      => 'Email sudah terdaftar.',
            'name.required'     => 'Nama wajib diisi.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
