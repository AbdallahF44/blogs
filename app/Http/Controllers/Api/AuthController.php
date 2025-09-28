<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;


class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (!$token = JWTAuth::attempt($credentials))
            return response()->json(['error' => 'Invalid credentials'], 401);
        return response()->json(['token' => $token]);
    }

    public function me()
    {
        $user = auth()->user();
        if ($user)
            return response()->json($user->load('posts'));
        return response()->json('Auth Required');
    }

    public function logout()
    {
        auth()->logout();
        return response()->json(['message' => 'Successfully logged out']);
    }
}
