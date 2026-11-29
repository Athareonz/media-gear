<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // ==========================================
    // REGISTRASI PERUSAHAAN
    // ==========================================

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_company' => 'required|string|max:255',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = DB::transaction(function () use ($validated) {

            $company = Company::create([
                'nama_company' => $validated['nama_company'],
            ]);

            return User::create([
                'company_id' => $company->id,
                'name' => $validated['username'],
                'username' => $validated['username'],
                'password' => $validated['password'],
                'role' => 'admin',
            ]);
        });

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Perusahaan berhasil didaftarkan!');
    }

    // ==========================================
    // LOGIN WEBSITE
    // ==========================================

    public function showLogin()
    {
        return view('auth.index');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'username' => 'Username atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // ==========================================
    // LOGIN API SANCTUM
    // ==========================================

    public function apiLogin(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $validated['username'])
            ->first();

        // Memeriksa username dan password
        if (
            !$user ||
            !Hash::check($validated['password'], $user->password)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah.',
            ], 401);
        }

        // Memeriksa company pengguna
        if (!$user->company_id) {
            return response()->json([
                'success' => false,
                'message' => 'Akun tidak memiliki company.',
            ], 403);
        }

        // Membuat token Sanctum
        $token = $user->createToken('mediagear-api')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login API berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'role' => $user->role,
                'company_id' => $user->company_id,
            ],
        ], 200);
    }

    // ==========================================
    // LOGOUT WEBSITE
    // ==========================================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}