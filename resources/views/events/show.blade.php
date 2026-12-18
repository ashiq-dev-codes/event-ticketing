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

        @if (session('status'))
            <div class="bg-green-100 text-green-800 rounded-lg p-4">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('checkout.store', $event) }}" class="bg-white rounded-lg shadow">
            @csrf

            <div class="divide-y">
                @foreach ($event->ticketTypes as $ticketType)
                    <div class="p-6 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold">{{ $ticketType->name }}</p>
                            <p class="text-sm text-gray-500">₹{{ number_format($ticketType->price / 100) }} · Max {{ $ticketType->max_per_order }} per order</p>
                            @if ($ticketType->availableQuantity() > 0)
                                <p class="text-sm text-green-600">{{ $ticketType->availableQuantity() }} left</p>
                            @else
                                <p class="text-sm text-red-600">Sold out</p>
                            @endif
                        </div>

                        @auth
                            @if ($ticketType->availableQuantity() > 0)
                                <x-text-input type="number" name="quantities[{{ $ticketType->id }}]"
                                    min="0" max="{{ min($ticketType->max_per_order, $ticketType->availableQuantity()) }}"
                                    :value="old('quantities.'.$ticketType->id, 0)" class="w-20" />
                            @endif
                        @endauth
                    </div>
                @endforeach
            </div>

            <div class="p-6 border-t">
                <x-input-error :messages="$errors->get('quantities')" class="mb-4" />

                @auth
                    <x-primary-button>Book tickets</x-primary-button>
                @else
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Log in to book tickets</a>
                @endauth
            </div>
        </form>
    </div>
</x-app-layout>