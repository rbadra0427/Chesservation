<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Tournament') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('tournaments.update', $tournament) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="tour_name">Tournament Name</label>
                    <input type="text" name="tour_name" id="tour_name" class="w-full border rounded px-2 py-1" value="{{ old('tour_name', $tournament->tour_name) }}">
                    @error('tour_name')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="tour_venue">Venue</label>
                    <input type="text" name="tour_venue" id="tour_venue" class="w-full border rounded px-2 py-1" value="{{ old('tour_venue', $tournament->tour_venue) }}">
                    @error('tour_venue')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="tour_date">Date</label>
                    <input type="date" name="tour_date" id="tour_date" class="w-full border rounded px-2 py-1" value="{{ old('tour_date', $tournament->tour_date) }}">
                    @error('tour_date')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="tour_max_participants">Max Participants</label>
                    <input type="number" name="tour_max_participants" id="tour_max_participants" class="w-full border rounded px-2 py-1" value="{{ old('tour_max_participants', $tournament->tour_max_participants) }}">
                    @error('tour_max_participants')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label for="tour_description">Description (Optional)</label>
                    <textarea name="tour_description" id="tour_description" class="w-full border rounded px-2 py-1">{{ old('tour_description', $tournament->tour_description) }}</textarea>
                </div>

                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
                <a href="{{ route('tournaments.index') }}" class="ml-2 text-gray-500">Cancel</a>
            </form>
        </div>
    </div>
</x-app-layout>
