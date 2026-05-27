<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    private function actingWithToken(): array
    {
        $user = new User();
        $user->id = (string) Str::uuid();
        $user->name = 'Test User';
        $user->save();

        $token = $user->createToken('test')->plainTextToken;

        return ['token' => $token];
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('/api/me')->assertStatus(401);
    }

    public function test_me_returns_authenticated_when_token_valid(): void
    {
        $auth = $this->actingWithToken();

        $this->withToken($auth['token'])
            ->getJson('/api/me')
            ->assertStatus(200)
            ->assertJson(['authenticated' => true]);
    }

    public function test_logout_clears_auth_cookie(): void
    {
        $auth = $this->actingWithToken();

        $response = $this->withToken($auth['token'])
            ->postJson('/api/logout');

        $response->assertStatus(200)
            ->assertJson(['message' => 'Logged out successfully.']);

        $cookie = $response->headers->getCookies()[0] ?? null;
        $this->assertNotNull($cookie);
        $this->assertSame('auth_token', $cookie->getName());
        $this->assertSame('', $cookie->getValue());
    }
}
