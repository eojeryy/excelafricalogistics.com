@extends('layouts.app')

@section('title', 'Rider GPS Takeoff | Excel Logisttics')
@section('meta_robots', 'noindex,nofollow')

@section('content')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >

    <section class="hero">
        <h1>Rider Takeoff GPS</h1>
        <p>Tap activate GPS at takeoff. Keep this page open on your Android phone while riding so admin can track your live location.</p>
    </section>

    @if (session('tracking_success'))
        <div class="success">{{ session('tracking_success') }}</div>
    @endif

    <section class="page-card" style="max-width: 760px; margin: 0 auto;">
        <h2 style="margin-bottom: 0.45rem;">Trip: DR-{{ str_pad((string) $deliveryRequest->id, 6, '0', STR_PAD_LEFT) }}</h2>
        <p class="muted" style="margin-top: 0;">
            <strong>Pickup:</strong> {{ $deliveryRequest->pickup_location }}<br>
            <strong>Dropoff:</strong> {{ $deliveryRequest->delivery_location }}
        </p>

        @if (! $deliveryRequest->tracking_enabled)
            <form method="POST" action="{{ route('rider.takeoff.start', ['deliveryRequest' => $deliveryRequest, 'token' => $token]) }}">
                @csrf
                <button class="btn" type="submit">Activate GPS on Takeoff</button>
            </form>
        @else
            <p class="muted" id="gps-status" style="font-weight: 700;">GPS active. Waiting for first location...</p>
            <p class="muted" id="gps-coords" style="margin-top: 0.35rem;">Coordinates: --</p>
            <p class="muted" id="gps-updated">Last update: --</p>
            <div id="rider-map" style="height: 320px; border-radius: 12px; border: 1px solid var(--border); margin-top: 1rem;"></div>
        @endif
    </section>

    @if ($deliveryRequest->tracking_enabled)
        <script
            src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""
        ></script>
        <script>
            (() => {
                const statusEl = document.getElementById('gps-status');
                const coordsEl = document.getElementById('gps-coords');
                const updatedEl = document.getElementById('gps-updated');
                const mapEl = document.getElementById('rider-map');
                const endpoint = @json(route('rider.takeoff.location', ['deliveryRequest' => $deliveryRequest, 'token' => $token]));
                const csrf = @json(csrf_token());
                let map = null;
                let marker = null;

                if (!navigator.geolocation) {
                    statusEl.textContent = 'Geolocation not supported on this device/browser.';
                    return;
                }

                const setupMap = (lat, lng) => {
                    if (!mapEl || map) return;

                    map = L.map('rider-map').setView([lat, lng], 16);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);

                    marker = L.marker([lat, lng]).addTo(map);
                };

                const updateMap = (lat, lng) => {
                    if (!map) {
                        setupMap(lat, lng);
                        return;
                    }

                    marker.setLatLng([lat, lng]);
                    map.panTo([lat, lng]);
                };

                const sendLocation = (lat, lng) => {
                    fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ latitude: lat, longitude: lng }),
                    }).then(response => {
                        if (!response.ok) throw new Error('Unable to update location.');
                        return response.json();
                    }).then(data => {
                        statusEl.textContent = 'GPS active and sharing live location.';
                        updatedEl.textContent = 'Last update: ' + new Date(data.updated_at).toLocaleString();
                    }).catch(() => {
                        statusEl.textContent = 'Location update failed. Check network and keep GPS on.';
                    });
                };

                navigator.geolocation.watchPosition(
                    (position) => {
                        const lat = Number(position.coords.latitude).toFixed(6);
                        const lng = Number(position.coords.longitude).toFixed(6);
                        coordsEl.textContent = `Coordinates: ${lat}, ${lng}`;
                        sendLocation(lat, lng);
                        updateMap(Number(lat), Number(lng));
                    },
                    () => {
                        statusEl.textContent = 'Location permission denied or unavailable. Enable GPS and retry.';
                    },
                    {
                        enableHighAccuracy: true,
                        maximumAge: 5000,
                        timeout: 15000,
                    }
                );
            })();
        </script>
    @endif
@endsection
