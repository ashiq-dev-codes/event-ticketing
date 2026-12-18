<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit: {{ $event->title }}</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @if (session('status'))
            <div class="bg-green-100 text-green-800 rounded-lg p-4">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.events.update', $event) }}" class="bg-white rounded-lg shadow p-6 space-y-6">
            @method('PUT')
            @include('admin.events._form')
            <x-primary-button>Save changes</x-primary-button>
        </form>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <h3 class="p-4 font-semibold">Ticket types</h3>
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-4">Name</th>
                        <th class="p-4">Price</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Sold / held</th>
                        <th class="p-4">Left</th>
                        <th class="p-4">Max / order</th>
                        <th class="p-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($event->ticketTypes as $ticketType)
                        <tr>
                            <td class="p-4 font-medium">{{ $ticketType->name }}</td>
                            <td class="p-4">₹{{ number_format($ticketType->price / 100) }}</td>
                            <td class="p-4">{{ $ticketType->total_quantity }}</td>
                            <td class="p-4">{{ (int) $ticketType->reserved_quantity }}</td>
                            <td class="p-4">{{ $ticketType->availableQuantity() }}</td>
                            <td class="p-4">{{ $ticketType->max_per_order }}</td>
                            <td class="p-4 text-right">
                                <a href="{{ route('admin.ticket-types.edit', $ticketType) }}" class="text-indigo-600 hover:underline">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-4 text-gray-500">No ticket types yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('admin.ticket-types.store', $event) }}" class="bg-white rounded-lg shadow p-6 space-y-6">
            <h3 class="font-semibold">Add ticket type</h3>
            @include('admin.ticket-types._form', ['ticketType' => null])
            <x-primary-button>Add ticket type</x-primary-button>
        </form>
    </div>
</x-app-layout>