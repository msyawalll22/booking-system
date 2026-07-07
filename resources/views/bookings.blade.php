<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create a New Booking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Service Type</label>
                        <input type="text" name="service_type" class="w-full border-gray-300 rounded-md" placeholder="e.g. Consultation" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Date & Time</label>
                        <input type="datetime-local" name="booking_time" class="w-full border-gray-300 rounded-md" required>
                    </div>

                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Confirm Booking
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>