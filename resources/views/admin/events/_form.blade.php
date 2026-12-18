@csrf

<div>
    <x-input-label for="title" value="Title" />
    <x-text-input id="title" name="title" class="mt-1 block w-full" :value="old('title', $event->title)" />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div>
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $event->description) }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div>
    <x-input-label for="venue" value="Venue" />
    <x-text-input id="venue" name="venue" class="mt-1 block w-full" :value="old('venue', $event->venue)" />
    <x-input-error :messages="$errors->get('venue')" class="mt-2" />
</div>

<div>
    <x-input-label for="starts_at" value="Starts at" />
    <x-text-input id="starts_at" name="starts_at" type="datetime-local" class="mt-1 block w-full"
        :value="old('starts_at', $event->starts_at?->format('Y-m-d\TH:i'))" />
    <x-input-error :messages="$errors->get('starts_at')" class="mt-2" />
</div>

<div>
    <x-input-label for="status" value="Status" />
    <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        @foreach ($statuses as $status)
            <option value="{{ $status->value }}" @selected(old('status', $event->status?->value) === $status->value)>
                {{ ucfirst($status->value) }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('status')" class="mt-2" />
</div>