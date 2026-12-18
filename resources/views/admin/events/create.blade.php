<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">New event</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.events.store') }}" class="bg-white rounded-lg shadow p-6 space-y-6">
            @include('admin.events._form')
            <x-primary-button>Create event</x-primary-button>
        </form>
    </div>
</x-app-layout>