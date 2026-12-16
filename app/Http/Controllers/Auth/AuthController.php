<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\OccupationOption;
use App\Models\UserPreference;
use App\Models\UserProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => "Akun Anda berstatus {$user->account_status}. Silakan hubungi administrator."])
                ->onlyInput('email');
        }

        $user->forceFill(['last_login_at' => now()])->save();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register', [
            'occupations' => OccupationOption::query()->where('is_active', true)->orderBy('label')->get(),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'occupation' => [
                'required',
                Rule::exists('occupation_options', 'slug')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'primary_goal' => ['nullable', 'string', 'max:150'],
            'productive_start' => ['nullable', 'date_format:H:i'],
            'productive_end' => ['nullable', 'date_format:H:i'],
            'preferred_focus_duration' => ['nullable', 'integer', 'min:10', 'max:120'],
            'preferred_break_duration' => ['nullable', 'integer', 'min:3', 'max:60'],
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'password_hash' => Hash::make($validated['password']),
                'role' => 'user',
                'account_status' => 'active',
                'last_login_at' => now(),
            ]);

            UserProfile::create([
                'user_id' => $user->user_id,
                'occupation' => $validated['occupation'],
                'primary_goal' => $validated['primary_goal'] ?? null,
                'productive_start' => $validated['productive_start'] ?? '09:00',
                'productive_end' => $validated['productive_end'] ?? '17:00',
                'timezone' => 'Asia/Jakarta',
            ]);

            UserPreference::create([
                'user_id' => $user->user_id,
                'preferred_focus_duration' => $validated['preferred_focus_duration'] ?? 25,
                'preferred_break_duration' => $validated['preferred_break_duration'] ?? 5,
                'reminder_enabled' => true,
                'daily_checkin_enabled' => true,
                'weekly_report_enabled' => true,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('status', 'Selamat datang di RITME! Profil dan preferensi awal Anda telah siap.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Anda telah keluar dari sesi RITME.');
    }
}
