@extends('layouts.app')

@section('title', 'Admin Requests | Excel Logisttics')
@section('meta_robots', 'noindex,nofollow')

@section('content')
    <section class="hero">
        <h1>Incoming Delivery Requests</h1>
        <p>Assign riders to pending requests and monitor active delivery demand in one place.</p>
    </section>

    @if (session('admin_success'))
        <div class="success" style="margin-bottom: 1rem;">{{ session('admin_success') }}</div>
    @endif

    <div class="grid grid-3" style="margin-bottom: 1rem;">
        <section class="page-card">
            <h3>Total Requests</h3>
            <p style="font-size: 1.6rem; font-weight: 800; margin: 0;">{{ $stats['total'] }}</p>
        </section>
        <section class="page-card">
            <h3>Pending Requests</h3>
            <p style="font-size: 1.6rem; font-weight: 800; margin: 0;">{{ $stats['pending'] }}</p>
        </section>
        <section class="page-card">
            <h3>Assigned Requests</h3>
            <p style="font-size: 1.6rem; font-weight: 800; margin: 0;">{{ $stats['assigned'] }}</p>
        </section>
        <section class="page-card">
            <h3>In Transit</h3>
            <p style="font-size: 1.6rem; font-weight: 800; margin: 0;">{{ $stats['in_transit'] }}</p>
        </section>
    </div>

    <section class="page-card">
        <h2>Request Queue</h2>

        @if ($requests->isEmpty())
            <p class="muted">No delivery requests yet.</p>
        @else
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 980px;">
                    <thead>
                        <tr>
                            <th style="text-align: left; padding: 0.7rem; border-bottom: 1px solid var(--border);">Ref</th>
                            <th style="text-align: left; padding: 0.7rem; border-bottom: 1px solid var(--border);">Customer</th>
                            <th style="text-align: left; padding: 0.7rem; border-bottom: 1px solid var(--border);">Package</th>
                            <th style="text-align: left; padding: 0.7rem; border-bottom: 1px solid var(--border);">Route</th>
                            <th style="text-align: left; padding: 0.7rem; border-bottom: 1px solid var(--border);">Status</th>
                            <th style="text-align: left; padding: 0.7rem; border-bottom: 1px solid var(--border);">Assign Rider</th>
                            <th style="text-align: left; padding: 0.7rem; border-bottom: 1px solid var(--border);">GPS Tracking</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $request)
                            <tr>
                                <td style="vertical-align: top; padding: 0.75rem; border-bottom: 1px solid #edf2fb;">DR-{{ str_pad((string) $request->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td style="vertical-align: top; padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    <strong>{{ $request->customer_name }}</strong><br>
                                    <span class="muted">{{ $request->customer_phone }}</span>
                                </td>
                                <td style="vertical-align: top; padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    <div>{{ $request->package_description }}</div>
                                    <small class="muted">Flat rate: N{{ number_format($request->flat_rate_amount) }}</small>
                                </td>
                                <td style="vertical-align: top; padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    <small><strong>Pickup:</strong> {{ $request->pickup_location }}</small><br>
                                    <small><strong>Dropoff:</strong> {{ $request->delivery_location }}</small>
                                </td>
                                <td style="vertical-align: top; padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    <span style="display:inline-block; padding: 0.25rem 0.55rem; border-radius: 999px; background: {{ $request->status === 'in_transit' ? '#e7f4ff' : ($request->status === 'assigned' ? '#e8f8ef' : '#fff6e5') }}; color: {{ $request->status === 'in_transit' ? '#0d4a85' : ($request->status === 'assigned' ? '#11603b' : '#8f5a00') }}; font-size: 0.85rem; font-weight: 700; text-transform: capitalize;">
                                        {{ $request->status }}
                                    </span>
                                    @if ($request->assigned_at)
                                        <br><small class="muted">{{ $request->assigned_at->format('M d, Y h:i A') }}</small>
                                    @endif
                                </td>
                                <td style="vertical-align: top; padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    @if ($request->status === 'pending')
                                        <form method="POST" action="{{ route('admin.requests.assign', $request) }}" class="grid">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="rider_name" placeholder="Rider name" required>
                                            <input type="text" name="rider_phone" placeholder="Rider phone" required>
                                            <button class="btn" type="submit">Assign</button>
                                        </form>
                                    @else
                                        <small class="muted">
                                            {{ $request->rider_name }}<br>
                                            {{ $request->rider_phone }}
                                        </small>
                                    @endif
                                </td>
                                <td style="vertical-align: top; padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    @if ($request->tracking_token)
                                        <a href="{{ route('rider.takeoff', ['deliveryRequest' => $request, 'token' => $request->tracking_token]) }}" target="_blank">Open Rider GPS Page</a>

                                        @if ($request->tracking_enabled)
                                            <br><small style="color: #146c43; font-weight: 700;">GPS Active</small>
                                        @else
                                            <br><small class="muted">Waiting for rider takeoff activation</small>
                                        @endif

                                        @if (!is_null($request->last_latitude) && !is_null($request->last_longitude))
                                            <br><small class="muted">Lat: {{ number_format($request->last_latitude, 6) }}, Lng: {{ number_format($request->last_longitude, 6) }}</small>
                                            <br><a href="https://maps.google.com/?q={{ $request->last_latitude }},{{ $request->last_longitude }}" target="_blank">Track on Map</a>
                                            @if ($request->last_location_at)
                                                <br><small class="muted">Updated {{ $request->last_location_at->diffForHumans() }}</small>
                                            @endif
                                        @endif
                                    @else
                                        <small class="muted">Assign rider first to generate tracking link.</small>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1rem;">{{ $requests->links() }}</div>
        @endif
    </section>
@endsection
