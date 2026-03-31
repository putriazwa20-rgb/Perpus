<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PetugasAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('petugas.login');
    }

    public function login(Request $request)
{
    if (Auth::attempt([
        'email' => $request->email,
        'password' => $request->password,
        'role' => 'petugas'
    ])) {

        $request->session()->regenerate();

        return redirect()->route('petugas.dashboard');
    }

    return back()->with('error', 'Login gagal');
}

}