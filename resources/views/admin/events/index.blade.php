<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Events</h2>
            <a href="{{ route('admin.events.create') }}" class="bg-gray-800 text-white text-sm px-4 py-2 rounded-md">New event</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-4">Title</th>
                        <th class="p-4">Venue</th>
                        <th class="p-4">Starts</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Ticket types</th>
                        <th class="p-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($events as $event)
                        <tr>
                            <td class="p-4 font-medium">{{ $event->title }}</td>
                            <td class="p-4">{{ $event->venue }}</td>
                            <td class="p-4">{{ $event->starts_at->format('d M Y, g:i A') }}</td>
                            <td class="p-4">{{ ucfirst($event->status->value) }}</td>
                            <td class="p-4">{{ $event->ticket_types_count }}</td>
                            <td class="p-4 text-right">
                                <a href="{{ route('admin.events.edit', $event) }}" class="text-indigo-600 hover:underline">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $events->links() }}</div>
    </div>
</x-app-layout>