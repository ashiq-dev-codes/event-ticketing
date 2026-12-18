@csrf

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="name" value="Name" />
        <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $ticketType?->name)" />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="price" value="Price (₹)" />
        <x-text-input id="price" name="price" type="number" min="0" class="mt-1 block w-full"
            :value="old('price', $ticketType ? $ticketType->price / 100 : null)" />
        <x-input-error :messages="$errors->get('price')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="total_quantity" value="Total quantity" />
        <x-text-input id="total_quantity" name="total_quantity" type="number" min="1" class="mt-1 block w-full"
            :value="old('total_quantity', $ticketType?->total_quantity)" />
        <x-input-error :messages="$errors->get('total_quantity')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="max_per_order" value="Max per order" />
        <x-text-input id="max_per_order" name="max_per_order" type="number" min="1" class="mt-1 block w-full"
            :value="old('max_per_order', $ticketType?->max_per_order)" />
        <x-input-error :messages="$errors->get('max_per_order')" class="mt-2" />
    </div>
</div>