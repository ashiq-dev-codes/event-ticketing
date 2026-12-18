<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->withCount('ticketTypes')
            ->orderBy('starts_at')
            ->paginate(15);

        return view('admin.events.index', ['events' => $events]);
    }

    public function create(): View
    {
        return view('admin.events.create', [
            'event' => new Event,
            'statuses' => EventStatus::cases(),
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $event = Event::create($request->validated());

        return redirect()->route('admin.events.edit', $event)
            ->with('status', 'Event created. Now add ticket types.');
    }

    public function edit(Event $event): View
    {
        $event->load(['ticketTypes' => fn ($query) => $query->withReservedQuantity()]);

        return view('admin.events.edit', [
            'event' => $event,
            'statuses' => EventStatus::cases(),
        ]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return redirect()->route('admin.events.edit', $event)
            ->with('status', 'Event updated.');
    }
}
