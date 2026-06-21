<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscription;
use Illuminate\View\View;

class NewsletterSubscriptionController extends Controller
{
    public function index(): View
    {
        $subscriptions = NewsletterSubscription::query()
            ->latest()
            ->paginate(20);

        return view('admin.newsletter-subscriptions.index', [
            'subscriptions' => $subscriptions,
            'stats' => [
                'total' => NewsletterSubscription::count(),
                'today' => NewsletterSubscription::whereDate('created_at', today())->count(),
            ],
        ]);
    }
}
