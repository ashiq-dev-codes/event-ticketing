<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $event->title }}</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600">{{ $event->venue }}</p>
            <p class="text-gray-600">{{ $event->starts_at->format('l, d M Y · g:i A') }}</p>
            <p class="mt-4 text-gray-800">{{ $event->description }}</p>
        </div>

        <div class="bg-white rounded-lg shadow divide-y">
            @foreach ($event->ticketTypes as $ticketType)
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <p class="font-semibold">{{ $ticketType->name }}</p>
                        <p class="text-sm text-gray-500">Max {{ $ticketType->max_per_order }} per order</p>
                    </div>
                    <div class="text-right">
                        <p class="font-medium">₹{{ number_format($ticketType->price / 100) }}</p>
                        @if ($ticketType->availableQuantity() > 0)
                            <p class="text-sm text-green-600">{{ $ticketType->availableQuantity() }} left</p>
                        @else
                            <p class="text-sm text-red-600">Sold out</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>