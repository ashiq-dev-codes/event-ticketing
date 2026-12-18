<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TicketTypeRequest;
use App\Models\Event;
use App\Models\TicketType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketTypeController extends Controller
{
    public function store(TicketTypeRequest $request, Event $event): RedirectResponse
    {
        $event->ticketTypes()->create($request->validatedInPaise());

        return redirect()->route('admin.events.edit', $event)->with('status', 'Ticket type added.');
    }

    public function edit(TicketType $ticketType): View
    {
        return view('admin.ticket-types.edit', ['ticketType' => $ticketType]);
    }

    public function update(TicketTypeRequest $request, TicketType $ticketType): RedirectResponse
    {
        $ticketType->update($request->validatedInPaise());

        return redirect()->route('admin.events.edit', $ticketType->event_id)->with('status', 'Ticket type updated.');
    }
}
