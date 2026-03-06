<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ticket\StoreTicketRequest;
use App\Http\Requests\Ticket\UpdateTicketRequest;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function store(StoreTicketRequest $request, Event $event): JsonResponse
    {
        if (! $this->canManageEvent($request->user(), $event)) {
            return response()->json([
                'message' => 'Forbidden. You can only manage tickets for your own event.',
            ], 403);
        }

        $ticket = $event->tickets()->create($request->validated());
        $ticket->load('event:id,title,created_by');

        return response()->json([
            'message' => 'Ticket created successfully.',
            'data' => $ticket,
        ], 201);
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): JsonResponse
    {
        $ticket->load('event:id,created_by');

        if (! $this->canManageEvent($request->user(), $ticket->event)) {
            return response()->json([
                'message' => 'Forbidden. You can only manage tickets for your own event.',
            ], 403);
        }

        $ticket->update($request->validated());
        $ticket->load('event:id,title,created_by');

        return response()->json([
            'message' => 'Ticket updated successfully.',
            'data' => $ticket,
        ]);
    }

    public function destroy(Request $request, Ticket $ticket): JsonResponse
    {
        $ticket->load('event:id,created_by');

        if (! $this->canManageEvent($request->user(), $ticket->event)) {
            return response()->json([
                'message' => 'Forbidden. You can only manage tickets for your own event.',
            ], 403);
        }

        $ticket->delete();

        return response()->json([
            'message' => 'Ticket deleted successfully.',
        ]);
    }

    private function canManageEvent(User $user, Event $event): bool
    {
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        return $user->role === User::ROLE_ORGANIZER && $event->created_by === $user->id;
    }
}

