<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function home(Request $request)
    {
        $role = $request->user()->role;

        if ($role === 'admin') {
            return redirect()->route('Admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    }

    public function admin()
    {
        return view('dashboard.admin');
    }

    public function user()
    {
        return view('dashboard.user');
    }
}
