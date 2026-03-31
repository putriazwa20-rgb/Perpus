<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
{
    $users = User::where('role', 'user')->get();

    return view('admin.users.index', compact('users'));
}

    public function destroy($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->back()->with('success', 'User berhasil dihapus');
}

public function createPetugas()
{
    return view('admin.petugas.create');
}

public function storepetugas(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
    ]);

    // Generate password random 8 karakter
    $password = Str::random(8);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'role' => 'petugas',
        'password' => Hash::make($password),
    ]);

    return redirect()->route('admin.petugas.index')
    ->with('generated_password', $password);
}

public function indexPetugas()
{
    $petugas = User::where('role','petugas')->get();
    return view('admin.petugas.index', compact('petugas'));
}

}
