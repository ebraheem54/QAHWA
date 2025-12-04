<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $nameParts = explode(' ', $googleUser->getName(), 2);
        $firstName = $nameParts[0] ?? '';
        $lastName = $nameParts[1] ?? '';

        $user = User::firstOrCreate([
            'email' => $googleUser->getEmail(),
        ], [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'password' => null,
            'profile_photo' => $googleUser->getAvatar(), // nullable, so it's safe
        ]);

        $user->tokens()->delete();
        $token = $user->createToken('google-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

}
