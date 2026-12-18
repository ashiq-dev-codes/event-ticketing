<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex gap-6">
                    <a href="{{ route('admin.events.index') }}" class="text-indigo-600 hover:underline">Manage events</a>
                    <a href="{{ route('admin.orders.index') }}" class="text-indigo-600 hover:underline">Orders &amp; refunds</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
