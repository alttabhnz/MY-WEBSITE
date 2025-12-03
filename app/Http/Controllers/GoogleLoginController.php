<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleLoginController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            
            // Find or create user
            $user = User::firstOrCreate(
                ['google_id' => $googleUser->id],
                [
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'avatar' => $googleUser->avatar,
                    'password' => null, // OAuth users don't have passwords
                ]
            );

            // Update user info if it changed
            $user->update([
                'name' => $googleUser->name,
                'avatar' => $googleUser->avatar,
            ]);

            // Login the user
            Auth::login($user);

            return redirect('/dashboard')->with('status', 'Successfully logged in with Google!');
            
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Failed to login with Google: ' . $e->getMessage());
        }
    }
}
