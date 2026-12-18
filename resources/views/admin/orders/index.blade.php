<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Orders</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @if (session('status'))
            <div class="bg-green-100 text-green-800 rounded-lg p-4">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 text-red-800 rounded-lg p-4">{{ session('error') }}</div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-4">Order</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Tickets</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Status</th>
                        <th class="p-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="p-4 font-medium">#{{ $order->id }}</td>
                            <td class="p-4">{{ $order->user->email }}</td>
                            <td class="p-4">{{ $order->created_at->format('d M Y, g:i A') }}</td>
                            <td class="p-4">{{ (int) $order->items_sum_quantity }}</td>
                            <td class="p-4">₹{{ number_format($order->total_amount / 100) }}</td>
                            <td class="p-4"><x-order-status :order="$order" /></td>
                            <td class="p-4 text-right">
                                @if ($order->status === App\Enums\OrderStatus::Paid)
                                    <form method="POST" action="{{ route('admin.orders.refund', $order) }}"
                                        onsubmit="return confirm('Refund order #{{ $order->id }} in full?')">
                                        @csrf
                                        <button class="text-red-600 hover:underline">Refund</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-gray-500">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $orders->links() }}</div>
    </div>
</x-app-layout>
