<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetugasLoginController extends Controller
{
    public function form()
    {
        return view('auth.petugas-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // login pakai guard petugas
        if (Auth::guard('petugas')->attempt($credentials)) {
    request()->session()->regenerate();
    return redirect('/petugas/dashboard');
}


        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }
}
