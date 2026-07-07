<head>
    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js'])
</head>

<body class="bg-light">
    <div class="admin-container">
        <h1 style="margin-bottom: 30px; color: var(--admin-primary);">Admin Management</h1>

        <div class="admin-stats">
            <div class="stat-box">
                <h3>Total Bookings</h3>
                <p>{{ $allBookings->count() }}</p>
            </div>
            <div class="stat-box" style="border-left-color: var(--confirm-green);">
                <h3>Confirmed</h3>
                <p>{{ $allBookings->where('status', 'confirmed')->count() }}</p>
            </div>
        </div>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allBookings as $booking)
                    <tr>
                        <td style="font-weight: bold;">{{ $booking->user->name }}</td>
                        <td>{{ $booking->service_type }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->booking_time)->format('M d, Y h:i A') }}</td>
                        <td>
                            <span class="status-pill {{ $booking->status == 'confirmed' ? 'status-confirmed' : 'status-pending' }}">
                                {{ $booking->status }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            @if($booking->status == 'pending')
                            <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-confirm">Confirm</button>
                            </form>
                            @else
                                <span style="color: #94a3b8; font-size: 12px;">No actions</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>