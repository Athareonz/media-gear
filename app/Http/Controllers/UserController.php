<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Menampilkan daftar akun Peminjam
    public function index()
    {
        $users = User::where('company_id', auth()->user()->company_id)
            ->where('role', 'peminjam')
            ->latest()
            ->get();

        return view('users.index', compact('users'));
    }

    // Menampilkan formulir tambah Peminjam
    public function create()
    {
        return view('users.create');
    }

    // Menyimpan akun Peminjam
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username'),
            ],
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'company_id' => auth()->user()->company_id,
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => $validated['password'],
            'role' => 'peminjam',
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Akun Peminjam berhasil dibuat!');
    }
}
