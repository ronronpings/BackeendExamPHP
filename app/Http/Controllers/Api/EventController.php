<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Event\StoreEventRequest;
use App\Http\Requests\Event\UpdateEventRequest;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->integer('per_page', 10);
        $perPage = max(1, min($perPage, 50));

        $events = Event::query()
            ->searchByTitle($request->query('search'))
            ->filterByDate($request->query('date'))
            ->with('creator:id,name,email', 'tickets:id,event_id,type,price,quantity')
            ->when($request->filled('location'), function ($query) use ($request) {
                $query->where('location', 'like', '%'.$request->string('location')->toString().'%');
            })
            ->latest('date')
            ->paginate($perPage);

        return response()->json([
            'message' => 'Events fetched successfully.',
            'data' => $events,
        ]);
    }

    public function show(Event $event): JsonResponse
    {
        $event->load('creator:id,name,email', 'tickets:id,event_id,type,price,quantity');

        return response()->json([
            'message' => 'Event fetched successfully.',
            'data' => $event,
        ]);
    }

    public function store(StoreEventRequest $request): JsonResponse
    {
        $event = Event::query()->create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        $event->load('creator:id,name,email');

        return response()->json([
            'message' => 'Event created successfully.',
            'data' => $event,
        ], 201);
    }

    public function update(UpdateEventRequest $request, Event $event): JsonResponse
    {
        if (! $this->canManageEvent($request->user(), $event)) {
            return response()->json([
                'message' => 'Forbidden. You can only manage your own event.',
            ], 403);
        }

        $event->update($request->validated());
        $event->load('creator:id,name,email', 'tickets:id,event_id,type,price,quantity');

        return response()->json([
            'message' => 'Event updated successfully.',
            'data' => $event,
        ]);
    }

    public function destroy(Request $request, Event $event): JsonResponse
    {
        if (! $this->canManageEvent($request->user(), $event)) {
            return response()->json([
                'message' => 'Forbidden. You can only manage your own event.',
            ], 403);
        }

        $event->delete();

        return response()->json([
            'message' => 'Event deleted successfully.',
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

