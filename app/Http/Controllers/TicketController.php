<?php

namespace App\Http\Controllers;

use App\Classes\ApiResponseClass;
use App\Http\Requests\TicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Http\Resources\TicketResource;
use App\Services\TicketService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    protected $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 20);
        $tickets = $this->ticketService->getAllTickets($perPage);

        return response()->json([
            'status' => 'success',
            'message' => 'Tickets retrieved successfully.',
            'data' => TicketResource::collection($tickets->items()),
            'meta' => [
                'current_page' => $tickets->currentPage(),
                'last_page' => $tickets->lastPage(),
                'per_page' => $tickets->perPage(),
                'total' => $tickets->total(),
            ],
        ], 200);
    }

    public function show(string $id)
    {
        $ticket = $this->ticketService->getTicketById($id);

        return ApiResponseClass::success(new TicketResource($ticket), 'Ticket retrieved successfully.');
    }

    public function store(TicketRequest $request)
    {
        $ticket = $this->ticketService->createTicket($request->validated());

        return ApiResponseClass::success(new TicketResource($ticket), 'Ticket created successfully.', 201);
    }

    public function update(UpdateTicketRequest $request, string $id)
    {
        $ticket = $this->ticketService->updateTicket($id, $request->validated());

        return ApiResponseClass::success(new TicketResource($ticket), 'Ticket updated successfully.');
    }

    public function destroy(string $id)
    {
        $this->ticketService->deleteTicket($id);

        return ApiResponseClass::success(null, 'Ticket deleted successfully.');
    }
}
