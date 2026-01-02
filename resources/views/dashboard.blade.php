<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>

            <!-- Logout button -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-red-600 hover:text-red-800">
                    Logout
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900">Welcome, {{ Auth::user()->name }}!</h3>
                    <p class="mt-2 text-sm text-gray-600">You are logged in as {{ Auth::user()->userType->user_type_name }}.</p>

                    @if(Auth::user()->user_type_id == 1) <!-- Organizer only -->
                        <div class="mt-4">
                            <a href="{{ route('tournaments.index') }}" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                Manage Tournaments
                            </a>
                        </div>

                    @elseif(Auth::user()->user_type_id == 2) <!-- Participant -->
                        <div class="mt-4">
                            <h4 class="font-semibold text-lg">Available Tournaments to Join</h4>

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

                            @if($availableTournaments->isEmpty())
                                <p class="mt-2 text-sm text-gray-600">No tournaments available.</p>
                            @else
                                <ul class="mt-2 space-y-2">
                                    @foreach($availableTournaments as $tournament)
                                        @php
                                            $participant = $tournament->participants->firstWhere('id', auth()->id());
                                        @endphp
                                        <li class="border p-3 rounded flex justify-between items-center">
                                            <div>
                                                <strong>{{ $tournament->tour_name }}</strong> - {{ $tournament->tour_date }} <br>
                                                Venue: {{ $tournament->tour_venue }} <br>
                                                Max Participants: {{ $tournament->tour_max_participants }}
                                            </div>
                                            <div>
                                                @if($participant)
                                                    @if($participant->pivot->par_status == 'Pending')
                                                        <button disabled class="px-4 py-2 bg-yellow-500 text-white rounded">Pending</button>
                                                    @elseif($participant->pivot->par_status == 'Confirmed')
                                                        <button disabled class="px-4 py-2 bg-green-600 text-white rounded">Confirmed</button>
                                                    @elseif($participant->pivot->par_status == 'Cancelled')
                                                        <button disabled class="px-4 py-2 bg-red-600 text-white rounded">Cancelled</button>
                                                    @endif
                                                @else
                                                    <form method="POST" action="{{ route('tournaments.join', $tournament->id) }}">
                                                        @csrf
                                                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                                            Join
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
