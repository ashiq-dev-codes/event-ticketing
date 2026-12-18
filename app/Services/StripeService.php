<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Stripe\Checkout\Session;
use Stripe\StripeClient;

class StripeService
{
    private StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    public function createCheckoutSession(Order $order): Session
    {
        $order->loadMissing(['user', 'items.ticketType.event']);

        return $this->stripe->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $order->user->email,
            'client_reference_id' => (string) $order->id,
            'metadata' => ['order_id' => $order->id],
            'line_items' => $order->items->map(fn (OrderItem $item) => [
                'quantity' => $item->quantity,
                'price_data' => [
                    'currency' => $order->currency,
                    'unit_amount' => $item->unit_price,
                    'product_data' => ['name' => "{$item->ticketType->event->title} – {$item->ticketType->name}"],
                ],
            ])->all(),
            'success_url' => route('orders.show', $order).'?payment=success',
            'cancel_url' => route('orders.show', $order).'?payment=cancelled',
            // Stripe's minimum is 30 minutes. Our own 15-minute hold is enforced by the expiry job (Step 4).
            'expires_at' => now()->addMinutes(30)->timestamp,
        ]);
    }

    public function refund(Order $order): void
    {
        // The idempotency key makes Stripe ignore a second refund request for the same order.
        $this->stripe->refunds->create(
            ['payment_intent' => $order->stripe_payment_intent_id],
            ['idempotency_key' => 'refund-order-'.$order->id],
        );
    }

    public function expireSession(string $sessionId): void
    {
        $this->stripe->checkout->sessions->expire($sessionId);
    }
}
