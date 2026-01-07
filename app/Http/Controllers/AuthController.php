<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validasi form
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:6'
        ]);

        // Insert ke database
        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'Register berhasil!');
    }
}
