<?php

namespace App\Http\Controllers;

use App\Http\Requests\TokenRequest;
use App\Models\User;
use App\Support\AuthCookie;
use Illuminate\Support\Str;

class TokenController extends Controller
{
    public function generateToken(TokenRequest $request)
    {
        $validated = $request->validated();
        $configuredSecret = config('services.token_issue.secret');

        if (empty($configuredSecret) || $validated['secret'] !== $configuredSecret) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = new User();
        $user->id = (string) Str::uuid();
        $user->name = $validated['name'];
        $user->save();

        $tokenResult = $user->createToken($validated['name']);
        $plainTextToken = $tokenResult->plainTextToken;

        return response()
            ->json(['message' => 'Token issued successfully.'], 201)
            ->withCookie(AuthCookie::create($plainTextToken));
    }
}
