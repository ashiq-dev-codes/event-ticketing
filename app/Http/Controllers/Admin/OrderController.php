<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\RefundService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Stripe\Exception\ApiErrorException;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('user')
            ->withSum('items', 'quantity')
            ->latest()
            ->paginate(20);

        return view('admin.orders.index', ['orders' => $orders]);
    }

    public function refund(Order $order, RefundService $refunds): RedirectResponse
    {
        try {
            $refunded = $refunds->refund($order);
        } catch (ApiErrorException $e) {
            report($e);

            return back()->with('error', 'Stripe could not process the refund. Please try again.');
        }

        return back()->with('status', $refunded
            ? "Order #{$order->id} refunded."
            : "Order #{$order->id} is not paid, so it was not refunded.");
    }
}
