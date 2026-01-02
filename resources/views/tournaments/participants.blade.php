<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Participants for {{ $tournament->tour_name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <table class="min-w-full bg-white border">
                <thead>
                    <tr>
                        <th class="border px-4 py-2">Participant Name</th>
                        <th class="border px-4 py-2">Email</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tournament->participants as $participant)
                        <tr>
                            <td class="border px-4 py-2">{{ $participant->name }}</td>
                            <td class="border px-4 py-2">{{ $participant->email }}</td>
                            <td class="border px-4 py-2">{{ $participant->pivot->par_status }}</td>
                            <td class="border px-4 py-2">
                                @if($participant->pivot->par_status == 'Pending')
                                    <!-- Approve button -->
                                    <form action="{{ route('participants.approve', [$tournament->id, $participant->id]) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="Confirmed">
                                        <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded">Approve</button>
                                    </form>

                                    <!-- Cancel button -->
                                    <form action="{{ route('participants.cancel', [$tournament->id, $participant->id]) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="Cancelled">
                                        <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Cancel</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>
