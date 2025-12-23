<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
     * Login logic goes here.
     * This typically includes validating the request,
     * checking user credentials, and returning a response.
     */

    public function login(Request $request){
        // Validate the request
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Attempt to find the user
        $user = User::where('email', $validated['email'])->first();

        // Check if user exists and password matches
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'code' => 401,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Create a new token for the user
        $token = $user->createToken('auth_token')->accessToken;

        // Return a successful response
        return response()->json([
            'success' => true,
            'code' => 200,
            'data' => [
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer',
            ],
            'message' => 'User logged in successfully'
        ], 200);
    }

    public function logout(Request $request){
        $request->user()->token()->revoke();

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'User logged out successfully'
        ], 200);
    }
}
