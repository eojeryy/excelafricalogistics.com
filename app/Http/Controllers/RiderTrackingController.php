<?php

namespace App\Http\Controllers;

use App\Models\DeliveryRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class RiderTrackingController extends Controller
{
    public function showTakeoff(DeliveryRequest $deliveryRequest, string $token): View
    {
        $this->guardToken($deliveryRequest, $token);

        return view('rider.takeoff', [
            'deliveryRequest' => $deliveryRequest,
            'token' => $token,
        ]);
    }

    public function startTakeoff(Request $request, DeliveryRequest $deliveryRequest, string $token): RedirectResponse
    {
        $this->guardToken($deliveryRequest, $token);

        $deliveryRequest->update([
            'tracking_enabled' => true,
            'tracking_started_at' => now(),
            'status' => 'in_transit',
        ]);

        return redirect()
            ->route('rider.takeoff', ['deliveryRequest' => $deliveryRequest, 'token' => $token])
            ->with('tracking_success', 'GPS tracking activated. Start your trip now.');
    }

    public function updateLocation(Request $request, DeliveryRequest $deliveryRequest, string $token): JsonResponse
    {
        $this->guardToken($deliveryRequest, $token);

        abort_if(! $deliveryRequest->tracking_enabled, Response::HTTP_FORBIDDEN, 'Tracking is not active.');

        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $deliveryRequest->update([
            'last_latitude' => $validated['latitude'],
            'last_longitude' => $validated['longitude'],
            'last_location_at' => now(),
            'status' => 'in_transit',
        ]);

        return response()->json([
            'ok' => true,
            'updated_at' => now()->toIso8601String(),
        ]);
    }

    private function guardToken(DeliveryRequest $deliveryRequest, string $token): void
    {
        abort_if(
            ! $deliveryRequest->tracking_token || ! hash_equals((string) $deliveryRequest->tracking_token, $token),
            Response::HTTP_NOT_FOUND
        );
    }
}
