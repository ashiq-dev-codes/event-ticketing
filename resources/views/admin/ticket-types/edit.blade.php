<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit ticket type: {{ $ticketType->name }}</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.ticket-types.update', $ticketType) }}" class="bg-white rounded-lg shadow p-6 space-y-6">
            @method('PUT')
            @include('admin.ticket-types._form')
            <div class="flex items-center gap-4">
                <x-primary-button>Save</x-primary-button>
                <a href="{{ route('admin.events.edit', $ticketType->event_id) }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>