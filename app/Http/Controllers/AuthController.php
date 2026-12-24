<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\LoyaltyService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request, LoyaltyService $loyalty, NotificationService $notifier)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone_wa' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'referral_code_input' => ['nullable', 'string', 'max:20'],
        ], [
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $referredBy = null;
        if (!empty($validated['referral_code_input'])) {
            $refUser = User::where('referral_code', strtoupper(trim($validated['referral_code_input'])))->first();
            $referredBy = $refUser?->id;
        }

        $user = DB::transaction(function () use ($validated, $referredBy, $loyalty) {
            do {
                $refCode = 'BG' . strtoupper(Str::random(6));
            } while (User::where('referral_code', $refCode)->exists());

            $newUser = User::create([
                'name' => $validated['name'],
                'phone_wa' => $validated['phone_wa'],
                'email' => strtolower($validated['email']),
                'password' => Hash::make($validated['password']),
                'role' => 'pelanggan',
                'membership_tier' => 'acoustic',
                'points_balance' => 0,
                'referral_code' => $refCode,
                'referred_by' => $referredBy,
            ]);

            $loyalty->awardRegistrationBonus($newUser);
            return $newUser;
        });

        $notifier->send(
            $user->email,
            'Selamat Datang di Bilary Guitar!',
            "Halo {$user->name},\n\nAkun member Bilary Guitar Anda aktif dengan tier Acoustic dan bonus +5 poin loyalitas.\nKode referral Anda: {$user->referral_code}\nGunakan kode NEWMEMBER20 saat checkout untuk diskon 20% pesanan pertama.\n\nSalam musik,\nBilary Guitar",
            'welcome',
            $user
        );

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Anda memperoleh +5 poin awal. Silakan login.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt(['email' => strtolower($credentials['email']), 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();
        if ($user->isAdminOrOwner()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('profile.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun.');
    }
}
