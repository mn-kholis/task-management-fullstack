<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct()
{
    $this->middleware('auth:api', [
        'except' => ['login']
    ]);
}
    public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (!$token = auth()->attempt($credentials)) {

        return response()->json([
            'error' => 'Unauthorized'
        ], 401);
    }

    return response()->json([
        'access_token' => $token,
        'token_type' => 'bearer'
    ]);
}
    public function me()
    {
        return response()->json(auth()->user());
    }

    public function logout()
    {
        auth()->logout();

        return response()->json([
            'message' => 'Logged out'
        ]);
    }
}

