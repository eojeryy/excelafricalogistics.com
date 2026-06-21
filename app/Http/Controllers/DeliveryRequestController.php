<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\DeliveryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DeliveryRequestController extends Controller
{
    public function index(): View
    {
        $blogs = Blog::query()
            ->where('is_published', true)
            ->latest('published_at')
            ->latest()
            ->limit(3)
            ->get();

        return view('got', [
            'blogs' => $blogs,
        ]);
    }

    public function create(): View
    {
        return view('request-rider', [
            'flatRate' => DeliveryRequest::FLAT_RATE_NAIRA,
        ]);
    }

    public function store(): RedirectResponse
    {
        $validated = request()->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'package_description' => ['required', 'string', 'max:2000'],
            'pickup_location' => ['required', 'string', 'max:255'],
            'delivery_location' => ['required', 'string', 'max:255'],
        ]);

        $deliveryRequest = DeliveryRequest::create([
            ...$validated,
            'flat_rate_amount' => DeliveryRequest::FLAT_RATE_NAIRA,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('delivery-requests.create')
            ->with('success', 'Rider request submitted successfully.')
            ->with('request_reference', 'DR-' . str_pad((string) $deliveryRequest->id, 6, '0', STR_PAD_LEFT));
    }
}
