<?php

namespace App\Repositories;

use App\Interfaces\TicketRepositoryInterface;
use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TicketRepository implements TicketRepositoryInterface
{
    public function all(int $perPage = 20): LengthAwarePaginator
    {
        return Ticket::orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function find(string $id): Ticket
    {
        return Ticket::findOrFail($id);
    }

    public function create(array $data): Ticket
    {
        return Ticket::create($data);
    }

    public function update(string $id, array $data): Ticket
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update($data);

        return $ticket;
    }

    public function delete(string $id): bool
    {
        $ticket = Ticket::findOrFail($id);

        return (bool) $ticket->delete();
    }
}
