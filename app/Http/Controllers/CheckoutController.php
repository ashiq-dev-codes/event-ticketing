<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Enums\OrderStatus;
use App\Http\Requests\CheckoutRequest;
use App\Models\Event;
use App\Services\CheckoutService;
use App\Services\StripeService;
use Illuminate\Http\RedirectResponse;
use Stripe\Exception\ApiErrorException;

class CheckoutController extends Controller
{
    public function store(CheckoutRequest $request, Event $event, CheckoutService $checkout, StripeService $stripe): RedirectResponse
    {
        abort_unless($event->status === EventStatus::Published, 404);

        $order = $checkout->createPendingOrder($request->user(), $event, $request->validated('quantities'));

        try {
            $session = $stripe->createCheckoutSession($order);
        } catch (ApiErrorException $e) {
            report($e);

            // Release the seats straight away instead of holding them for 15 minutes for nothing.
            $order->status = OrderStatus::Expired;
            $order->save();

            return back()->withErrors(['quantities' => 'We could not start the payment. Please try again.']);
        }

        $order->update(['stripe_session_id' => $session->id]);

        return redirect()->away($session->url);
    }
}
