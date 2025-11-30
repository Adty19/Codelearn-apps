<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SocialController extends Controller
{
    /**
     * Daftar provider yang diizinkan
     */
    protected array $allowedProviders = ['google', 'facebook'];

    /**
     * Redirect user ke penyedia (Google/Facebook)
     */
    public function redirectToProvider($provider)
    {
        // Validasi provider
        if (!in_array($provider, $this->allowedProviders)) {
            abort(404, 'Provider not supported.');
        }

        // Redirect ke halaman OAuth
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Tangani callback dari penyedia (Google/Facebook)
     */
    public function handleProviderCallback($provider)
    {
        if (!in_array($provider, $this->allowedProviders)) {
            abort(404, 'Provider not supported.');
        }

        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();
        } catch (\Exception $e) {
            Log::error("OAuth {$provider} error: " . $e->getMessage());
            return redirect('/login')->withErrors(['oauth' => 'Gagal login menggunakan ' . ucfirst($provider)]);
        }

        $email = $socialUser->getEmail();
        $name = $socialUser->getName() ?: $socialUser->getNickname();
        $avatar = $socialUser->getAvatar();

        if (!$email) {
            return redirect('/login')->withErrors([
                'email' => 'Email tidak ditemukan dari akun ' . ucfirst($provider),
            ]);
        }

        // Cek apakah user sudah ada
        $user = User::where('email', $email)->first();

        if (!$user) {
            $user = User::create([
                'name' => $name ?? 'User ' . Str::random(5),
                'email' => $email,
                'password' => bcrypt(Str::random(16)),
                'email_verified_at' => now(),
            ]);

            // Assign default role Student jika trait HasRoles tersedia
            if (method_exists($user, 'assignRole')) {
                $user->assignRole('Student');
            }
        }

        // Update avatar jika belum ada
        if (!$user->avatar && isset($avatar)) {
            $user->avatar = $avatar;
            $user->save();
        }

        // Login user
        Auth::login($user, true);

        // Redirect ke dashboard
        return redirect()->intended('/dashboard');
    }
}
