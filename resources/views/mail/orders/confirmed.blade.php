@php($event = $order->items->first()?->ticketType->event)

<x-mail::message>
# Your tickets are confirmed!

Hi {{ $order->user->name }}, thanks for your order **#{{ $order->id }}**.

@if ($event)
**{{ $event->title }}**<br>
{{ $event->venue }}<br>
{{ $event->starts_at->format('l, d M Y · g:i A') }}
@endif

<x-mail::table>
| Ticket | Code |
|:-------|:-----|
@foreach ($order->tickets as $ticket)
| {{ $ticket->ticketType->name }} | {{ $ticket->code }} |
@endforeach
</x-mail::table>

**Total paid:** ₹{{ number_format($order->total_amount / 100) }}

<x-mail::button :url="route('orders.show', $order)">
View your order
</x-mail::button>

Show the ticket codes at the entrance.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
