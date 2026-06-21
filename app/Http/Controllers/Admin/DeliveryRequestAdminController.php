<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DeliveryRequestAdminController extends Controller
{
    public function index(): View
    {
        $requests = DeliveryRequest::query()
            ->latest()
            ->paginate(12);

        return view('admin.requests', [
            'requests' => $requests,
            'stats' => [
                'total' => DeliveryRequest::count(),
                'pending' => DeliveryRequest::where('status', 'pending')->count(),
                'assigned' => DeliveryRequest::where('status', 'assigned')->count(),
                'in_transit' => DeliveryRequest::where('status', 'in_transit')->count(),
            ],
        ]);
    }

    public function assign(DeliveryRequest $deliveryRequest): RedirectResponse
    {
        $validated = request()->validate([
            'rider_name' => ['required', 'string', 'max:255'],
            'rider_phone' => ['required', 'string', 'max:20'],
        ]);

        $updateData = [
            ...$validated,
            'status' => 'assigned',
            'assigned_at' => now(),
        ];

        // Allow assignment to work even before GPS tracking migration is applied.
        if (Schema::hasColumn('delivery_requests', 'tracking_token')) {
            $updateData['tracking_token'] = $deliveryRequest->tracking_token ?: (string) Str::uuid();
            $updateData['tracking_enabled'] = false;
            $updateData['tracking_started_at'] = null;
        }

        $deliveryRequest->update($updateData);

        return redirect()
            ->route('admin.requests.index')
            ->with('admin_success', 'Rider assigned successfully to request DR-' . str_pad((string) $deliveryRequest->id, 6, '0', STR_PAD_LEFT));
    }
}
