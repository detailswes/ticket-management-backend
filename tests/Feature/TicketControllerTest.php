<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Str;
use Tests\TestCase;

class TicketControllerTest extends TestCase
{
    private function actingWithToken(): string
    {
        $user = new User();
        $user->id = (string) Str::uuid();
        $user->name = 'Test User';
        $user->save();

        return $user->createToken('test')->plainTextToken;
    }

    public function test_tickets_index_requires_authentication(): void
    {
        $this->getJson('/api/tickets')->assertStatus(401);
    }

    public function test_can_create_and_list_ticket(): void
    {
        $token = $this->actingWithToken();

        $create = $this->withToken($token)->postJson('/api/tickets', [
            'title' => 'Test ticket',
            'description' => 'Test description',
            'status' => 'open',
        ]);

        $create->assertStatus(201)
            ->assertJsonPath('message', 'Ticket created successfully.')
            ->assertJsonPath('data.title', 'Test ticket')
            ->assertJsonPath('data.status', 'Open');

        $list = $this->withToken($token)->getJson('/api/tickets');

        $list->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_can_show_update_and_delete_ticket(): void
    {
        $token = $this->actingWithToken();

        $ticket = Ticket::create([
            'title' => 'Show me',
            'description' => 'Details',
            'status' => 'open',
        ]);

        $this->withToken($token)
            ->getJson("/api/tickets/{$ticket->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.title', 'Show me');

        $this->withToken($token)
            ->putJson("/api/tickets/{$ticket->id}", ['status' => 'closed'])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Ticket updated successfully.')
            ->assertJsonPath('data.status', 'Closed');

        $this->withToken($token)
            ->deleteJson("/api/tickets/{$ticket->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Ticket deleted successfully.');
    }
}
