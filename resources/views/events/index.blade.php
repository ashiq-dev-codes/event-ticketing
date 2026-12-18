<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Upcoming events</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('events.index') }}" class="mb-6 flex gap-2">
            <x-text-input name="search" :value="$search" placeholder="Search by title or venue" class="w-full" />
            <x-primary-button>Search</x-primary-button>
        </form>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($events as $event)
                <a href="{{ route('events.show', $event) }}" class="block bg-white rounded-lg shadow p-6 hover:shadow-md">
                    <h3 class="text-lg font-semibold">{{ $event->title }}</h3>
                    <p class="text-sm text-gray-500">{{ $event->venue }}</p>
                    <p class="text-sm text-gray-500">{{ $event->starts_at->format('D, d M Y · g:i A') }}</p>
                    @if ($event->ticket_types_min_price)
                        <p class="mt-3 font-medium">From ₹{{ number_format($event->ticket_types_min_price / 100) }}</p>
                    @endif
                </a>
            @empty
                <p class="text-gray-500">No events found.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $events->links() }}</div>
    </div>
</x-app-layout>