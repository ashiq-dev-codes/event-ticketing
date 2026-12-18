<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">My orders</h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Order</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Tickets</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:underline">#{{ $order->id }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ (int) $order->items_sum_quantity }}</td>
                            <td class="px-4 py-3">₹{{ number_format($order->total_amount / 100) }}</td>
                            <td class="px-4 py-3"><x-order-status :order="$order" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                No orders yet. <a href="{{ route('events.index') }}" class="text-indigo-600 hover:underline">Browse events</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
</x-app-layout>
