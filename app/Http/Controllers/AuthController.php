<?php

namespace App\Http\Controllers;

use App\Support\AuthCookie;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function me(Request $request)
    {
        return response()->json([
            'authenticated' => true,
            'message' => 'Session is valid.',
        ]);
    }

    public function logout()
    {
        return response()
            ->json(['message' => 'Logged out successfully.'])
            ->withCookie(AuthCookie::forget());
    }
}
