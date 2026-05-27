<?php

namespace Tests\Feature;

use Tests\TestCase;

class TokenControllerTest extends TestCase
{
    public function test_generate_token_requires_secret(): void
    {
        config(['services.token_issue.secret' => 'test-secret']);

        $response = $this->postJson('/api/generate-token', [
            'name' => 'Test User',
        ]);

        $response->assertStatus(422);
    }

    public function test_generate_token_rejects_invalid_secret(): void
    {
        config(['services.token_issue.secret' => 'test-secret']);

        $response = $this->postJson('/api/generate-token', [
            'name' => 'Test User',
            'secret' => 'wrong-secret',
        ]);

        $response->assertStatus(401);
    }

    public function test_generate_token_succeeds_with_valid_secret(): void
    {
        config(['services.token_issue.secret' => 'test-secret']);

        $response = $this->postJson('/api/generate-token', [
            'name' => 'Test User',
            'secret' => 'test-secret',
        ]);

        $response->assertStatus(201)
            ->assertJson(['message' => 'Token issued successfully.'])
            ->assertCookie('auth_token');
    }
}
