<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\StripeService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Stripe\Exception\ApiErrorException;

#[Signature('orders:expire')]
#[Description('Expire pending orders whose 15-minute hold has passed')]
class ExpireOrders extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(StripeService $stripe): void
    {
        $orders = Order::where('status', OrderStatus::Pending)
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($orders as $order) {
            // Only updates if still pending, so an order paid a moment ago is never touched.
            $updated = Order::whereKey($order->id)
                ->where('status', OrderStatus::Pending)
                ->update(['status' => OrderStatus::Expired]);

            if ($updated && $order->stripe_session_id) {
                try {
                    $stripe->expireSession($order->stripe_session_id);
                } catch (ApiErrorException $e) {
                    // The session may already be completed or expired. A late payment is handled by the webhook.
                    report($e);
                }
            }
        }

        $this->info("Expired {$orders->count()} orders.");
    }
}
