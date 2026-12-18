<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Jobs\SendOrderConfirmation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TicketType;
use App\Models\WebhookEvent;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Stripe\Checkout\Session;
use Stripe\Event;

class StripeWebhookService
{
    public function __construct(private StripeService $stripe) {}

    public function handle(Event $event): void
    {
        try {
            DB::transaction(function () use ($event) {
                // Saved in the same transaction as the order changes: if handling fails,
                // this row is rolled back too, so Stripe's retry gets processed again.
                WebhookEvent::create(['stripe_event_id' => $event->id, 'type' => $event->type]);

                match ($event->type) {
                    'checkout.session.completed' => $this->handlePaid($event->data->object),
                    'checkout.session.expired' => $this->handleExpired($event->data->object),
                    default => null,
                };
            });
        } catch (UniqueConstraintViolationException) {
            // Stripe sent this event before and it was already handled.
        }
    }

    private function handlePaid(Session $session): void
    {
        $order = Order::whereKey($session->metadata->order_id ?? null)->lockForUpdate()->first();

        if (! $order || in_array($order->status, [OrderStatus::Paid, OrderStatus::Refunded])) {
            return;
        }

        if ($session->payment_status !== 'paid'
            || $session->amount_total !== (int) $order->total_amount
            || $session->currency !== $order->currency) {
            Log::error('Stripe payment does not match order', [
                'order_id' => $order->id,
                'stripe_amount' => $session->amount_total,
                'stripe_currency' => $session->currency,
            ]);

            return;
        }

        $order->stripe_payment_intent_id = $session->payment_intent;

        $holdIsActive = $order->status === OrderStatus::Pending && $order->expires_at->isFuture();

        // Late payment: the hold ran out, so these seats may have been sold to someone else.
        if (! $holdIsActive && ! $this->seatsStillAvailable($order)) {
            $this->stripe->refund($order);
            $order->status = OrderStatus::Refunded;
            $order->save();

            return;
        }

        $order->status = OrderStatus::Paid;
        $order->save();

        foreach ($order->items()->get() as $item) {
            for ($seat = 0; $seat < $item->quantity; $seat++) {
                $order->tickets()->create([
                    'ticket_type_id' => $item->ticket_type_id,
                    'code' => 'TKT-'.Str::upper(Str::random(10)),
                ]);
            }
        }

        SendOrderConfirmation::dispatch($order)->afterCommit();
    }

    private function seatsStillAvailable(Order $order): bool
    {
        $items = $order->items()->get();

        $ticketTypes = TicketType::whereIn('id', $items->pluck('ticket_type_id'))
            ->orderBy('id')
            ->lockForUpdate()
            ->withReservedQuantity()
            ->get()
            ->keyBy('id');

        return $items->every(
            fn (OrderItem $item) => $item->quantity <= $ticketTypes[$item->ticket_type_id]->availableQuantity()
        );
    }

    private function handleExpired(Session $session): void
    {
        $order = Order::whereKey($session->metadata->order_id ?? null)->lockForUpdate()->first();

        if ($order?->status === OrderStatus::Pending) {
            $order->status = OrderStatus::Expired;
            $order->save();
        }
    }
}
