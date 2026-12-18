<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $events = Event::query()
            ->where('status', EventStatus::Published)
            ->when($search, function ($query,
                $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('venue', 'like', "%{$search}%");
                });
            })
            ->withMin('ticketTypes', 'price')
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();

        return view('events.index', ['events' => $events, 'search' => $search]);
    }

    public function show(Event $event): View
    {
        abort_unless($event->status === EventStatus::Published, 404);

        $event->load(['ticketTypes' => fn ($query) => $query->withReservedQuantity()]);

        return view('events.show', ['event' => $event]);
    }
}
