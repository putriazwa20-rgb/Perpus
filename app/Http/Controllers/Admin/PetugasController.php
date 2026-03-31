<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = User::where('role', 'petugas')->get();
        return view('admin.petugas.index', compact('petugas'));
    }

    

    public function destroy($id)
{
    $petugas = User::findOrFail($id);
    $petugas->delete();

    return redirect()->route('admin.petugas.index')
        ->with('success','Petugas berhasil dihapus');
}

    public function showLogin()
{
    return view('petugas.login');
}

public function login(Request $request)
{
    $credentials = $request->only('email','password');

    if(Auth::attempt($credentials)){
        if(auth()->user()->role == 'petugas'){
            return redirect('/petugas/dashboard');
        }

        Auth::logout();
        return back()->with('error','Bukan akun petugas');
    }

    return back()->with('error','Login gagal');
}
}
