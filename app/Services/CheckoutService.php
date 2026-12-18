<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Event;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public const HOLD_MINUTES = 15;

    /**
     * @param  array<int, int>  $quantities  ticket_type_id => quantity
     */
    public function createPendingOrder(User $user, Event $event, array $quantities): Order
    {
        // Drop zero quantities and sort by id, so every checkout locks rows in the same order.
        $quantities = array_filter(array_map('intval', $quantities));
        ksort($quantities);

        return DB::transaction(function () use ($user, $event, $quantities) {
            // Lock the rows: another checkout for these ticket types waits here until we finish.
            $ticketTypes = $event->ticketTypes()
                ->whereIn('id', array_keys($quantities))
                ->orderBy('id')
                ->lockForUpdate()
                ->withReservedQuantity()
                ->get()
                ->keyBy('id');

            if ($ticketTypes->count() !== count($quantities)) {
                throw ValidationException::withMessages(['quantities' => 'Invalid ticket selection.']);
            }

            $total = 0;

            foreach ($quantities as $ticketTypeId => $quantity) {
                $ticketType = $ticketTypes[$ticketTypeId];

                if ($quantity > $ticketType->max_per_order) {
                    throw ValidationException::withMessages([
                        'quantities' => "You can buy at most {$ticketType->max_per_order} {$ticketType->name} tickets per order.",
                    ]);
                }

                if ($quantity > $ticketType->availableQuantity()) {
                    throw ValidationException::withMessages([
                        'quantities' => "Only {$ticketType->availableQuantity()} {$ticketType->name} tickets left.",
                    ]);
                }

                $total += $quantity * $ticketType->price;
            }

            $order = $user->orders()->make([
                'total_amount' => $total,
                'currency' => 'inr',
                'expires_at' => now()->addMinutes(self::HOLD_MINUTES),
            ]);
            $order->status = OrderStatus::Pending;
            $order->save();

            foreach ($quantities as $ticketTypeId => $quantity) {
                $order->items()->create([
                    'ticket_type_id' => $ticketTypeId,
                    'quantity' => $quantity,
                    'unit_price' => $ticketTypes[$ticketTypeId]->price,
                ]);
            }

            return $order;
        });
    }
}
