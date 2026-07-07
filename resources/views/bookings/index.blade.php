<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
   @vite(['resources/css/app.css', 'resources/css/bookings.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900">

    <nav class="bg-white border-b border-slate-200 mb-10">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="font-bold text-indigo-600 text-xl tracking-tight">BookingApp</div>
            <div class="flex space-x-4">
                <a href="{{ route('dashboard') }}" class="text-slate-600 hover:text-indigo-600 text-sm font-medium">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-600 hover:text-red-600 text-sm font-medium">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4">

@if(session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(session('message'))
        <div class="alert alert-info">
            🗑️ {{ session('message') }}
        </div>
    @endif
        
       <div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 style="color: #1e293b;">My Appointments</h1>
        <a href="{{ route('bookings.create') }}" style="background: var(--primary); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">+ New Booking</a>
    </div>

    <div class="booking-card">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($myBookings as $booking)
                <tr>
                    <td style="font-weight: 600;">{{ $booking->service_type }}</td>
                    <td>{{ \Carbon\Carbon::parse($booking->booking_time)->format('M d, Y h:i A') }}</td>
                    <td>
                        <span class="badge">{{ ucfirst($booking->status) }}</span>
                    </td>
                   <td style="text-align: right;">
                    
    {{-- Check if the booking is still pending --}}
    @if($booking->status === 'pending')
        <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Are you sure?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-cancel">Cancel</button>
        </form>
    
    {{-- If it is confirmed, show the message instead --}}
    @elseif($booking->status === 'confirmed')
        <span style="color: #64748b; font-size: 11px; font-style: italic; display: block; max-width: 150px; margin-left: auto;">
            You cannot cancel an appointment that has been confirmed. Please contact our customer service.
        </span>
    
    {{-- Optional: Handle other statuses like 'cancelled' --}}
    @else
        <span style="color: #94a3b8;">N/A</span>
    @endif
</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
    </main>
</body>
</html>