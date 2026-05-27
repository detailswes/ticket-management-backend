<?php

namespace App\Interfaces;

use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TicketRepositoryInterface
{
    public function all(int $perPage = 20): LengthAwarePaginator;

    public function find(string $id): Ticket;

    public function create(array $data): Ticket;

    public function update(string $id, array $data): Ticket;

    public function delete(string $id): bool;
}
