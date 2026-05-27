<?php

namespace App\Services;

use App\Interfaces\TicketRepositoryInterface;
use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Application service for ticket use-cases. Delegates persistence to the repository;
 * add business rules (notifications, ownership checks, etc.) here as the app grows.
 */
class TicketService
{
    protected $ticketRepository;

    public function __construct(TicketRepositoryInterface $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
    }

    public function getAllTickets(int $perPage = 20): LengthAwarePaginator
    {
        return $this->ticketRepository->all($perPage);
    }

    public function getTicketById(string $id): Ticket
    {
        return $this->ticketRepository->find($id);
    }

    public function createTicket(array $data): Ticket
    {
        return $this->ticketRepository->create($data);
    }

    public function updateTicket(string $id, array $data): Ticket
    {
        return $this->ticketRepository->update($id, $data);
    }

    public function deleteTicket(string $id): bool
    {
        return $this->ticketRepository->delete($id);
    }
}
