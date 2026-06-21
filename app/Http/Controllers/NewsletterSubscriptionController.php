<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NewsletterSubscriptionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', 'max:255'],
            'source_page' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'newsletterSubscription')
                ->withInput();
        }

        $validated = $validator->validated();

        $subscription = NewsletterSubscription::firstOrCreate(
            ['email' => $validated['email']],
            ['source_page' => $validated['source_page'] ?? $request->headers->get('referer')]
        );

        $message = $subscription->wasRecentlyCreated
            ? 'Newsletter subscription received successfully.'
            : 'This email is already subscribed to the newsletter.';

        return back()->with('newsletter_success', $message);
    }
}
