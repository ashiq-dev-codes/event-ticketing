<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class RefundService
{
    public function __construct(private StripeService $stripe) {}

    /**
     * Returns false when the order isn't paid (for example, it was already refunded).
     */
    public function refund(Order $order): bool
    {
        return DB::transaction(function () use ($order) {
            // A second click waits here, then sees "refunded" below and stops.
            $order = Order::whereKey($order->id)->lockForUpdate()->first();

            if ($order->status !== OrderStatus::Paid) {
                return false;
            }

            $this->stripe->refund($order);

            $order->status = OrderStatus::Refunded;
            $order->save();

            return true;
        });
    }
}
