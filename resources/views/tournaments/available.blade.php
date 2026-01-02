@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-4">Available Tournaments</h1>

    {{-- Success message --}}
    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error message --}}
    @if (session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($tournaments->isEmpty())
        <p class="text-gray-600">No tournaments available to join at the moment.</p>
    @else
        <table class="w-full border border-gray-300 mt-4">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2 text-left">Name</th>
                    <th class="border px-4 py-2 text-left">Venue</th>
                    <th class="border px-4 py-2 text-left">Date</th>
                    <th class="border px-4 py-2 text-left">Max Participants</th>
                    <th class="border px-4 py-2 text-left">Description</th>
                    <th class="border px-4 py-2 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tournaments as $tournament)
                    <tr>
                        <td class="border px-4 py-2">{{ $tournament->tour_name }}</td>
                        <td class="border px-4 py-2">{{ $tournament->tour_venue }}</td>
                        <td class="border px-4 py-2">{{ $tournament->tour_date }}</td>
                        <td class="border px-4 py-2 text-center">
                            {{ $tournament->tour_max_participants }}
                        </td>
                        <td class="border px-4 py-2">{{ $tournament->tour_description }}</td>
                        <td class="border px-4 py-2 text-center">
                            @if($tournament->participants->contains(auth()->user()))
                                <button disabled class="px-4 py-2 bg-gray-400 text-white rounded">
                                    Joined
                                </button>
                            @else
                                <form method="POST" action="{{ route('tournaments.join', $tournament->id) }}">
                                    @csrf
                                    <button type="submit"
                                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                        Join
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>
@endsection