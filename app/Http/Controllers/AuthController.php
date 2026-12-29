<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CustomerProfile;
use App\Models\MitraProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Services\FirebaseAuthService;
use Throwable;

class AuthController extends Controller
{
    // HALAMAN REGISTER
    public function showRegister()
    {
        return view('auth.register');
    }

    // PROSES REGISTER
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:customer,mitra',
        ]);

        $firebaseUid = null;

        try {
            $firebaseUid = app(FirebaseAuthService::class)->registerUser(
                $validated['email'],
                $validated['password'],
                $validated['name']
            );

            $user = DB::transaction(function () use ($validated, $firebaseUid) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'password' => Hash::make($validated['password']),
                    'role' => $validated['role'],
                    'status' => 'active',
                    'firebase_uid' => $firebaseUid,
                ]);

                if ($user->role === 'customer') {
                    CustomerProfile::create([
                        'user_id' => $user->id,
                    ]);
                }

                if ($user->role === 'mitra') {
                    MitraProfile::create([
                        'user_id' => $user->id,
                    ]);
                }

                return $user;
            });
        } catch (Throwable $exception) {
            if ($firebaseUid) {
                try {
                    app(FirebaseAuthService::class)->deleteUser($firebaseUid);
                } catch (Throwable) {
                }
            }

            report($exception);

            return back()->withErrors([
                'email' => 'Registrasi Firebase gagal. Periksa konfigurasi Firebase atau coba lagi.',
            ])->onlyInput('email');
        }

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // HALAMAN LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            $firebaseUid = app(FirebaseAuthService::class)->login(
                $credentials['email'],
                $credentials['password']
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'email' => 'Email atau password tidak sesuai.',
            ])->onlyInput('email');
        }

        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Akun belum terdaftar di sistem Laravel.',
            ])->onlyInput('email');
        }

        if (!$user->firebase_uid) {
            $user->update(['firebase_uid' => $firebaseUid]);
        }

        if ($user->status !== 'active') {
            return back()->withErrors([
                'email' => 'Akun kamu tidak aktif. Silakan hubungi Admin.',
            ])->onlyInput('email');
        }

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}