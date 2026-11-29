<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return view('dashboard.admin');
        }

        if ($user->role === 'peminjam') {
            return view('dashboard.peminjam');
        }

        abort(403, 'Role pengguna tidak dikenali.');
    }
}
