@props(['order'])
@use('App\Enums\OrderStatus')

@php
    // A pending order whose hold has run out is already expired for the customer, even before the expiry job updates it.
    $status = $order->status === OrderStatus::Pending && $order->expires_at?->isPast()
        ? OrderStatus::Expired
        : $order->status;
@endphp

<span @class([
    'px-2 py-1 rounded text-xs font-medium',
    'bg-yellow-100 text-yellow-800' => $status === OrderStatus::Pending,
    'bg-green-100 text-green-800' => $status === OrderStatus::Paid,
    'bg-gray-100 text-gray-700' => $status === OrderStatus::Expired,
    'bg-red-100 text-red-800' => $status === OrderStatus::Refunded,
])>{{ ucfirst($status->value) }}</span>
