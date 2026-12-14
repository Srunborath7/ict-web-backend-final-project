<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponseTrait;

    /**
     * Register a new user and issue a Sanctum API token.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'role' => 'nullable|in:user,student,instructor,admin',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'] ?? 'student',
            'password' => $validated['password'],
        ]);

        $token = $user->createToken('api-token')->plainTextToken;
        $cookie = Cookie::make('token', $token, 60 * 24, '/', null, false, true);

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'User registered successfully.', 201)->withCookie($cookie);
    }

    /**
     * Authenticate a user and issue a Sanctum API token.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return $this->errorResponse('Invalid email or password.', 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;
        $cookie = Cookie::make('token', $token, 60 * 24, '/', null, false, true);

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Login successful.')->withCookie($cookie);
    }

    /**
     * Return the currently authenticated user.
     */
    public function me(Request $request)
    {
        return $this->successResponse($request->user(), 'User retrieved successfully.');
    }

    /**
     * Revoke the current access token.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return $this->successResponse(null, 'Logged out successfully.')
            ->withCookie(Cookie::forget('token'));
    }
}
