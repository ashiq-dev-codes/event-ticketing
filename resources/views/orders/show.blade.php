<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800">Order #{{ $order->id }}</h2>
            <x-order-status :order="$order" />
        </div>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @if (session('status'))
            <div class="bg-green-100 text-green-800 rounded-lg p-4">{{ session('status') }}</div>
        @endif

        {{-- Stripe sends the customer back with ?payment=..., but only the webhook (Step 4) marks the order paid. --}}
        @if (request('payment') === 'success' && $order->status === App\Enums\OrderStatus::Pending)
            <div class="bg-blue-50 text-blue-800 rounded-lg p-4">
                Payment received. We're confirming it with Stripe, so refresh in a few seconds to see your tickets.
            </div>
        @elseif (request('payment') === 'cancelled')
            <div class="bg-gray-100 text-gray-800 rounded-lg p-4">
                Payment cancelled. You have not been charged.
            </div>
        @endif

        @if ($order->status === App\Enums\OrderStatus::Pending && $order->expires_at->isFuture())
            <div class="bg-yellow-50 text-yellow-800 rounded-lg p-4">
                Your seats are held. The hold ends {{ $order->expires_at->diffForHumans() }}.
            </div>
        @endif

        @php($event = $order->items->first()?->ticketType->event)

        @if ($event)
            <div class="bg-white rounded-lg shadow p-6">
                <p class="font-semibold">{{ $event->title }}</p>
                <p class="text-gray-600">{{ $event->venue }}</p>
                <p class="text-gray-600">{{ $event->starts_at->format('l, d M Y · g:i A') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Ticket</th>
                        <th class="px-4 py-3">Qty</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $item->ticketType->name }}</td>
                            <td class="px-4 py-3">{{ $item->quantity }}</td>
                            <td class="px-4 py-3">₹{{ number_format($item->unit_price / 100) }}</td>
                            <td class="px-4 py-3 text-right">₹{{ number_format($item->quantity * $item->unit_price / 100) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t font-semibold">
                        <td colspan="3" class="px-4 py-3">Total</td>
                        <td class="px-4 py-3 text-right">₹{{ number_format($order->total_amount / 100) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($order->status === App\Enums\OrderStatus::Refunded)
            <div class="bg-red-50 text-red-800 rounded-lg p-4">
                This order was refunded in full, so its tickets are no longer valid.
            </div>
        @elseif ($order->tickets->isNotEmpty())
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold mb-3">Your tickets</h3>
                <ul class="divide-y">
                    @foreach ($order->tickets as $ticket)
                        <li class="py-2 flex justify-between">
                            <span>{{ $ticket->ticketType->name }}</span>
                            <span class="font-mono">{{ $ticket->code }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <a href="{{ route('orders.index') }}" class="inline-block text-indigo-600 hover:underline">← Back to my orders</a>
    </div>
</x-app-layout>
