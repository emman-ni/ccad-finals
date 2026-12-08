<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupportTicketRequest;
use App\Http\Requests\UpdateSupportTicketRequest;
use App\Models\SupportTicket;
use App\Services\SupportTicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    public function __construct(private readonly SupportTicketService $ticketService) {}

    public function index(): JsonResponse
    {
        return response()->json($this->ticketService->all());
    }

    public function store(StoreSupportTicketRequest $request): JsonResponse|RedirectResponse
    {
        $ticket = $this->ticketService->create($request->validated());

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json(
            $this->ticketService->find($ticket),
            201
        );
    }

    public function show(SupportTicket $supportTicket): JsonResponse
    {
        return response()->json($this->ticketService->find($supportTicket));
    }

    public function update(UpdateSupportTicketRequest $request, SupportTicket $supportTicket): JsonResponse|RedirectResponse
    {
        $this->ticketService->update(
            $supportTicket,
            $request->validated()
        );

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json(
            $this->ticketService->find($supportTicket)
        );
    }

    public function destroy(Request $request, SupportTicket $supportTicket): JsonResponse|RedirectResponse
    {
        $this->ticketService->delete($supportTicket);

        if ($request->header('X-Inertia')) {
            return redirect()->route('dashboard');
        }

        return response()->json(status: 204);
    }
}
