@extends('layouts.app')

@section('title', 'Newsletter Subscribers | Excel Logisttics')
@section('meta_robots', 'noindex,nofollow')

@section('content')
    <section class="hero">
        <h1>Newsletter Subscribers</h1>
        <p>Review every email collected from the website newsletter forms in one admin view.</p>
    </section>

    <div class="grid grid-2" style="margin-bottom: 1rem;">
        <section class="page-card">
            <h3>Total Subscribers</h3>
            <p style="font-size: 1.6rem; font-weight: 800; margin: 0;">{{ $stats['total'] }}</p>
        </section>
        <section class="page-card">
            <h3>Subscribed Today</h3>
            <p style="font-size: 1.6rem; font-weight: 800; margin: 0;">{{ $stats['today'] }}</p>
        </section>
    </div>

    <section class="page-card">
        <h2>Email List</h2>

        @if ($subscriptions->isEmpty())
            <p class="muted">No newsletter subscribers yet.</p>
        @else
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 760px;">
                    <thead>
                        <tr>
                            <th style="text-align: left; padding: 0.7rem; border-bottom: 1px solid var(--border);">Email</th>
                            <th style="text-align: left; padding: 0.7rem; border-bottom: 1px solid var(--border);">Source Page</th>
                            <th style="text-align: left; padding: 0.7rem; border-bottom: 1px solid var(--border);">Subscribed</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subscriptions as $subscription)
                            <tr>
                                <td style="vertical-align: top; padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    <strong>{{ $subscription->email }}</strong>
                                </td>
                                <td style="vertical-align: top; padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    <span class="muted">{{ $subscription->source_page ?: 'Not captured' }}</span>
                                </td>
                                <td style="vertical-align: top; padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    {{ $subscription->created_at->format('M d, Y h:i A') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1rem;">{{ $subscriptions->links() }}</div>
        @endif
    </section>
@endsection
