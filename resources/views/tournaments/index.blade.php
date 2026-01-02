<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tournaments') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('tournaments.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                    Create Tournament
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <table class="min-w-full bg-white border">
                <thead>
                    <tr>
                        <th class="border px-4 py-2">Name</th>
                        <th class="border px-4 py-2">Venue</th>
                        <th class="border px-4 py-2">Date</th>
                        <th class="border px-4 py-2">Max Participants</th>
                        <th class="border px-4 py-2">Description</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tournaments as $tournament)
                        <tr>
                            <td class="border px-4 py-2">{{ $tournament->tour_name }}</td>
                            <td class="border px-4 py-2">{{ $tournament->tour_venue }}</td>
                            <td class="border px-4 py-2">{{ $tournament->tour_date }}</td>
                            <td class="border px-4 py-2">{{ $tournament->tour_max_participants }}</td>
                            <td class="border px-4 py-2">{{ $tournament->tour_description }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('tournaments.edit', $tournament) }}" class="text-blue-500">Edit</a>
                                
                                <form action="{{ route('tournaments.destroy', $tournament) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 ml-2">Delete</button>
                                </form>

                                <!-- Manage Participants button -->
                                <a href="{{ route('tournaments.participants', $tournament) }}" 
                                   class="ml-2 px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">
                                   Manage Participants
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
