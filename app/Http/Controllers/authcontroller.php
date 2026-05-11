<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class authcontroller extends Controller
{
    //
    public function login()
    {
        return view('login');
    }

    public function loginPost(Request $request)
    {
        // var_dump($request->all());
        // exit();

        $data = $request->all();
        // exit();

        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);

            return redirect()->route('dashboard');

        }

        return back()->withErrors([
            'email' => 'Email atau katasandi tidak sesuai',
        ])->onlyInput('email');
    }

    public function daftar()
    {
        return view('daftar');
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
